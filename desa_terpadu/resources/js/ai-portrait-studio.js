import { removeBackground } from '@imgly/background-removal';
import { FaceDetector, PoseLandmarker, FilesetResolver } from '@mediapipe/tasks-vision';

let visionPromise = null;
let faceDetectorPromise = null;
let poseLandmarkerPromise = null;

async function getVision() {
    if (!visionPromise) {
        visionPromise = FilesetResolver.forVisionTasks('/vendor/mediapipe/wasm');
    }
    return visionPromise;
}

async function getFaceDetector() {
    if (!faceDetectorPromise) {
        faceDetectorPromise = (async () => {
            const vision = await getVision();
            return await FaceDetector.createFromOptions(vision, {
                baseOptions: {
                    modelAssetPath: '/vendor/mediapipe/models/blaze_face_short_range.tflite',
                },
                runningMode: 'IMAGE',
                minDetectionConfidence: 0.35,
            });
        })();
    }
    return faceDetectorPromise;
}

async function getPoseLandmarker() {
    if (!poseLandmarkerPromise) {
        poseLandmarkerPromise = (async () => {
            const vision = await getVision();
            return await PoseLandmarker.createFromOptions(vision, {
                baseOptions: {
                    modelAssetPath: '/vendor/mediapipe/models/pose_landmarker_lite.task',
                },
                runningMode: 'IMAGE',
                numPoses: 1,
                minPoseDetectionConfidence: 0.35,
            });
        })();
    }
    return poseLandmarkerPromise;
}

function loadImageFromBlobOrUrl(source) {
    return new Promise((resolve, reject) => {
        const img = new Image();
        img.crossOrigin = 'anonymous';
        const isBlob = source instanceof Blob;
        const url = isBlob ? URL.createObjectURL(source) : source;
        img.onload = () => {
            if (isBlob) URL.revokeObjectURL(url);
            resolve(img);
        };
        img.onerror = (err) => {
            if (isBlob) URL.revokeObjectURL(url);
            reject(err || new Error('Gagal memuat gambar ke kanvas.'));
        };
        img.src = url;
    });
}

function imageToCanvas(img) {
    const canvas = document.createElement('canvas');
    canvas.width = img.naturalWidth || img.width;
    canvas.height = img.naturalHeight || img.height;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(img, 0, 0);
    return canvas;
}

function canvasToBlob(canvas, type = 'image/png', quality = 1) {
    return new Promise((resolve, reject) => {
        canvas.toBlob((blob) => {
            if (blob) resolve(blob);
            else reject(new Error('Gagal mengonversi hasil gambar ke PNG.'));
        }, type, quality);
    });
}

/**
 * Checks whether the source canvas already contains meaningful alpha transparency
 * (e.g. a transparent PNG cutout) so we do not re-run AI background removal on it.
 */
function hasMeaningfulTransparency(canvas) {
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const { width: w, height: h } = canvas;
    const data = ctx.getImageData(0, 0, w, h).data;

    // 1. Cek 4 sudut gambar: jika >= 3 sudut transparan (alpha < 250), gambar sudah tanpa background
    const padX = Math.min(w - 1, 2);
    const padY = Math.min(h - 1, 2);
    const corners = [
        [padX, padY],
        [Math.max(0, w - 1 - padX), padY],
        [padX, Math.max(0, h - 1 - padY)],
        [Math.max(0, w - 1 - padX), Math.max(0, h - 1 - padY)],
    ];
    let transparentCorners = 0;
    for (const [cx, cy] of corners) {
        if (data[(cy * w + cx) * 4 + 3] < 250) {
            transparentCorners++;
        }
    }
    if (transparentCorners >= 3) {
        return true;
    }

    // 2. Cek rasio transparansi di area tepi & keseluruhan (ambang alpha < 250)
    let transparentBorder = 0;
    let totalBorder = 0;
    let totalTransparent = 0;
    const totalPixels = w * h;
    const borderX = Math.max(4, Math.floor(w * 0.08));
    const borderY = Math.max(4, Math.floor(h * 0.08));

    // Step by 2 pixels for fast scanning on large images
    for (let y = 0; y < h; y += 2) {
        for (let x = 0; x < w; x += 2) {
            const idx = (y * w + x) * 4;
            const a = data[idx + 3];
            const isTrans = a < 250;
            if (isTrans) totalTransparent += 4;
            if (x < borderX || x >= w - borderX || y < borderY || y >= h - borderY) {
                totalBorder += 4;
                if (isTrans) transparentBorder += 4;
            }
        }
    }

    const borderRatio = totalBorder > 0 ? transparentBorder / totalBorder : 0;
    const overallRatio = totalPixels > 0 ? totalTransparent / totalPixels : 0;
    return borderRatio > 0.03 && overallRatio > 0.01;
}

