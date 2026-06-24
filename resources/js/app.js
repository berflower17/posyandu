
import 'bootstrap/dist/css/bootstrap.min.css';
import 'bootstrap/dist/js/bootstrap.bundle.min.js';
import 'swiper/css';

import Alpine from 'alpinejs';
import Swiper from 'swiper';
import { Autoplay } from 'swiper/modules';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const jadwalSwiper = document.querySelector('.jadwalSwiper');

    if (!jadwalSwiper) {
        return;
    }

    new Swiper(jadwalSwiper, {
        modules: [Autoplay],
        loop: true,
        spaceBetween: 24,
        autoplay: {
            delay: 3500,
            disableOnInteraction: false,
        },
        breakpoints: {
            0: {
                slidesPerView: 1,
            },
            768: {
                slidesPerView: 2,
            },
            992: {
                slidesPerView: 3,
            },
        },
    });
});
