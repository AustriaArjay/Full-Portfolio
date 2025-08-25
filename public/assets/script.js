// Mobile nav toggle
const navToggle = document.getElementById('navToggle');
const siteNav = document.getElementById('siteNav');

if (navToggle && siteNav) {
  navToggle.addEventListener('click', () => {
    const expanded = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!expanded));
    siteNav.classList.toggle('open');
  });
}

// Smooth section reveal
const revealEls = document.querySelectorAll('.reveal1, .reveal2');
const obs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      obs.unobserve(entry.target);
    }
  });
}, { threshold: 0.2 });

revealEls.forEach(el => obs.observe(el));

// Set footer year
const yearEl = document.getElementById('year');
if (yearEl) yearEl.textContent = new Date().getFullYear();

// Gallery Modal functionality
const galleryModal = document.getElementById('galleryModal');
const modalImage = document.querySelector('.modal-image');

if (galleryModal && modalImage) {
  galleryModal.addEventListener('show.bs.modal', function (event) {
    const clickedImage = event.relatedTarget;
    const imageSrc = clickedImage.src;
    modalImage.src = imageSrc;
    modalImage.alt = clickedImage.alt;
  });
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// Add intersection observer for additional reveal animations
const additionalReveals = document.querySelectorAll('.timeline-item, .testimonial-card');
const additionalObs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      additionalObs.unobserve(entry.target);
    }
  });
}, { threshold: 0.2 });

additionalReveals.forEach(el => additionalObs.observe(el));