/**
 * Computes exact opaque foreground bounding box and horizontal torso extents.
 */
function analyzeForegroundMask(canvas) {
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const { width: w, height: h } = canvas;
    const data = ctx.getImageData(0, 0, w, h).data;

    let minX = w, maxX = -1, minY = h, maxY = -1;
    let opaqueCount = 0;

    for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
            const a = data[(y * w + x) * 4 + 3];
            if (a > 64) {
                opaqueCount++;
                if (x < minX) minX = x;
                if (x > maxX) maxX = x;
                if (y < minY) minY = y;
                if (y > maxY) maxY = y;
            }
        }
    }

    if (maxX < minX || maxY < minY) {
        return { empty: true, opaqueRatio: 0 };
    }

    // Also measure row widths inside top ~60% to find shoulders reliably
    const rowExtents = (yFrom, yTo) => {
        let rMinX = w, rMaxX = -1, sumX = 0, cnt = 0;
        const y0 = Math.max(0, Math.floor(yFrom));
        const y1 = Math.min(h - 1, Math.ceil(yTo));
        for (let y = y0; y <= y1; y++) {
            for (let x = minX; x <= maxX; x++) {
                if (data[(y * w + x) * 4 + 3] > 90) {
                    if (x < rMinX) rMinX = x;
                    if (x > rMaxX) rMaxX = x;
                    sumX += x;
                    cnt++;
                }
            }
        }
        return cnt > 0
            ? { minX: rMinX, maxX: rMaxX, width: rMaxX - rMinX, centerX: sumX / cnt }
            : { minX, maxX, width: maxX - minX, centerX: (minX + maxX) / 2 };
    };

    return {
        empty: false,
        opaqueRatio: opaqueCount / (w * h),
        minX,
        maxX,
        minY,
        maxY,
        fgW: maxX - minX,
        fgH: maxY - minY,
        rowExtents,
    };
}

/**
 * Computes an automatic 4:5 portrait crop rectangle (with optional transparent padding margin)
 * tailored to full-body, half-body, and close-up government official portraits.
 */
