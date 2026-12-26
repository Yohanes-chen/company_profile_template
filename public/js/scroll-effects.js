import { createSiteObject } from './site-object.js';

const root = document.documentElement;
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const motion = !reducedMotion.matches;
const scenes = [...document.querySelectorAll('[data-scene]')].map((element) => ({
    element,
    name: element.dataset.scene,
    stage: element.querySelector('.scene-stage'),
    settle: Number(element.dataset.settle ?? 0),
    ground: parseColor(element.dataset.ground),
    top: 0,
    height: 0,
}));
const sceneByName = Object.fromEntries(scenes.map((scene) => [scene.name, scene]));
const dockLinks = [...document.querySelectorAll('[data-dock] a')];
const heroCopy = document.querySelector('[data-hero-copy]');
const heroFoot = document.querySelector('[data-hero-foot]');
const heroFrame = document.querySelector('[data-hero-frame]');
const heroSlot = document.querySelector('[data-hero-slot]');
const deck = document.querySelector('[data-deck]');
const deckCards = [...document.querySelectorAll('[data-deck] .deck-card')];
const gallery = document.querySelector('[data-gallery]');
const galleryCards = [...document.querySelectorAll('[data-gallery] .gallery-card')];
const contactGround = document.querySelector('[data-contact-ground]');
const statement = document.querySelector('[data-words]');
const canvas = document.querySelector('[data-site-object]');

function parseColor(hex) {
    return [1, 3, 5].map((start) => Number.parseInt(hex.slice(start, start + 2), 16));
}

const clamp = (value, low = 0, high = 1) => Math.min(Math.max(value, low), high);
const mix = (a, b, amount) => a + (b - a) * amount;
const mixColor = (a, b, amount) => a.map((value, index) => mix(value, b[index], amount));
const smooth = (value) => value * value * (3 - 2 * value);
const easeOut = (value) => 1 - (1 - value) ** 3;

let viewportWidth = 0;
let viewportHeight = 0;
let heroPinned = false;
let frameBox = null;
let deckOffsets = [];
let cardCenters = [];
let galleryTravel = 0;
let words = [];
let scrollPosition = window.scrollY;
let pointer = { x: 0, y: 0 };
let lean = { x: 0, y: 0 };
let activeIndex = -1;
let lastFrame = 0;
let slowFrames = 0;

if (motion) {
    root.classList.add('motion');
    words = statement ? splitWords(statement) : [];
}

const siteObject = canvas ? createSiteObject(canvas) : null;
root.classList.toggle('no-webgl', !siteObject);
const slots = [...document.querySelectorAll('[data-object]')].map((element) => ({
    element,
    shape: element.dataset.object,
    tint: parseColor(element.dataset.tint),
    scene: scenes.find((scene) => scene.element.contains(element)),
}));

function splitWords(element) {
    const fragment = document.createDocumentFragment();
    const spans = element.textContent.trim().split(/\s+/).map((text, index) => {
        const span = document.createElement('span');
        span.className = 'word';
        span.textContent = text;
        fragment.append(index ? ' ' : '', span);

        return span;
    });
    element.replaceChildren(fragment);

    return spans;
}

/** Sematkan adegan hanya bila seluruh isinya muat di layar, agar tidak ada yang terpotong. */
function pinWhenItFits(scene) {
    scene.element.classList.add('is-pinned');

    const { stage } = scene;
    const floor = stage.getBoundingClientRect().bottom - Number.parseFloat(getComputedStyle(stage).paddingBottom);
    const reachesDock = [...stage.querySelectorAll('.hero-copy, .deck, .gallery-card')]
        .some((element) => element.getBoundingClientRect().bottom > floor + 1);

    if (reachesDock || stage.scrollHeight > stage.clientHeight + 1) {
        scene.element.classList.remove('is-pinned');
    }

    return scene.element.classList.contains('is-pinned');
}

