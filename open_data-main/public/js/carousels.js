const carousel = document.querySelector('.carousel');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  let counter = 0;
  const cardWidth = document.querySelector('.card').offsetWidth + 20; // menghitung lebar card (termasuk margin)

  nextBtn.addEventListener('click', () => {
    counter++;
    carousel.style.transform = `translateX(-${counter * cardWidth}px)`;
    if (counter === 2) {
      counter = -1;
    }
  });

  prevBtn.addEventListener('click', () => {
    counter--;
    carousel.style.transform = `translateX(-${counter * cardWidth}px)`;
    if (counter === -1) {
      counter = 2;
    }
  });