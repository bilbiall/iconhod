import Swiper from 'swiper';
import { A11y, Autoplay, Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';

export function init() {
    document.querySelectorAll('[data-swiper="testimonials"]').forEach((el) => {
        new Swiper(el, {
            modules: [A11y, Autoplay, Navigation, Pagination],
            loop: el.querySelectorAll('.swiper-slide').length > 1,
            speed: 900,
            spaceBetween: 40,
            autoplay: { delay: 7000, disableOnInteraction: true, pauseOnMouseEnter: true },
            navigation: { prevEl: el.querySelector('.swiper-prev'), nextEl: el.querySelector('.swiper-next') },
            pagination: { el: el.querySelector('.swiper-pagination'), type: 'fraction' },
            a11y: { enabled: true },
        });
    });
}
