// Hamburger menu toggle 
function toggleMenu() {
  const btn      = document.getElementById('hamburgerBtn');
  const menu     = document.getElementById('sideMenu');
  const backdrop = document.getElementById('menuBackdrop');

  btn.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('open');
}

// Bookmark toggle
function toggleBookmark(btn, mediaId) {
  fetch('ajax/bookmark.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'media_id=' + mediaId
  })
  .then(res => res.json())
  .then(data => {
    if(data.status === 'added') {
      btn.classList.add('bookmarked');
      btn.textContent = btn.classList.contains('btn-bookmark') ? '★ Bookmarked' : '★';
    } else {
      btn.classList.remove('bookmarked');
      btn.textContent = btn.classList.contains('btn-bookmark') ? '☆ Bookmark' : '☆';
    }
  });
}

// Page transition 
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}