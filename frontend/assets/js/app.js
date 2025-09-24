// Desplegar submenús
const toggles = document.querySelectorAll('.toggle');

toggles.forEach(toggle => {
  toggle.addEventListener('click', (e) => {
    e.preventDefault();
    const submenu = toggle.nextElementSibling;
    if (!submenu) return;
    submenu.classList.toggle('show');
  });
});

// Menú hamburguesa
const toggleBtn = document.getElementById('menu-toggle');
const menu = document.getElementById('menu-links');

toggleBtn.addEventListener('click', () => {
  menu.classList.toggle('active');
});

document.addEventListener("DOMContentLoaded", function() {
  const stats = document.querySelectorAll('.parte2-stat.fade-in');
  const triggerFade = () => {
    const parte2 = document.getElementById('parte2');
    const rect = parte2.getBoundingClientRect();
    if (rect.top < window.innerHeight && rect.bottom > 0) {
      stats.forEach(stat => stat.style.opacity = 1);
      window.removeEventListener('scroll', triggerFade);
    }
  };
  window.addEventListener('scroll', triggerFade);
  triggerFade();
});