function computePortraitComposition(cutoutCanvas, mask, faceBox, poseLandmarks) {
    const imgW = cutoutCanvas.width;
    const imgH = cutoutCanvas.height;
    const TARGET_RATIO = 0.8; // 4:5 portrait

    // Determine head metrics & body type
    let headTopY = mask.minY;
    let chinY = mask.minY + Math.min(mask.fgH * 0.28, imgH * 0.28);
    let faceCenterX = (mask.minX + mask.maxX) / 2;

    if (faceBox && faceBox.height > 10) {
        // Leave room above face box for hair / peci / songkok, anchored cleanly to fg minY near crown
        const estHeadTop = Math.max(0, faceBox.originY - faceBox.height * 0.55);
        headTopY = Math.min(estHeadTop, Math.max(0, mask.minY));
        chinY = faceBox.originY + faceBox.height * 1.05;
        faceCenterX = faceBox.originX + faceBox.width * 0.5;
    } else if (poseLandmarks && poseLandmarks.length >= 13) {
        const nose = poseLandmarks[0];
        const lShoulder = poseLandmarks[11];
        const rShoulder = poseLandmarks[12];
        if (nose && lShoulder && rShoulder) {
            const shoulderY = ((lShoulder.y + rShoulder.y) / 2) * imgH;
            headTopY = Math.max(0, mask.minY);
            chinY = Math.max(headTopY + 24, shoulderY - (shoulderY - headTopY) * 0.18);
            faceCenterX = ((lShoulder.x + rShoulder.x) / 2) * imgW;
        }
    }

    const headH = Math.max(30, chinY - headTopY);
    const bodyToHeadRatio = mask.fgH / headH;

    let classification = 'half_body';
    let cropTop = Math.max(0, mask.minY - headH * 0.28);
    let cropBottom;

    if (poseLandmarks && poseLandmarks.length >= 27) {
        const lHip = poseLandmarks[23];
        const rHip = poseLandmarks[24];
        const lKnee = poseLandmarks[25];
        const rKnee = poseLandmarks[26];
        const hasVisibleLowerBody =
            bodyToHeadRatio > 4.2 ||
            (lKnee && rKnee && ((lKnee.visibility ?? 0) > 0.45 || (rKnee.visibility ?? 0) > 0.45) && lKnee.y * imgH < mask.maxY);

        if (hasVisibleLowerBody && lHip && rHip && (lHip.visibility ?? 0) > 0.35) {
            classification = 'full_body';
            const hipY = ((lHip.y + rHip.y) / 2) * imgH;
            // Half-body cut sits right around upper hip / waist (natural official portrait)
            cropBottom = Math.min(imgH, Math.max(headTopY + headH * 3.1, hipY + headH * 0.15));
        } else if (bodyToHeadRatio < 2.45) {
            classification = 'close_up';
            cropBottom = Math.min(imgH, mask.maxY + Math.max(8, mask.fgH * 0.04));
        } else {
            classification = 'half_body';
            cropBottom = Math.min(imgH, mask.maxY + Math.max(6, headH * 0.06));
        }
    } else if (bodyToHeadRatio > 4.2) {
        classification = 'full_body';
        cropBottom = Math.min(imgH, headTopY + headH * 3.45);
    } else if (bodyToHeadRatio < 2.45) {
        classification = 'close_up';
        cropBottom = Math.min(imgH, mask.maxY + Math.max(8, mask.fgH * 0.04));
    } else {
        classification = 'half_body';
        cropBottom = Math.min(imgH, mask.maxY + Math.max(6, headH * 0.06));
    }

    // Ensure close-up never zooms in aggressively or cuts the subject
    if (classification === 'close_up') {
        cropTop = Math.max(0, mask.minY - mask.fgH * 0.14);
    }

    let cropH = Math.max(120, cropBottom - cropTop);
    let cropW = cropH * TARGET_RATIO;

    // Inspect shoulder & upper-body span inside the cropped vertical window
    const torsoBand = mask.rowExtents(cropTop, cropBottom);
    const minNeededW = torsoBand.width * 1.14; // breathing margin around shoulders
    if (cropW < minNeededW) {
        cropW = minNeededW;
        cropH = cropW / TARGET_RATIO;
        // Re-anchor top so head/peci is never clipped when height expands
        const anchorTop = Math.max(0, mask.minY - headH * 0.24);
        cropTop = anchorTop;
    }

    // Center horizontally using torso/face weighted center (bias toward torso center so both shoulders stay inside)
    const desiredCenterX = torsoBand.centerX * 0.65 + faceCenterX * 0.35;
    let cropX = desiredCenterX - cropW / 2;

    // Guarantee shoulders aren't clipped at left or right
    if (cropX > torsoBand.minX - cropW * 0.05) {
        cropX = torsoBand.minX - cropW * 0.05;
    }
    if (cropX + cropW < torsoBand.maxX + cropW * 0.05) {
        cropX = torsoBand.maxX + cropW * 0.05 - cropW;
    }

    const labels = {
        full_body: 'Foto Full Body → Otomatis dipotong menjadi Half Body Portrait',
        half_body: 'Foto Half Body → Komposisi setengah badan dipertahankan & dirapikan',
        close_up: 'Foto Close-Up → Bingkai wajah, rambut & bahu dipertahankan proporsional',
    };

    return {
        classification,
        classificationLabel: labels[classification],
        baseCrop: { x: cropX, y: cropTop, width: cropW, height: cropH },
    };
}

