// HAMBURGER MENU
function toggleMenu() {
  const btn      = document.getElementById('hamburgerBtn');
  const menu     = document.getElementById('sideMenu');
  const backdrop = document.getElementById('menuBackdrop');
  btn.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('open');
}

// PAGE TRANSITION
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}