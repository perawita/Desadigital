import { createWorker } from 'tesseract.js';
import * as pdfjsLib from 'pdfjs-dist';
import pdfWorkerUrl from 'pdfjs-dist/build/pdf.worker.min.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = pdfWorkerUrl;

/**
 * Load an image File/Blob into an HTMLImageElement.
 */
async function loadImage(blob) {
    const imgUrl = URL.createObjectURL(blob);
    try {
        return await new Promise((resolve, reject) => {
            const i = new Image();
            i.onload = () => resolve(i);
            i.onerror = () => reject(new Error('Gagal memuat gambar KTP/KK.'));
            i.src = imgUrl;
        });
    } finally {
        URL.revokeObjectURL(imgUrl);
    }
}

/**
 * Preprocess image on an offscreen canvas:
 * - Upscale to at least 1800px wide
 * - Optional left-crop (0..74% width) to remove KTP photo/signature noise
 * - Blue-weighted luminance (0.15R + 0.30G + 0.55B) to suppress cyan e-KTP background
 * - Optional integral-image local adaptive thresholding to eliminate glare/uneven lighting
 */
async function preprocessImageForOcr(blob, { adaptive = false, cropLeftRatio = 1 } = {}) {
    const img = await loadImage(blob);
    const srcW = Math.round(img.naturalWidth * cropLeftRatio);
    const srcH = img.naturalHeight;

    const minWidth = 1800;
    const scale = srcW < minWidth ? minWidth / srcW : 1;
    const w = Math.min(2800, Math.round(srcW * scale));
    const h = Math.min(2800, Math.round(srcH * scale));

    const canvas = document.createElement('canvas');
    canvas.width = w;
    canvas.height = h;
    const ctx = canvas.getContext('2d', { willReadFrequently: true });
    ctx.drawImage(img, 0, 0, srcW, srcH, 0, 0, w, h);

    const imgData = ctx.getImageData(0, 0, w, h);
    const d = imgData.data;
    const gray = new Float32Array(w * h);

    for (let i = 0, p = 0; i < d.length; i += 4, p++) {
        // Blue-weighted luminance makes cyan e-KTP background bright while keeping black ink dark
        const lum = 0.15 * d[i] + 0.30 * d[i + 1] + 0.55 * d[i + 2];
        gray[p] = lum;
        if (!adaptive) {
            const adj = Math.max(0, Math.min(255, Math.round((lum - 128) * 1.35 + 128)));
            d[i] = d[i + 1] = d[i + 2] = adj;
        }
    }

    if (adaptive) {
        // Integral image for fast local adaptive mean thresholding
        const integral = new Float64Array((w + 1) * (h + 1));
        for (let y = 1; y <= h; y++) {
            let rowSum = 0;
            const rowOff = (y - 1) * w;
            const intOff = y * (w + 1);
            const prevOff = (y - 1) * (w + 1);
            for (let x = 1; x <= w; x++) {
                rowSum += gray[rowOff + x - 1];
                integral[intOff + x] = integral[prevOff + x] + rowSum;
            }
        }

        const radius = Math.max(12, Math.round(w / 75));
        const offset = 10;
        for (let y = 0; y < h; y++) {
            const y1 = Math.max(0, y - radius);
            const y2 = Math.min(h - 1, y + radius);
            for (let x = 0; x < w; x++) {
                const x1 = Math.max(0, x - radius);
                const x2 = Math.min(w - 1, x + radius);
                const area = (x2 - x1 + 1) * (y2 - y1 + 1);
                const sum =
                    integral[(y2 + 1) * (w + 1) + (x2 + 1)] -
                    integral[y1 * (w + 1) + (x2 + 1)] -
                    integral[(y2 + 1) * (w + 1) + x1] +
                    integral[y1 * (w + 1) + x1];
                const mean = sum / area;
                const p = y * w + x;
                const val = gray[p] < (mean - offset) ? 0 : 255;
                const idx = p * 4;
                d[idx] = d[idx + 1] = d[idx + 2] = val;
            }
        }
    }

    ctx.putImageData(imgData, 0, 0);
    return await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
}

/**
 * Extract digital text from PDF if present; otherwise render pages to PNG Blobs for OCR.
 */
