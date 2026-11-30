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

// Visori che ruotano con lo scroll (data-scroll-from / data-scroll-to, vedi components/headset-viewer).
// Per ogni visore si calcola quanto della sua sezione è stato "attraversato" (0 → 1)
// e si sceglie l'angolo della telecamera a metà strada tra "from" e "to".
function setupScrollRotate() {
    // Quelli dentro una scena [data-scene] li muove setupScrollScene, qui si saltano.
    const viewers = [...document.querySelectorAll('[data-scroll-from]')].filter((el) => !el.closest('[data-scene]'));
    if (!viewers.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // "-40deg 80deg" → [-40, 80]
    const parse = (value) => value.split(' ').map(parseFloat);
    const items = viewers.map((el) => ({
        el,
        section: el.closest('section') ?? el,
        from: parse(el.dataset.scrollFrom),
        to: parse(el.dataset.scrollTo),
    }));

    let ticking = false;
    const update = () => {
        ticking = false;
        for (const { el, section, from, to } of items) {
            const rect = section.getBoundingClientRect();
            const top = rect.top + window.scrollY;
            // Inizia quando la sezione entra nello schermo (o subito, se è già visibile) e finisce quando esce in alto.
            const begin = Math.max(0, top - window.innerHeight);
            const end = top + rect.height;
            const progress = Math.min(1, Math.max(0, (window.scrollY - begin) / (end - begin)));
            const theta = from[0] + (to[0] - from[0]) * progress;
            const phi = from[1] + (to[1] - from[1]) * progress;
            el.setAttribute('camera-orbit', `${theta}deg ${phi}deg auto`);
        }
    };
    const onScroll = () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    update();
}

document.addEventListener('DOMContentLoaded', setupScrollRotate);

// Scena 3D guidata dallo scroll (homepage): un solo visore fisso sullo schermo che si sposta,
// gira e cambia grandezza seguendo i "fotogrammi chiave" scritti in data-keyframes.
// progress = quanta parte della scena è stata scorsa: 0 all'inizio, 1 quando la sua fine tocca il fondo dello schermo.
function setupScrollScene() {
    const scene = document.querySelector('[data-scene]');
    const holder = scene?.querySelector('[data-scene-model]');
    const viewer = holder?.querySelector('model-viewer');
    if (!scene || !holder) {
        return;
    }

    const keyframes = JSON.parse(scene.dataset.keyframes);
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    // Curva morbida: parte e arriva piano, veloce a metà.
    const ease = (t) => t * t * (3 - 2 * t);

    // Valore di una proprietà (left, theta...) al punto "progress", a metà strada tra i due fotogrammi vicini.
    const valueAt = (progress, key) => {
        let i = 0;
        while (i < keyframes.length - 2 && progress > keyframes[i + 1].at) {
            i++;
        }
        const a = keyframes[i];
        const b = keyframes[i + 1];
        const t = ease(Math.min(1, Math.max(0, (progress - a.at) / (b.at - a.at))));
        return a[key] + (b[key] - a[key]) * t;
    };

    let ticking = false;
    const update = () => {
        ticking = false;
        const rect = scene.getBoundingClientRect();
        const scrollable = rect.height - window.innerHeight;
        const progress = reduceMotion ? 0 : Math.min(1, Math.max(0, -rect.top / Math.max(1, scrollable)));

        holder.style.left = `${valueAt(progress, 'left')}%`;
        holder.style.transform = `scale(${valueAt(progress, 'scale')})`;
        viewer?.setAttribute('camera-orbit', `${valueAt(progress, 'theta')}deg ${valueAt(progress, 'phi')}deg auto`);
    };
    const onScroll = () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    update();
}

document.addEventListener('DOMContentLoaded', setupScrollScene);
