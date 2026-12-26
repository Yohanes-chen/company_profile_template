const form = document.querySelector('[data-appearance]');
const frame = document.querySelector('[data-preview-frame]');
const iframe = frame.querySelector('iframe');
const sizeButtons = [...document.querySelectorAll('[data-preview-width]')];
let width = 1280;
let scroll = 0;
let timer;

function loadPreview() {
    const query = new URLSearchParams(new FormData(form));
    query.delete('_token');
    query.delete('_method');
    scroll = iframe.contentWindow?.scrollY ?? 0;
    // replace() supaya tombol Kembali di browser tidak melewati setiap pratinjau.
    iframe.contentWindow.location.replace(`${form.dataset.previewUrl}?${query}`);
}

function fitPreview() {
    const scale = Math.min(frame.clientWidth / width, 1);
    iframe.style.width = `${width}px`;
    iframe.style.height = `${frame.clientHeight / scale}px`;
    iframe.style.transform = `scale(${scale})`;
    iframe.style.left = `${(frame.clientWidth - width * scale) / 2}px`;
}

iframe.addEventListener('load', () => {
    const top = scroll;
    window.setTimeout(() => iframe.contentWindow.scrollTo({ top, behavior: 'instant' }), 60);
});

form.addEventListener('input', (event) => {
    const { dark, soft, accent } = event.target.dataset;

    // Palet siap pakai menjadi titik awal kalau kemudian memilih warna sendiri.
    if (dark) {
        form.elements['colors[dark]'].value = dark;
        form.elements['colors[soft]'].value = soft;
        form.elements['colors[accent]'].value = accent;
    }

    window.clearTimeout(timer);
    timer = window.setTimeout(loadPreview, 200);
});

sizeButtons.forEach((button) => button.addEventListener('click', () => {
    width = Number(button.dataset.previewWidth);
    sizeButtons.forEach((other) => other.setAttribute('aria-pressed', String(other === button)));
    fitPreview();
}));

new ResizeObserver(fitPreview).observe(frame);
fitPreview();
loadPreview();
