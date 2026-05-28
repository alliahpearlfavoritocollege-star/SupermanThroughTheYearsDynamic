function toggleMenu() {
  const btn      = document.getElementById('hamburgerBtn');
  const menu     = document.getElementById('sideMenu');
  const backdrop = document.getElementById('menuBackdrop');
  btn.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('open');
}

function togglePassword(fieldId, iconId) {
  const input = document.getElementById(fieldId);
  const icon  = document.getElementById(iconId);
  if(input.type === 'password') {
    input.type = 'text';
    icon.textContent = '🙈';
  } else {
    input.type = 'password';
    icon.textContent = '👁';
  }
}

// Live password match check
const newPw      = document.getElementById('new_password');
const confirmPw  = document.getElementById('confirm_password');

if(newPw && confirmPw) {
  confirmPw.addEventListener('input', () => {
    if(confirmPw.value === '') return;
    confirmPw.style.borderColor = newPw.value !== confirmPw.value ? '#8B0000' : '#2d7a22';
  });
}

// PROFILE PICTURE PREVIEW
function previewImage(input) {
  const preview     = document.getElementById('previewImg');
  const placeholder = document.getElementById('uploadPlaceholder');

  if(input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = function(e) {
      preview.src = e.target.result;
      preview.style.display = 'block';
      if(placeholder) placeholder.style.display = 'none';
    }
    reader.readAsDataURL(input.files[0]);
  }
}