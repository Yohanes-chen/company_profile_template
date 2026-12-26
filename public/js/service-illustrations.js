import * as hairline from '../vendor/hairline-0.5.1/index.js';

// Layar sentuh tidak punya kursor, jadi di sana ilustrasi memainkan geraknya sendiri.
const play = window.matchMedia('(hover: none)').matches;

document.querySelectorAll('[data-illustration]').forEach((element) => {
    const draw = hairline[element.dataset.illustration];

    if (typeof draw === 'function') {
        draw(element, { play, theme: 'light' });
    }
});