function measure() {
    viewportWidth = root.clientWidth;
    viewportHeight = window.innerHeight;

    if (motion) {
        [...deckCards, ...galleryCards, gallery, heroFrame, heroSlot, heroCopy].forEach((element) => element?.style.removeProperty('transform'));

        heroPinned = pinWhenItFits(sceneByName.hero);
        const deckPinned = deckCards.length > 1 && pinWhenItFits(sceneByName.services);
        const deckBox = deck?.getBoundingClientRect();
        deckOffsets = deckPinned ? deckCards.map((card) => {
            const box = card.getBoundingClientRect();

            return {
                x: deckBox.left + deckBox.width / 2 - (box.left + box.width / 2),
                y: deckBox.top + deckBox.height / 2 - (box.top + box.height / 2),
            };
        }) : [];

        const galleryPinned = galleryCards.length > 1 && pinWhenItFits(sceneByName.projects);
        galleryTravel = galleryPinned ? Math.max(gallery.offsetWidth - viewportWidth, 0) : 0;
        cardCenters = galleryPinned ? galleryCards.map((card) => card.offsetLeft + card.offsetWidth / 2) : [];
        sceneByName.projects?.element.style.setProperty('--travel', `${galleryTravel}px`);

        if (heroFrame) {
            const box = heroFrame.getBoundingClientRect();
            const stage = sceneByName.hero.stage.getBoundingClientRect();
            frameBox = { x: box.left + box.width / 2, y: box.top - stage.top + box.height / 2, width: box.width, height: box.height };
        }
    }

    scenes.forEach((scene) => {
        const box = scene.element.getBoundingClientRect();
        scene.top = box.top + window.scrollY;
        scene.height = box.height;
    });
    siteObject?.resize();
}

const sceneProgress = (scene, scroll) => clamp((scroll - scene.top) / Math.max(scene.height - viewportHeight, 1));
const settledScroll = (scene) => scene.top + scene.settle * Math.max(scene.height - viewportHeight, 0);

function renderHero(scroll) {
    if (!heroPinned) {
        return;
    }

    const progress = sceneProgress(sceneByName.hero, scroll);
    const leaving = clamp(progress * 1.5);
    heroCopy.style.transform = `translate3d(0, ${-leaving * 90}px, ${-leaving * 260}px) rotateX(${leaving * 34}deg)`;
    heroCopy.style.opacity = 1 - clamp((progress - 0.12) / 0.5);
    heroCopy.style.visibility = progress > 0.7 ? 'hidden' : '';
    heroFoot.style.opacity = 1 - clamp(progress * 4);

    if (heroFrame && frameBox) {
        const opening = smooth(clamp(progress * 1.15));
        const cover = Math.max(viewportWidth / frameBox.width, viewportHeight / frameBox.height);
        const x = (viewportWidth / 2 - frameBox.x) * opening;
        const y = (viewportHeight / 2 - frameBox.y) * opening;
        heroFrame.style.transform = `translate3d(${x}px, ${y}px, 0) rotateY(${mix(-16, 0, opening)}deg) rotateX(${mix(5, 0, opening)}deg) scale(${mix(1, cover, opening)})`;
    }

    if (heroSlot) {
        const box = heroSlot.offsetLeft + heroSlot.offsetWidth / 2;
        const travel = smooth(progress);
        heroSlot.style.transform = `translate3d(${(viewportWidth / 2 - box) * travel}px, 0, 0) scale(${1 + travel * 0.32})`;
    }
}

function renderStatement(scroll) {
    if (!words.length) {
        return;
    }

    const start = sceneByName.about.top - viewportHeight * 0.45;
    const progress = clamp((scroll - start) / (viewportHeight * 0.6));
    words.forEach((word, index) => word.style.setProperty('--lit', clamp(progress * (words.length + 2) - index)));
}

function renderDeck(scroll) {
    if (!deckOffsets.length) {
        return;
    }

    const progress = sceneProgress(sceneByName.services, scroll);
    const last = deckOffsets.length - 1;
    deckOffsets.forEach((offset, index) => {
        const open = smooth(clamp((progress - 0.06 - (last - index) * 0.07) / 0.52));
        const folded = 1 - open;
        const arc = Math.sin(open * Math.PI);
        deckCards[index].style.zIndex = String(last - index + 1);
        deckCards[index].style.transform = `translate3d(${offset.x * folded}px, ${offset.y * folded + index * 10 * folded}px, ${arc * 130 - index * 40 * folded}px) rotateX(${folded * 24}deg) rotateY(${arc * -38}deg) rotateZ(${folded * (index * 6 - 7)}deg)`;
    });
}

