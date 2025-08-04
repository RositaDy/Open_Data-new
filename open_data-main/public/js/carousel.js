document.addEventListener('DOMContentLoaded', function() {
    const cardsContainer = document.querySelector('.cards');
    const cards = document.querySelectorAll('.card');
    const nextButton = document.querySelector('.next');
    const prevButton = document.querySelector('.prev');

    let currentIndex = 0;

    function updateView() {
        const offset = currentIndex * -100 / cards.length;
        cardsContainer.style.transform = `translateX(${offset}%)`;
    }

    nextButton.addEventListener('click', function() {
        currentIndex = (currentIndex + 1) % cards.length;
        updateView();
    });

    prevButton.addEventListener('click', function() {
        currentIndex = (currentIndex - 1 + cards.length) % cards.length;
        updateView();
    });
});
