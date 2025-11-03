// assets/js/animations.js

document.addEventListener('DOMContentLoaded', () => {
  // Animated Stats Counter
  const statNumbers = document.querySelectorAll('.stat-number');
  const speed = 200; // The lower the number, the faster the count

  const animateCounter = (counter) => {
    const target = +counter.getAttribute('data-count');
    const count = +counter.innerText.replace('+', '');

    const increment = target / speed;

    if (count < target) {
      counter.innerText = Math.ceil(count + increment) + '+';
      setTimeout(() => animateCounter(counter), 1);
    } else {
      counter.innerText = target + '+';
    }
  };

  statNumbers.forEach(animateCounter);

  // Preloader
  const preloader = document.createElement('div');
  preloader.className = 'loading';
  preloader.innerHTML = `
    <svg width="64px" height="48px">
      <polyline points="0.157 23.954, 14 23.954, 21.843 48, 43 0, 50 24, 64 24" id="back"></polyline>
      <polyline points="0.157 23.954, 14 23.954, 21.843 48, 43 0, 50 24, 64 24" id="front"></polyline>
    </svg>
  `;
  document.body.prepend(preloader);

  window.addEventListener('load', () => {
    preloader.style.display = 'none';
  });
});