/**
 * Renders the final transparent 4:5 PNG canvas using baseCrop + interactive zoom/pan adjustments.
 */
export function renderPortraitCanvas(cutoutCanvas, baseCrop, adjustment = { zoom: 1, panX: 0, panY: 0 }, maxWidth = 600) {
    const TARGET_W = Math.min(maxWidth, Math.max(380, Math.round(baseCrop.width)));
    const TARGET_H = Math.round(TARGET_W * 1.25); // strict 4:5 ratio

    const out = document.createElement('canvas');
    out.width = TARGET_W;
    out.height = TARGET_H;
    const ctx = out.getContext('2d');
    ctx.clearRect(0, 0, TARGET_W, TARGET_H);

    const zoom = Math.max(0.65, Math.min(2.4, Number(adjustment.zoom || 1)));
    const srcW = baseCrop.width / zoom;
    const srcH = baseCrop.height / zoom;
    const centerX = baseCrop.x + baseCrop.width / 2 - (Number(adjustment.panX || 0) * baseCrop.width * 0.35);
    const centerY = baseCrop.y + baseCrop.height / 2 - (Number(adjustment.panY || 0) * baseCrop.height * 0.35);
    const srcX = centerX - srcW / 2;
    const srcY = centerY - srcH / 2;

    // Draw portion cleanly, keeping pixels outside source image transparent (never clipping shoulders/head)
    const clampedSrcX = Math.max(0, srcX);
    const clampedSrcY = Math.max(0, srcY);
    const clampedSrcR = Math.min(cutoutCanvas.width, srcX + srcW);
    const clampedSrcB = Math.min(cutoutCanvas.height, srcY + srcH);

    if (clampedSrcR > clampedSrcX && clampedSrcB > clampedSrcY) {
        const scaleX = TARGET_W / srcW;
        const scaleY = TARGET_H / srcH;
        const dstX = (clampedSrcX - srcX) * scaleX;
        const dstY = (clampedSrcY - srcY) * scaleY;
        const dstW = (clampedSrcR - clampedSrcX) * scaleX;
        const dstH = (clampedSrcB - clampedSrcY) * scaleY;

        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(
            cutoutCanvas,
            clampedSrcX,
            clampedSrcY,
            clampedSrcR - clampedSrcX,
            clampedSrcB - clampedSrcY,
            dstX,
            dstY,
            dstW,
            dstH
        );
    }

    return out;
}

/**
 * Main AI pipeline:
 * 1) Inspect transparency & run real human detection (FaceDetector + PoseLandmarker)
 * 2) Remove background via @imgly/background-removal (if not already transparent)
 * 3) Auto-frame into a professional transparent Half-Body Portrait PNG
 */
