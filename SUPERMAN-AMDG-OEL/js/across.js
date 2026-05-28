// HAMBURGER MENU
function toggleMenu() {
  const btn      = document.getElementById('hamburgerBtn');
  const menu     = document.getElementById('sideMenu');
  const backdrop = document.getElementById('menuBackdrop');
  btn.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('open');
}

// TOGGLE ADD INSIGHT FORM
function toggleForm() {
  const form = document.getElementById('addInsightForm');
  const btn  = document.getElementById('toggleFormBtn');
  form.classList.toggle('open');
  btn.textContent = form.classList.contains('open') ? '✕ Close' : '＋ Share Your Insight';
}

// BOOKMARK TOGGLE
function toggleInsightBookmark(btn, insightId) {
  fetch('ajax/insight_bookmark.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'insight_id=' + insightId
  })
  .then(res => res.json())
  .then(data => {
    if(data.status === 'added') {
      btn.classList.add('bookmarked');
      btn.textContent = '★ Bookmarked';
    } else {
      btn.classList.remove('bookmarked');
      btn.textContent = '☆ Bookmark';
    }
  });
}

// PAGE TRANSITION
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}