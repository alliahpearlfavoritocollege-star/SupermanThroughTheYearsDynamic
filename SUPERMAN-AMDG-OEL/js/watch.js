// HAMBURGER MENU
function toggleMenu() {
  const btn      = document.getElementById('hamburgerBtn');
  const menu     = document.getElementById('sideMenu');
  const backdrop = document.getElementById('menuBackdrop');
  btn.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('open');
}

// VIDEO MODAL
function openModal(videoId, title, meta) {
  if(!videoId) return;

  const modal   = document.getElementById('videoModal');
  const iframe  = document.getElementById('modalIframe');
  const mTitle  = document.getElementById('modalTitle');
  const mMeta   = document.getElementById('modalMeta');

  iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
  mTitle.textContent = title;
  mMeta.textContent  = meta;
  modal.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  const modal  = document.getElementById('videoModal');
  const iframe = document.getElementById('modalIframe');
  iframe.src   = ''; // Stop video
  modal.classList.remove('open');
  document.body.style.overflow = '';
}

// Close modal on Escape key
document.addEventListener('keydown', (e) => {
  if(e.key === 'Escape') closeModal();
});

// BOOKMARK TOGGLE
function toggleVideoBookmark(btn, mediaId) {
  fetch('ajax/bookmark.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'media_id=' + mediaId
  })
  .then(res => res.json())
  .then(data => {
    if(data.status === 'added') {
      btn.classList.add('bookmarked');
      btn.textContent = '★';
    } else {
      btn.classList.remove('bookmarked');
      btn.textContent = '☆';
    }
  });
}

// PAGE TRANSITION
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}