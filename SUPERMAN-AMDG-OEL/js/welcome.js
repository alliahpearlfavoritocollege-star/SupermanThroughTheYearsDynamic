const heroBg       = document.querySelector('.hero-bg');
const loginCard    = document.querySelector('.login-card');
const scrollHint   = document.querySelector('.scroll-hint');
const hero         = document.getElementById('hero');
const loginSection = document.getElementById('login-section');

let ticking = false;

function updateEffects() {
  const scrollY = window.scrollY;
  const heroH   = hero.offsetHeight;

  // Blur starts at 25% scroll, fully blurred by 85% of hero height
  const start    = heroH * 0.25;
  const end      = heroH * 0.85;
  const raw      = (scrollY - start) / (end - start);
  const progress = Math.min(Math.max(raw, 0), 1);

  // Smooth ease in & out cubic
  const eased    = progress < 0.5
    ? 4 * progress * progress * progress
    : 1 - Math.pow(-2 * progress + 2, 3) / 2;

  const blurPx     = eased * 16;
  const brightness = 1 - eased * 0.45;
  const scale      = 1 + eased * 0.05;

  heroBg.style.filter    = `blur(${blurPx.toFixed(2)}px) brightness(${brightness.toFixed(3)})`;
  heroBg.style.transform = `scale(${scale.toFixed(4)})`;

  // Hide scroll hint once user starts scrolling
  if (scrollY > 60) {
    scrollHint.style.opacity = '0';
    scrollHint.style.pointerEvents = 'none';
    scrollHint.style.visibility = 'hidden';
  } else {
    scrollHint.style.opacity = '1';
    scrollHint.style.pointerEvents = 'auto';
    scrollHint.style.visibility = 'visible';
  }

  // Reveal login card
  const loginTop = loginSection.getBoundingClientRect().top;
  if (loginTop < window.innerHeight * 0.75) {
    loginCard.classList.add('visible');
  }

  ticking = false;
}

window.addEventListener('scroll', () => {
  if (!ticking) {
    requestAnimationFrame(updateEffects);
    ticking = true;
  }
}, { passive: true });

// Click scroll hint to scroll down
if (scrollHint) {
  scrollHint.addEventListener('click', () => {
    loginSection.scrollIntoView({ behavior: 'smooth' });
  });
}

// Page transition
function goTo(url) {
  const overlay = document.getElementById('overlay');
  overlay.classList.add('active');
  setTimeout(() => { window.location.href = url; }, 650);
}