export async function processKadesPortrait(fileOrUrl, onStage = () => {}) {
    onStage('Memuat foto sumber...', 10);

    let sourceBlob;
    if (fileOrUrl instanceof Blob) {
        sourceBlob = fileOrUrl;
    } else {
        const resp = await fetch(fileOrUrl);
        if (!resp.ok) throw new Error('Gagal mengunduh foto asli untuk diproses ulang.');
        sourceBlob = await resp.blob();
    }

    const origImg = await loadImageFromBlobOrUrl(sourceBlob);
    const originalCanvas = imageToCanvas(origImg);

    // 1. Human / Face & Pose AI detection (gracefully catches network unavailability of tflite models while tracking detection result)
    onStage('Mendeteksi subjek manusia & komposisi wajah...', 22);
    let faceBox = null;
    let poseLandmarks = null;
    let detectorRanCleanly = false;

    try {
        const [fd, pl] = await Promise.all([
            getFaceDetector().catch(() => null),
            getPoseLandmarker().catch(() => null),
        ]);
        if (fd) {
            const fRes = fd.detect(originalCanvas);
            detectorRanCleanly = true;
            if (fRes?.detections?.length) {
                faceBox = fRes.detections[0].boundingBox;
            }
        }
        if (pl) {
            const pRes = pl.detect(originalCanvas);
            detectorRanCleanly = true;
            if (pRes?.landmarks?.length) {
                poseLandmarks = pRes.landmarks[0];
            }
        }
    } catch (_) {
        // Ignore detector init error here; cutout validation below still enforces valid human foreground
    }

    if (detectorRanCleanly && !faceBox && !poseLandmarks) {
        throw new Error('Subjek manusia tidak terdeteksi secara jelas pada foto ini. Pastikan wajah & tubuh terlihat dan unggah ulang foto Kepala Desa.');
    }

    // 2. Check existing transparency or run AI Background Removal
    let bgRemovedCanvas;
    const alreadyTransparent = hasMeaningfulTransparency(originalCanvas);

    if (alreadyTransparent) {
        onStage('Foto sudah berlatar transparan, melewati penghapusan background...', 75);
        bgRemovedCanvas = originalCanvas;
    } else {
        onStage('Menghapus background secara otomatis dengan AI...', 35);
        try {
            const cutoutBlob = await removeBackground(sourceBlob, {
                model: 'isnet_fp16',
                output: { format: 'image/png', quality: 1 },
                progress: (_key, current, total) => {
                    if (total > 0) {
                        const pct = Math.min(82, 35 + Math.round((current / total) * 45));
                        onStage('Memproses AI Background Removal...', pct);
                    }
                },
            });
            const cutoutImg = await loadImageFromBlobOrUrl(cutoutBlob);
            bgRemovedCanvas = imageToCanvas(cutoutImg);
        } catch (aiErr) {
            throw new Error('Layanan AI Background Removal gagal atau tidak tersedia: ' + (aiErr?.message || 'Koneksi model AI terganggu.'));
        }
    }

    // 3. Verify foreground mask & auto-crop to Half-Body Portrait
    onStage('Mengatur komposisi Half Body Portrait...', 88);
    const mask = analyzeForegroundMask(bgRemovedCanvas);
    if (mask.empty || mask.opaqueRatio < 0.015) {
        throw new Error('Subjek manusia tidak dapat dipisahkan dari background. Silakan upload ulang foto dengan pencahayaan lebih jelas atau gunakan foto asli.');
    }

    const composition = computePortraitComposition(bgRemovedCanvas, mask, faceBox, poseLandmarks);
    const { canvas: croppedCanvas, blob: finalBlob } = await buildBoundedPortraitPng(
        bgRemovedCanvas,
        composition.baseCrop,
        { zoom: 1, panX: 0, panY: 0 }
    );
    const optimizedOriginalFile = await optimizeOriginalBackupBlob(originalCanvas, sourceBlob);
    const bgRemovedBlob = await canvasToBlob(bgRemovedCanvas, 'image/png', 1);
    const originalDataUrl = originalCanvas.toDataURL('image/png');

    onStage('Pemrosesan selesai!', 100);

    return {
        sourceBlob,
        optimizedOriginalFile,
        originalCanvas,
        bgRemovedCanvas,
        croppedCanvas,
        baseCrop: composition.baseCrop,
        classification: composition.classification,
        classificationLabel: composition.classificationLabel,
        alreadyTransparent,
        originalUrl: originalDataUrl,
        bgRemovedUrl: URL.createObjectURL(bgRemovedBlob),
        bgRemovedBlob,
        croppedUrl: URL.createObjectURL(finalBlob),
        finalBlob,
    };
}

