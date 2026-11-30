/**
 * JavaScript di Quest.
 */

// Il visualizzatore 3D (model-viewer, ~1 MB) si carica solo nelle pagine che lo usano.
if (document.querySelector('model-viewer')) {
    import('@google/model-viewer');
}

// Animazione "stile Apple": gli elementi con data-reveal compaiono dolcemente quando entrano nello schermo.
function setupReveal() {
    const elements = document.querySelectorAll('[data-reveal]:not(.is-visible)');

    if (!('IntersectionObserver' in window)) {
        elements.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );

    elements.forEach((el) => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', setupReveal);
document.addEventListener('livewire:navigated', setupReveal);
