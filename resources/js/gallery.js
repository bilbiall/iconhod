import PhotoSwipeLightbox from 'photoswipe/lightbox';
import 'photoswipe/style.css';

export function init() {
    document.querySelectorAll('[data-gallery]').forEach((gallery) => {
        const lightbox = new PhotoSwipeLightbox({
            gallery,
            children: 'a[data-pswp-width]',
            pswpModule: () => import('photoswipe'),
            bgOpacity: 0.96,
            showHideAnimationType: 'zoom',
        });
        lightbox.init();
    });
}
