import { createWorker } from 'tesseract.js';

/**
 * Preprocess image on an offscreen canvas (upscale + grayscale + mild contrast boost)
 * so Tesseract reads Indonesian KTP/KK text much more accurately.
 */
async function preprocessImageForOcr(file) {
    const imgUrl = URL.createObjectURL(file);
    try {
        const img = await new Promise((resolve, reject) => {
            const i = new Image();
            i.onload = () => resolve(i);
            i.onerror = () => reject(new Error('Gagal memuat gambar KTP/KK.'));
            i.src = imgUrl;
        });

        const minWidth = 1400;
        const scale = img.naturalWidth < minWidth ? minWidth / img.naturalWidth : 1;
        const w = Math.min(2600, Math.round(img.naturalWidth * scale));
        const h = Math.min(2600, Math.round(img.naturalHeight * scale));

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(img, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const d = imgData.data;
        const contrast = 1.28;
        for (let i = 0; i < d.length; i += 4) {
            const gray = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
            const adj = Math.max(0, Math.min(255, (gray - 128) * contrast + 128));
            d[i] = d[i + 1] = d[i + 2] = adj;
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
    const processedBlob = await preprocessImageForOcr(file);

    onProgress('Memuat engine OCR lokal (Bahasa Indonesia)...');
    const worker = await createWorker(['ind', 'eng'], 1, {
        logger: (m) => {
            if (m.status === 'recognizing text' && typeof m.progress === 'number') {
                onProgress(`Membaca teks KTP/KK secara lokal (${Math.round(m.progress * 100)}%)...`);
            }
        },
    });

    try {
        const { data } = await worker.recognize(processedBlob);
        return data?.text || '';
    } finally {
        await worker.terminate();
    }
}

window.KtpKkLocalOcr = {
    runLocalKtpKkOcr,
};
