/* ==========================================================
   Je cuisine comme maman — menu mobile (collapse)
   ========================================================== */

document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.getElementById('menuToggle');
  var menu = document.getElementById('navMenu');

  if (!toggle || !menu) return;

  function closeMenu() {
    menu.classList.remove('is-open');
    toggle.classList.remove('is-active');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Ouvrir le menu');
  }

  function openMenu() {
    menu.classList.add('is-open');
    toggle.classList.add('is-active');
    toggle.setAttribute('aria-expanded', 'true');
    toggle.setAttribute('aria-label', 'Fermer le menu');
  }

  function toggleMenu() {
    var isOpen = menu.classList.contains('is-open');
    if (isOpen) {
      closeMenu();
    } else {
      openMenu();
    }
  }

  toggle.addEventListener('click', toggleMenu);

  // Ferme le menu quand on clique un lien (utile en navigation mono-page)
  menu.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeMenu);
  });

  // Ferme le menu automatiquement si on repasse en affichage bureau
  window.addEventListener('resize', function () {
    if (window.innerWidth > 700) {
      closeMenu();
    }
  });

  // Ferme le menu si on clique en dehors
  document.addEventListener('click', function (event) {
    var isClickInside = menu.contains(event.target) || toggle.contains(event.target);
    if (!isClickInside) {
      closeMenu();
    }
  });
});