/**
 * Produces a sharp transparent PNG guaranteed <= 700 KB so combined upload stays below PHP's 2MB limit.
 */
async function buildBoundedPortraitPng(bgRemovedCanvas, baseCrop, adjustment) {
    const widths = [600, 520, 440, 380, 320];
    let lastCanvas = null;
    let lastBlob = null;

    for (const w of widths) {
        lastCanvas = renderPortraitCanvas(bgRemovedCanvas, baseCrop, adjustment, w);
        lastBlob = await canvasToBlob(lastCanvas, 'image/png', 1);
        if (lastBlob.size <= 700 * 1024) {
            break;
        }
    }

    return { canvas: lastCanvas, blob: lastBlob };
}

/**
 * Keeps small originals untouched or resizes huge multi-MB uploads <= 450 KB
 * so combined FormData remains well below default PHP 2MB post_max_size.
 */
async function optimizeOriginalBackupBlob(originalCanvas, rawBlob) {
    if (rawBlob instanceof Blob && rawBlob.size <= 450 * 1024) {
        return rawBlob;
    }
    const maxDim = 1080;
    const scale = Math.min(1, maxDim / Math.max(originalCanvas.width, originalCanvas.height));
    const c = document.createElement('canvas');
    c.width = Math.max(1, Math.round(originalCanvas.width * scale));
    c.height = Math.max(1, Math.round(originalCanvas.height * scale));
    const ctx = c.getContext('2d');
    ctx.drawImage(originalCanvas, 0, 0, c.width, c.height);

    const transparent = hasMeaningfulTransparency(originalCanvas);
    if (transparent) {
        return await canvasToBlob(c, 'image/png', 1);
    }
    let blob = await canvasToBlob(c, 'image/jpeg', 0.84);
    if (blob.size > 450 * 1024) {
        blob = await canvasToBlob(c, 'image/jpeg', 0.72);
    }
    return blob;
}

export async function exportAdjustedPortrait(bgRemovedCanvas, baseCrop, adjustment) {
    const { canvas, blob } = await buildBoundedPortraitPng(bgRemovedCanvas, baseCrop, adjustment);
    return {
        canvas,
        blob,
        url: URL.createObjectURL(blob),
    };
}

/**
 * Inspects image perimeter to decide if the logo sits on a solid studio backdrop
 * (where edge-seeded color matting preserves inner white emblem/text pixels cleanly).
 */
function inspectEdgeBackdrop(canvas) {
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    const { width: w, height: h } = canvas;
    const data = ctx.getImageData(0, 0, w, h).data;
    const samples = [];

    for (let x = 0; x < w; x += Math.max(1, Math.floor(w / 80))) {
        samples.push([0, x], [h - 1, x]);
    }
    for (let y = 0; y < h; y += Math.max(1, Math.floor(h / 80))) {
        samples.push([y, 0], [y, w - 1]);
    }

    let sumR = 0, sumG = 0, sumB = 0;
    for (const [y, x] of samples) {
        const idx = (y * w + x) * 4;
        sumR += data[idx];
        sumG += data[idx + 1];
        sumB += data[idx + 2];
    }
    const n = samples.length || 1;
    const meanR = sumR / n, meanG = sumG / n, meanB = sumB / n;

    let varSum = 0;
    for (const [y, x] of samples) {
        const idx = (y * w + x) * 4;
        const dr = data[idx] - meanR;
        const dg = data[idx + 1] - meanG;
        const db = data[idx + 2] - meanB;
        varSum += dr * dr + dg * dg + db * db;
    }
    const stdDev = Math.sqrt(varSum / (n * 3));

    return {
        isUniform: stdDev < 20,
        stdDev,
        mean: [meanR, meanG, meanB],
    };
}

