// HAMBURGER MENU
function toggleMenu() {
  const btn      = document.getElementById('hamburgerBtn');
  const menu     = document.getElementById('sideMenu');
  const backdrop = document.getElementById('menuBackdrop');

  btn.classList.toggle('open');
  menu.classList.toggle('open');
  backdrop.classList.toggle('open');
}

// SLIDER
let currentSlide = 0;
const track = document.getElementById('sliderTrack');
const dots   = document.querySelectorAll('.dot');
let autoSlideTimer;

function updateSlider() {
  if (!track) return;
  track.style.transform = `translateX(-${currentSlide * 100}%)`;
  dots.forEach((dot, i) => {
    dot.classList.toggle('active', i === currentSlide);
  });
}

function nextSlide() {
  const total = dots.length;
  currentSlide = (currentSlide + 1) % total;
  updateSlider();
  resetAutoSlide();
}

function prevSlide() {
  const total = dots.length;
  currentSlide = (currentSlide - 1 + total) % total;
  updateSlider();
  resetAutoSlide();
}

function goToSlide(index) {
  currentSlide = index;
  updateSlider();
  resetAutoSlide();
}

function resetAutoSlide() {
  clearInterval(autoSlideTimer);
  autoSlideTimer = setInterval(nextSlide, 5000);
}

// Auto slide every 3 seconds
autoSlideTimer = setInterval(nextSlide, 3000);

// BOOKMARK TOGGLE
function toggleMemoBookmark(btn, memoId) {
  fetch('ajax/memo_bookmark.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'memo_id=' + memoId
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


// MEMORABILIA MODAL
function openModal(title, description, imageUrl) {
  const overlay   = document.getElementById('memoModalOverlay');
  const imgWrap   = document.getElementById('memoModalImg');
  const titleEl   = document.getElementById('memoModalTitle');
  const descEl    = document.getElementById('memoModalDesc');

  titleEl.textContent = title;
  descEl.textContent  = description;

  if(imageUrl) {
    imgWrap.innerHTML = '<img src="' + imageUrl + '" alt="' + title + '">';
  } else {
    imgWrap.innerHTML = '<div class="memo-modal-img-placeholder">S</div>';
  }

  overlay.classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  const overlay = document.getElementById('memoModalOverlay');
  overlay.classList.remove('open');
  document.body.style.overflow = '';
}

// Close on ESC key
document.addEventListener('keydown', function(e) {
  if(e.key === 'Escape') closeModal();
});