function renderGallery(scroll) {
    if (!cardCenters.length) {
        return;
    }

    const shift = sceneProgress(sceneByName.projects, scroll) * galleryTravel;
    gallery.style.transform = `translate3d(${-shift}px, 0, 0)`;
    galleryCards.forEach((card, index) => {
        const distance = clamp((cardCenters[index] - shift - viewportWidth / 2) / viewportWidth, -1.2, 1.2);
        card.style.transform = `translate3d(0, 0, ${-Math.abs(distance) * 190}px) rotateY(${distance * -42}deg)`;
    });
}

function renderContact(scroll) {
    const entered = easeOut(clamp((scroll + viewportHeight - sceneByName.contact.top) / viewportHeight));
    contactGround.style.transform = `scaleX(${mix(0.8, 1, entered)})`;
}

function renderGround(scroll) {
    const middle = scroll + viewportHeight * 0.5;
    let color = scenes[0].ground;
    scenes.slice(1).forEach((scene) => {
        color = mixColor(color, scene.ground, smooth(clamp((middle - scene.top) / (viewportHeight * 0.5) + 0.5)));
    });
    document.body.style.backgroundColor = `rgb(${color.map(Math.round).join(' ')})`;
}

function renderObject(scroll, time) {
    if (!siteObject || !slots.length) {
        return;
    }

    let index = 0;
    let amount = 0;

    for (let next = 1; next < slots.length; next += 1) {
        const leave = slots[next - 1].scene.top + slots[next - 1].scene.height - viewportHeight;
        const arrive = Math.max(slots[next].scene.top, leave + 1);

        if (scroll > leave) {
            index = next - 1;
            amount = clamp((scroll - leave) / (arrive - leave));
        }
    }

    const from = slots[index];
    const to = slots[Math.min(index + 1, slots.length - 1)];
    const morph = smooth(amount);
    const [a, b] = [from.element.getBoundingClientRect(), to.element.getBoundingClientRect()];
    siteObject.draw({
        from: from.shape,
        to: to.shape,
        morph,
        x: mix(a.left + a.width / 2, b.left + b.width / 2, morph),
        y: mix(a.top + a.height / 2, b.top + b.height / 2, morph),
        size: mix(a.width, b.width, morph),
        tint: mixColor(from.tint, to.tint, morph),
        spin: time * 0.00016 + scroll * 0.0016,
        leanX: lean.y * 0.16,
        leanY: lean.x * -0.16,
    });
}

function renderDock() {
    const middle = window.scrollY + viewportHeight * 0.5;
    const atEnd = window.scrollY + viewportHeight >= root.scrollHeight - 2;
    const index = atEnd ? scenes.length - 1 : Math.max(scenes.findLastIndex((scene) => middle >= scene.top), 0);
    const start = index === 0 ? 0 : scenes[index].top - viewportHeight * 0.5;
    const end = index === scenes.length - 1 ? root.scrollHeight - viewportHeight : scenes[index + 1].top - viewportHeight * 0.5;
    dockLinks[index].style.setProperty('--fill', clamp((window.scrollY - start) / Math.max(end - start, 1)).toFixed(4));

    if (index !== activeIndex) {
        dockLinks.forEach((link, position) => {
            if (position === index) {
                link.setAttribute('aria-current', 'true');
            } else {
                link.removeAttribute('aria-current');
                link.style.setProperty('--fill', position < index ? 1 : 0);
            }
        });
        activeIndex = index;
    }
}

/** Perangkat lambat mendapat resolusi objek yang lebih rendah supaya scroll tetap mulus. */
function adaptQuality(elapsed) {
    slowFrames = elapsed > 26 && elapsed < 120 ? slowFrames + 1 : Math.max(slowFrames - 0.5, 0);

    if (slowFrames > 24) {
        slowFrames = 0;
        siteObject?.reduceQuality();
    }
}

