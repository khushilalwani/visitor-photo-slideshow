(() => {
    const slides = Array.from(document.querySelectorAll('.slide'));
    if (slides.length < 2) return;
    let current = 0;
    const duration = Number(document.querySelector('.slideshow')?.dataset.duration || 5);
    window.setInterval(() => {
        slides[current].classList.remove('active');
        current = (current + 1) % slides.length;
        slides[current].classList.add('active');
    }, Math.max(2, duration) * 1000);
})();
