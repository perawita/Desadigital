import { createWorker } from 'tesseract.js';

/**
 * Preprocess image on an offscreen canvas (upscale + grayscale + contrast boost,
 * plus optional Otsu binarization pass for blue/textured e-KTP backgrounds).
 */
async function preprocessImageForOcr(file, binarize = false) {
    const imgUrl = URL.createObjectURL(file);
    try {
        const img = await new Promise((resolve, reject) => {
            const i = new Image();
            i.onload = () => resolve(i);
            i.onerror = () => reject(new Error('Gagal memuat gambar KTP/KK.'));
            i.src = imgUrl;
        });

        const minWidth = 1800;
        const scale = img.naturalWidth < minWidth ? minWidth / img.naturalWidth : 1;
        const w = Math.min(2800, Math.round(img.naturalWidth * scale));
        const h = Math.min(2800, Math.round(img.naturalHeight * scale));

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(img, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const d = imgData.data;
        const contrast = 1.38;
        const grays = new Uint8ClampedArray(w * h);
        const hist = new Int32Array(256);

        for (let i = 0, p = 0; i < d.length; i += 4, p++) {
            // Weight Red slightly higher to suppress cyan/blue e-KTP background noise
            const gray = 0.42 * d[i] + 0.45 * d[i + 1] + 0.13 * d[i + 2];
            const adj = Math.max(0, Math.min(255, Math.round((gray - 128) * contrast + 128)));
            grays[p] = adj;
            hist[adj]++;
            if (!binarize) {
                d[i] = d[i + 1] = d[i + 2] = adj;
            }
        }

        if (binarize) {
            // Otsu threshold
            const total = w * h;
            let sum = 0;
            for (let t = 0; t < 256; t++) sum += t * hist[t];
            let sumB = 0;
            let wB = 0;
            let varMax = 0;
            let threshold = 128;
            for (let t = 0; t < 256; t++) {
                wB += hist[t];
                if (wB === 0) continue;
                const wF = total - wB;
                if (wF === 0) break;
                sumB += t * hist[t];
                const mB = sumB / wB;
                const mF = (sum - sumB) / wF;
                const varBetween = wB * wF * (mB - mF) * (mB - mF);
                if (varBetween > varMax) {
                    varMax = varBetween;
                    threshold = t;
                }
            }
            for (let i = 0, p = 0; i < d.length; i += 4, p++) {
                const v = grays[p] >= threshold ? 255 : 0;
                d[i] = d[i + 1] = d[i + 2] = v;
            }
        }

        ctx.putImageData(imgData, 0, 0);

        return await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
    } finally {
        URL.revokeObjectURL(imgUrl);
    }
}

export async function runLocalKtpKkOcr(file, onProgress = () => {}) {
    if (!file || !file.type.startsWith('image/')) {
        throw new Error('Mode OCR lokal mendukung file gambar (JPG, PNG, WEBP). Silakan unggah foto KTP/KK.');
    }

    onProgress('Menyiapkan kontras gambar KTP/KK...');
    const processedBlob = await preprocessImageForOcr(file, false);

    onProgress('Memuat engine OCR lokal (Bahasa Indonesia)...');
    const worker = await createWorker(['ind', 'eng'], 1, {
        logger: (m) => {
            if (m.status === 'recognizing text' && typeof m.progress === 'number') {
                onProgress(`Membaca teks KTP/KK secara lokal (${Math.round(m.progress * 100)}%)...`);
            }
        },
    });

    try {
        await worker.setParameters({
            tessedit_pageseg_mode: '6',
        });
        const { data } = await worker.recognize(processedBlob);
        let text = (data?.text || '').trim();

        // Fallback pass dengan Otsu binarization jika hasil pass pertama terlalu minim
        const digitCount = (text.match(/\d/g) || []).length;
        if (text.length < 35 || digitCount < 8) {
            onProgress('Meningkatkan ketajaman teks KTP/KK (pass 2)...');
            const binBlob = await preprocessImageForOcr(file, true);
            const res2 = await worker.recognize(binBlob);
            const text2 = (res2?.text || '').trim();
            if (text2.length > text.length) {
                text = text2;
            }
        }

        return text;
    } finally {
        await worker.terminate();
    }
}

window.KtpKkLocalOcr = {
    runLocalKtpKkOcr,
};
