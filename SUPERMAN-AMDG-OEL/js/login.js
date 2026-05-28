// Toggle password visibility
function togglePassword() {
  const input  = document.getElementById('password');
  const icon   = document.getElementById('pw-icon');

  if (input.type === 'password') {
    input.type = 'text';
    icon.textContent = '🙈';
  } else {
    input.type = 'password';
    icon.textContent = '👁';
  }
}

// Page transition on links
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}

// Fade in on load 
window.addEventListener('load', () => {
  document.body.style.opacity = '0';
  setTimeout(() => {
    document.body.style.transition = 'opacity 0.6s ease';
    document.body.style.opacity = '1';
  }, 50);
});