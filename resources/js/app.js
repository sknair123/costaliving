import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();
const reveal = new IntersectionObserver(entries => entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); reveal.unobserve(entry.target); } }), { threshold: .12 });
document.querySelectorAll('[data-reveal]').forEach(node => reveal.observe(node));
