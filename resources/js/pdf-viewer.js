import * as pdfjsLib from 'pdfjs-dist/build/pdf.mjs';
import workerSrc from 'pdfjs-dist/build/pdf.worker.mjs?url';

pdfjsLib.GlobalWorkerOptions.workerSrc = workerSrc;

/**
 * Render a PDF inside `container` and emit a callback with the
 * current visible page number whenever the user scrolls.
 *
 * @param {HTMLElement} container
 * @param {string} url
 * @param {(page: number, total: number) => void} onPageView
 */
export async function initPdfViewer(container, url, onPageView) {
    container.innerHTML = '';
    container.style.overflowY = 'auto';
    container.style.background = '#525659';
    container.style.padding = '16px 0';

    const loadingEl = document.createElement('div');
    loadingEl.className = 'text-center text-sm text-white py-8';
    loadingEl.textContent = 'Loading document...';
    container.appendChild(loadingEl);

    let pdf;
    try {
        pdf = await pdfjsLib.getDocument({ url, withCredentials: true }).promise;
    } catch (err) {
        loadingEl.textContent = 'Unable to load document.';
        console.error(err);
        return;
    }

    container.removeChild(loadingEl);

    const total = pdf.numPages;
    const pageEls = [];

    for (let i = 1; i <= total; i++) {
        const wrapper = document.createElement('div');
        wrapper.dataset.pageNumber = String(i);
        wrapper.style.margin = '0 auto 12px';
        wrapper.style.background = 'white';
        wrapper.style.boxShadow = '0 1px 3px rgba(0,0,0,0.3)';
        wrapper.style.maxWidth = '100%';

        const canvas = document.createElement('canvas');
        canvas.style.display = 'block';
        canvas.style.maxWidth = '100%';
        canvas.style.height = 'auto';
        wrapper.appendChild(canvas);
        container.appendChild(wrapper);
        pageEls.push(wrapper);

        // Render page
        const page = await pdf.getPage(i);
        const viewport = page.getViewport({ scale: 1.4 });
        const ctx = canvas.getContext('2d');
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        page.render({ canvasContext: ctx, viewport }).promise.catch(() => {});
    }

    // Always count first page as seen
    onPageView(1, total);

    // Track which pages have crossed > 60% of the viewport.
    const seen = new Set([1]);
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting && entry.intersectionRatio >= 0.6) {
                const page = parseInt(entry.target.dataset.pageNumber, 10);
                if (!seen.has(page)) {
                    seen.add(page);
                    onPageView(page, total);
                }
            }
        });
    }, { root: container, threshold: [0.6] });

    pageEls.forEach((el) => observer.observe(el));
}

window.initPdfViewer = initPdfViewer;
