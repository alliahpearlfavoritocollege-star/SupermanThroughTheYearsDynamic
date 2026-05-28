// Toggle password visibility 
function togglePassword(fieldId, iconId) {
  const input = document.getElementById(fieldId);
  const icon  = document.getElementById(iconId);

  if (input.type === 'password') {
    input.type = 'text';
    icon.textContent = '🙈';
  } else {
    input.type = 'password';
    icon.textContent = '👁';
  }
}

// Live password match check
const password        = document.getElementById('password');
const confirmPassword = document.getElementById('confirm_password');
const submitBtn       = document.querySelector('.btn-submit');

function checkPasswordMatch() {
  if (confirmPassword.value === '') return;

  if (password.value !== confirmPassword.value) {
    confirmPassword.style.borderColor = '#8B0000';
  } else {
    confirmPassword.style.borderColor = '#2d7a22';
  }
}

if (password && confirmPassword) {
  confirmPassword.addEventListener('input', checkPasswordMatch);
  password.addEventListener('input', checkPasswordMatch);
}

// Page transition
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}