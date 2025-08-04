document.addEventListener("DOMContentLoaded", () => {
    const btnPrev = document.querySelector(".btn-prev-crsl");
    const btnNext = document.querySelector(".btn-next-crsl");
    const carousel = document.querySelector(".carousel-crsl");
    const carouselWrapper = document.querySelector(".carousel-wrapper-crsl");
    let currentIndex = 0;

    function updateCarousel() {
        const cards = document.querySelectorAll(".card-crsl");
        const cardWidth = cards[0].offsetWidth;
        const carouselWidth = carouselWrapper.offsetWidth;
        const maxShiftIndex = cards.length - Math.floor(carouselWidth / cardWidth);

        currentIndex = Math.min(currentIndex, maxShiftIndex); // Pastikan tidak melebihi jumlah maksimum shift
        const shift = currentIndex * -(cardWidth);
        carousel.style.transform = `translateX(${shift}px)`;

        // Nonaktifkan tombol jika sudah di ujung
        btnPrev.style.visibility = currentIndex > 0 ? "visible" : "hidden";
        btnNext.style.visibility = currentIndex < maxShiftIndex ? "visible" : "hidden";
    }

    btnPrev.addEventListener('click', function() {
        if (currentIndex > 0) {
            currentIndex--;
            updateCarousel();
        }
    });

    btnNext.addEventListener('click', function() {
        const cards = document.querySelectorAll(".card-crsl");
        const carouselWidth = carouselWrapper.offsetWidth;
        const cardWidth = cards[0].offsetWidth;
        const maxShiftIndex = cards.length - Math.floor(carouselWidth / cardWidth);

        if (currentIndex < maxShiftIndex) {
            currentIndex++;
            updateCarousel();
        }
    });

    updateCarousel(); // Untuk inisialisasi
    window.addEventListener('resize', updateCarousel); // Update carousel saat ukuran window berubah
});