async function extractPdfTextOrBlobs(file, onProgress) {
    onProgress('Membaca file PDF KTP/KK secara lokal...');
    const buffer = await file.arrayBuffer();
    const pdf = await pdfjsLib.getDocument({ data: buffer }).promise;
    const maxPages = Math.min(pdf.numPages, 2);

    let digitalText = '';
    for (let p = 1; p <= maxPages; p++) {
        const page = await pdf.getPage(p);
        const content = await page.getTextContent();
        let lastY = null;
        const lines = [];
        let curLine = [];
        for (const item of content.items) {
            if (!('str' in item)) continue;
            const y = item.transform ? Math.round(item.transform[5]) : null;
            if (lastY !== null && y !== null && Math.abs(y - lastY) > 4) {
                if (curLine.length) lines.push(curLine.join(' ').trim());
                curLine = [];
            }
            if (item.str.trim() !== '') curLine.push(item.str.trim());
            if (y !== null) lastY = y;
        }
        if (curLine.length) lines.push(curLine.join(' ').trim());
        digitalText += lines.join('\n') + '\n';
    }

    if (digitalText.trim().length >= 60) {
        return { text: digitalText.trim(), blobs: [] };
    }

    onProgress('PDF berupa hasil scan, merender halaman untuk OCR...');
    const blobs = [];
    for (let p = 1; p <= maxPages; p++) {
        const page = await pdf.getPage(p);
        const viewport = page.getViewport({ scale: 2.5 });
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(viewport.width);
        canvas.height = Math.round(viewport.height);
        const ctx = canvas.getContext('2d');
        await page.render({ canvasContext: ctx, viewport }).promise;
        const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
        if (blob) blobs.push(blob);
    }
    return { text: '', blobs };
}

async function recognizeBlob(blob, worker, options) {
    const processed = await preprocessImageForOcr(blob, options);
    const { data } = await worker.recognize(processed);
    return (data?.text || '').trim();
}

export async function runLocalKtpKkOcr(file, onProgress = () => {}) {
    if (!file) {
        throw new Error('Pilih file gambar atau PDF KTP/KK terlebih dahulu.');
    }

    const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
    const isImage = file.type.startsWith('image/');
    if (!isPdf && !isImage) {
        throw new Error('Format didukung: JPG, PNG, WEBP, atau PDF.');
    }

    let sourceBlobs = [];
    if (isPdf) {
        const pdfRes = await extractPdfTextOrBlobs(file, onProgress);
        if (pdfRes.text) {
            return pdfRes.text;
        }
        sourceBlobs = pdfRes.blobs;
    } else {
        sourceBlobs = [file];
    }

    onProgress('Memuat engine OCR lokal (Bahasa Indonesia)...');
    const worker = await createWorker(['ind', 'eng'], 1, {
        logger: (m) => {
            if (m.status === 'recognizing text' && typeof m.progress === 'number') {
                onProgress(`Membaca teks KTP/KK secara lokal (${Math.round(m.progress * 100)}%)...`);
            }
        },
    });

    try {
        await worker.setParameters({ tessedit_pageseg_mode: '6' });
        const pageTexts = [];

        for (const blob of sourceBlobs) {
            const img = await loadImage(blob);
            const isLandscape = img.naturalWidth > img.naturalHeight * 1.25;

            onProgress('Meningkatkan ketajaman teks (Adaptive Threshold)...');
            let text = await recognizeBlob(blob, worker, { adaptive: true, cropLeftRatio: 1 });

            const upper = text.toUpperCase();
            const looksLikeKk = upper.includes('KARTU KELUARGA') || upper.includes('KEPALA KELUARGA');

            // For landscape KTP, re-scan left 74% (excluding pasfoto/signature) for much cleaner field lines
            if (isLandscape && !looksLikeKk) {
                onProgress('Memfokuskan pembacaan pada area teks KTP...');
                const ktpCropText = await recognizeBlob(blob, worker, { adaptive: true, cropLeftRatio: 0.74 });
                if (ktpCropText.length >= 20) {
                    text = ktpCropText;
                }
            }

            // Fallback non-adaptive pass if adaptive returned too few characters
            if (text.length < 35) {
                onProgress('Mencoba pembacaan kontras standar...');
                const stdText = await recognizeBlob(blob, worker, { adaptive: false, cropLeftRatio: isLandscape && !looksLikeKk ? 0.74 : 1 });
                if (stdText.length > text.length) {
                    text = stdText;
                }
            }

            if (text) pageTexts.push(text);
        }

        return pageTexts.join('\n');
    } finally {
        await worker.terminate();
    }
}

export async function createDocumentPreviewUrl(file) {
    if (!file) return null;
    const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
    if (!isPdf) {
        return URL.createObjectURL(file);
    }
    const buffer = await file.arrayBuffer();
    const pdf = await pdfjsLib.getDocument({ data: buffer }).promise;
    const page = await pdf.getPage(1);
    const viewport = page.getViewport({ scale: 1.8 });
    const canvas = document.createElement('canvas');
    canvas.width = Math.round(viewport.width);
    canvas.height = Math.round(viewport.height);
    const ctx = canvas.getContext('2d');
    await page.render({ canvasContext: ctx, viewport }).promise;
    return await new Promise((resolve) => {
        canvas.toBlob((blob) => resolve(blob ? URL.createObjectURL(blob) : null), 'image/png');
    });
}

window.KtpKkLocalOcr = {
    runLocalKtpKkOcr,
    createDocumentPreviewUrl,
};