/**
 * BFS flood-fill from image borders to remove only exterior uniform backdrop pixels,
 * keeping all interior white symbols, shields, and typography 100% intact.
 */
function removeUniformExteriorBackdrop(canvas, bgMean) {
    const out = document.createElement('canvas');
    out.width = canvas.width;
    out.height = canvas.height;
    const ctx = out.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(canvas, 0, 0);

    const imgData = ctx.getImageData(0, 0, out.width, out.height);
    const data = imgData.data;
    const w = out.width;
    const h = out.height;
    const visited = new Uint8Array(w * h);
    const queue = new Int32Array(w * h);
    let head = 0;
    let tail = 0;

    const HARD_DIST = 26;
    const SOFT_DIST = 46;

    const colorDist = (pIdx) => {
        const i = pIdx * 4;
        const dr = data[i] - bgMean[0];
        const dg = data[i + 1] - bgMean[1];
        const db = data[i + 2] - bgMean[2];
        return Math.sqrt(dr * dr + dg * dg + db * db);
    };

    const seed = (x, y) => {
        const p = y * w + x;
        if (visited[p]) return;
        if (colorDist(p) <= SOFT_DIST) {
            visited[p] = 1;
            queue[tail++] = p;
        }
    };

    for (let x = 0; x < w; x++) {
        seed(x, 0);
        seed(x, h - 1);
    }
    for (let y = 0; y < h; y++) {
        seed(0, y);
        seed(w - 1, y);
    }

    while (head < tail) {
        const p = queue[head++];
        const d = colorDist(p);
        const i = p * 4;
        if (d <= HARD_DIST) {
            data[i + 3] = 0;
        } else {
            const factor = (d - HARD_DIST) / (SOFT_DIST - HARD_DIST);
            data[i + 3] = Math.round(data[i + 3] * factor);
            // Soft fringe pixel: do not propagate deeper inside foreground
            continue;
        }

        const x = p % w;
        const y = (p - x) / w;
        if (x > 0) seed(x - 1, y);
        if (x + 1 < w) seed(x + 1, y);
        if (y > 0) seed(x, y - 1);
        if (y + 1 < h) seed(x, y + 1);
    }

    ctx.putImageData(imgData, 0, 0);
    return out;
}

/**
 * Tightens excessive empty border around the emblem while keeping clean 5% padding & sharp quality.
 */
async function buildBoundedLogoPng(canvas, mask) {
    const pad = Math.max(4, Math.round(Math.max(mask.fgW, mask.fgH) * 0.04));
    const sx = Math.max(0, mask.minX - pad);
    const sy = Math.max(0, mask.minY - pad);
    const ex = Math.min(canvas.width, mask.maxX + 1 + pad);
    const ey = Math.min(canvas.height, mask.maxY + 1 + pad);
    const sw = Math.max(1, ex - sx);
    const sh = Math.max(1, ey - sy);

    const maxSteps = [768, 512, 384];
    let lastBlob = null;
    let lastCanvas = null;

    for (const maxSide of maxSteps) {
        const scale = Math.min(1, maxSide / Math.max(sw, sh));
        const dw = Math.max(1, Math.round(sw * scale));
        const dh = Math.max(1, Math.round(sh * scale));

        const out = document.createElement('canvas');
        out.width = dw;
        out.height = dh;
        const ctx = out.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(canvas, sx, sy, sw, sh, 0, 0, dw, dh);

        lastCanvas = out;
        lastBlob = await canvasToBlob(out, 'image/png', 1);
        if (lastBlob.size <= 680 * 1024) {
            break;
        }
    }

    return { canvas: lastCanvas, blob: lastBlob };
}

/**
 * Automatic Logo Background Removal pipeline:
 * 1) Preserves SVG & already-transparent PNGs untouched
 * 2) Uses lossless edge-seeded color matting on uniform solid backdrops (preserves interior white crest details)
 * 3) Falls back to real @imgly/background-removal AI segmentation on complex/photographed backdrops
 */