function render(time) {
    const elapsed = time - lastFrame;
    const steps = Math.min(elapsed, 200) / 16.7;
    lastFrame = time;
    adaptQuality(elapsed);
    const target = window.scrollY;
    const settled = Math.abs(target - scrollPosition) < 0.3;
    scrollPosition = settled ? target : mix(scrollPosition, target, 1 - 0.84 ** steps);
    lean.x = mix(lean.x, pointer.x, 1 - 0.94 ** steps);
    lean.y = mix(lean.y, pointer.y, 1 - 0.94 ** steps);
    renderHero(scrollPosition);
    renderStatement(scrollPosition);
    renderDeck(scrollPosition);
    renderGallery(scrollPosition);
    renderContact(scrollPosition);
    renderGround(scrollPosition);
    renderObject(scrollPosition, time);
    window.requestAnimationFrame(render);
}

let glide = 0;

function scrollToScene(scene, animated = false) {
    window.cancelAnimationFrame(glide);
    const from = window.scrollY;
    const distance = settledScroll(scene) - from;

    if (!animated) {
        window.scrollTo({ top: from + distance, behavior: 'instant' });

        return;
    }

    const duration = clamp(Math.abs(distance) * 0.45, 700, 1800);
    const startedAt = performance.now();
    const advance = (time) => {
        const progress = clamp((time - startedAt) / duration);
        window.scrollTo({ top: from + distance * smooth(progress), behavior: 'instant' });

        if (progress < 1) {
            glide = window.requestAnimationFrame(advance);
        }
    };
    glide = window.requestAnimationFrame(advance);
}

['wheel', 'touchstart', 'keydown'].forEach((type) => {
    window.addEventListener(type, () => window.cancelAnimationFrame(glide), { passive: true });
});

document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href^="#"]');
    const scene = link && scenes.find(({ element }) => `#${element.id}` === link.getAttribute('href'));

    if (!scene || event.ctrlKey || event.metaKey || event.shiftKey) {
        return;
    }

    event.preventDefault();
    window.history.pushState(null, '', link.getAttribute('href'));
    scene.element.tabIndex = -1;
    scene.element.style.outline = 'none';
    scene.element.focus({ preventScroll: true });
    scrollToScene(scene, motion);
});

// Kartu galeri yang mendapat fokus keyboard dibawa ke tengah layar.
gallery?.addEventListener('focusin', (event) => {
    const index = galleryCards.findIndex((card) => card.contains(event.target));

    if (index >= 0 && galleryTravel > 0) {
        const shift = clamp(cardCenters[index] - viewportWidth / 2, 0, galleryTravel);
        window.scrollTo({ top: sceneByName.projects.top + shift, behavior: 'instant' });
    }
});

window.addEventListener('scroll', renderDock, { passive: true });

let resizeTimer;
window.addEventListener('resize', () => {
    // Bilah alamat ponsel mengubah tinggi sedikit saat scroll; abaikan agar tata letak tidak melompat.
    if (root.clientWidth === viewportWidth && Math.abs(window.innerHeight - viewportHeight) < 130) {
        return;
    }

    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(refresh, 120);
});
reducedMotion.addEventListener('change', () => window.location.reload());

function refresh() {
    measure();
    renderDock();

    if (!motion) {
        renderObject(0, 0);
    }
}

function openLinkedScene() {
    const scene = scenes.find(({ element }) => `#${element.id}` === window.location.hash);
    const feedback = document.querySelector('.contact-form .alert, .contact-form .field-error');

    if (feedback) {
        feedback.scrollIntoView({ block: 'center', behavior: 'instant' });
    } else if (scene) {
        scrollToScene(scene);
    }
}

/** Ukur ulang saat font dan gambar siap, lalu kembali ke tujuan tautan selama pengunjung belum menggulir sendiri. */
let visitorScrolled = false;
['wheel', 'touchmove', 'keydown', 'pointerdown'].forEach((type) => {
    window.addEventListener(type, () => {
        visitorScrolled = true;
    }, { once: true, passive: true });
});

function settle() {
    refresh();

    if (!visitorScrolled) {
        openLinkedScene();
    }
}

settle();
scrollPosition = window.scrollY;
document.fonts?.ready.then(settle);
window.addEventListener('load', () => window.requestAnimationFrame(settle), { once: true });

if (motion) {
    window.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'mouse') {
            pointer = { x: (event.clientX / viewportWidth) * 2 - 1, y: (event.clientY / viewportHeight) * 2 - 1 };
        }
    }, { passive: true });
    window.requestAnimationFrame(render);
}
