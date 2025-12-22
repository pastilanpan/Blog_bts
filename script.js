// nav bar for mobile phone
const mobileMenu = document.getElementById('mobile-menu');
const navbar     = document.querySelector('.navbar');
mobileMenu.addEventListener('click', () => {
  navbar.classList.toggle('active');
});

// Automatic Slideshow
let myIndex = 0;
carousel();
function carousel() {
  const slides = document.getElementsByClassName('mySlides');
  if (!slides.length) return;      // ——— safeguard

  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = 'none';
  }
  myIndex = (myIndex + 1) % slides.length;
  slides[myIndex].style.display = 'block';
  setTimeout(carousel, 4000);
}

// Back‑to‑Top button
const backToTopBtn = document.getElementById('backToTop');

window.addEventListener('scroll', () => {
  backToTopBtn.style.display =
    (document.documentElement.scrollTop || document.body.scrollTop) > 300
      ? 'block'
      : 'none';
});

backToTopBtn.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});
