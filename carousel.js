const carousel = document.querySelector('.my-carousel');
const prevBtn = document.querySelector('.my-carousel-btn.prev');
const nextBtn = document.querySelector('.my-carousel-btn.next');
const scrollAmount = 900; // на сколько скроллим

prevBtn.addEventListener('click', () => {
    carousel.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
});

nextBtn.addEventListener('click', () => {
    carousel.scrollBy({ left: scrollAmount, behavior: 'smooth' });
});