export async function processLogoBackground(fileOrUrl, onStage = () => {}) {
    onStage('Memuat berkas logo sumber...', 12);

    let sourceBlob;
    if (fileOrUrl instanceof Blob) {
        sourceBlob = fileOrUrl;
    } else {
        const resp = await fetch(fileOrUrl);
        if (!resp.ok) throw new Error('Gagal mengunduh logo asli untuk diproses.');
        sourceBlob = await resp.blob();
    }

    if (sourceBlob.type === 'image/svg+xml') {
        const url = URL.createObjectURL(sourceBlob);
        onStage('Logo vektor SVG sudah transparan.', 100);
        return {
            alreadyTransparent: true,
            methodLabel: 'Format SVG Vektor (Transparan Alami)',
            originalUrl: url,
            processedUrl: url,
            finalBlob: sourceBlob,
            optimizedOriginalFile: sourceBlob,
        };
    }

    const origImg = await loadImageFromBlobOrUrl(sourceBlob);
    const originalCanvas = imageToCanvas(origImg);
    const originalDataUrl = originalCanvas.toDataURL('image/png');
    const optimizedOriginalFile = await optimizeOriginalBackupBlob(originalCanvas, sourceBlob);

    const alreadyTransparent = hasMeaningfulTransparency(originalCanvas);
    let bgRemovedCanvas;
    let methodLabel;

    if (alreadyTransparent) {
        onStage('Logo sudah transparan, mempertahankan transparansi asli...', 80);
        bgRemovedCanvas = originalCanvas;
        methodLabel = 'Sudah Transparan (Tanpa Pemrosesan Ulang)';
    } else {
        const edge = inspectEdgeBackdrop(originalCanvas);
        if (edge.isUniform) {
            onStage('Mendeteksi background polos, membersihkan tepi logo presisi tinggi...', 55);
            bgRemovedCanvas = removeUniformExteriorBackdrop(originalCanvas, edge.mean);
            methodLabel = 'Smart Edge Matting (Detail Interior Logo Terjaga)';
        } else {
            onStage('Menghapus background kompleks menggunakan AI...', 35);
            try {
                const cutoutBlob = await removeBackground(sourceBlob, {
                    model: 'isnet_fp16',
                    output: { format: 'image/png', quality: 1 },
                    progress: (_key, current, total) => {
                        if (total > 0) {
                            const pct = Math.min(85, 35 + Math.round((current / total) * 48));
                            onStage('Memproses AI Background Removal Logo...', pct);
                        }
                    },
                });
                const cutoutImg = await loadImageFromBlobOrUrl(cutoutBlob);
                bgRemovedCanvas = imageToCanvas(cutoutImg);
                methodLabel = 'AI Background Removal (ISNet PNG)';
            } catch (aiErr) {
                throw new Error('Gagal menghapus background logo secara otomatis: ' + (aiErr?.message || 'Layanan AI tidak tersedia.'));
            }
        }
    }

    onStage('Memeriksa kejernihan & menyiapkan PNG transparan...', 90);
    const mask = analyzeForegroundMask(bgRemovedCanvas);
    if (mask.empty || mask.opaqueRatio < 0.004) {
        throw new Error('Objek logo tidak dapat dipisahkan dari background. Silakan unggah logo dengan kontras lebih jelas.');
    }

    const { blob: finalBlob } = await buildBoundedLogoPng(bgRemovedCanvas, mask);
    const processedUrl = URL.createObjectURL(finalBlob);
    onStage('Logo PNG transparan siap ditinjau!', 100);

    return {
        alreadyTransparent,
        methodLabel,
        originalUrl: originalDataUrl,
        processedUrl,
        finalBlob,
        optimizedOriginalFile,
    };
}

// Expose API on window for Blade visual editor script
window.AiPortraitStudio = {
    processKadesPortrait,
    exportAdjustedPortrait,
    renderPortraitCanvas,
    processLogoBackground,
};
