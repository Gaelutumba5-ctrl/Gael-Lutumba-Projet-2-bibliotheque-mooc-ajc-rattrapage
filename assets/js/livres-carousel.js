document.addEventListener("DOMContentLoaded", function() {

    const carousel = document.querySelector('.carousel');
    const prev = document.querySelector('.prev');
    const next = document.querySelector('.next');

    if (!carousel || !prev || !next) return;

    prev.addEventListener('click', () => {
        carousel.scrollBy({ left: -250, behavior: 'smooth' });
    });

    next.addEventListener('click', () => {
        carousel.scrollBy({ left: 250, behavior: 'smooth' });
    });

    let autoScroll = setInterval(() => {
        if (carousel.scrollLeft >= (carousel.scrollWidth / 2)) {
            carousel.scrollLeft = 0;
        }
        carousel.scrollLeft += 2;
    }, 20);

    function restartAuto() {
        clearInterval(autoScroll);
        setTimeout(() => {
            autoScroll = setInterval(() => {
                if (carousel.scrollLeft >= (carousel.scrollWidth / 2)) {
                    carousel.scrollLeft = 0;
                }
                carousel.scrollLeft += 2;
            }, 20);
        }, 800);
    }

    prev.addEventListener('click', restartAuto);
    next.addEventListener('click', restartAuto);

});