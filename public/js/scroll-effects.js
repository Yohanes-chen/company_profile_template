const progress = document.querySelector('[data-scroll-progress]');
const progressFill = document.querySelector('[data-scroll-progress-fill]');
const revealElements = document.querySelectorAll('[data-scroll-reveal]');

let animationFrameRequested = false;

const updateScrollProgress = () => {
    if (!progress || !progressFill || animationFrameRequested) {
        return;
    }

    animationFrameRequested = true;

    window.requestAnimationFrame(() => {
        const documentHeight = Math.max(
            document.documentElement.scrollHeight,
            document.body.scrollHeight,
        );
        const scrollableHeight = Math.max(documentHeight - window.innerHeight, 0);
        const progressRatio = scrollableHeight === 0
            ? 0
            : Math.min(Math.max(window.scrollY / scrollableHeight, 0), 1);

        progressFill.style.transform = `scaleX(${progressRatio})`;
        progress.setAttribute('aria-valuenow', String(Math.round(progressRatio * 100)));
        animationFrameRequested = false;
    });
};

window.addEventListener('scroll', updateScrollProgress, { passive: true });
window.addEventListener('resize', updateScrollProgress);
window.addEventListener('load', updateScrollProgress, { once: true });
window.addEventListener('pageshow', updateScrollProgress);
updateScrollProgress();

if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('scroll-effects-ready');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -8% 0px',
    });

    revealElements.forEach((element) => revealObserver.observe(element));
}
