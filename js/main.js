// ===== NAVBAR SCROLL =====
const navbar = document.querySelector('.navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
  });
}

// ===== MOBILE NAV TOGGLE =====
const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');
if (navToggle) {
  navToggle.addEventListener('click', () => {
    navLinks.classList.toggle('open');
  });
}

// ===== TYPING EFFECT =====
function typeEffect(el, texts, speed = 80, pause = 2000) {
  if (!el) return;
  let textIdx = 0, charIdx = 0, deleting = false;
  
  function tick() {
    const current = texts[textIdx];
    if (deleting) {
      el.textContent = current.substring(0, charIdx--);
      if (charIdx < 0) { deleting = false; textIdx = (textIdx + 1) % texts.length; setTimeout(tick, 400); return; }
    } else {
      el.textContent = current.substring(0, charIdx++);
      if (charIdx > current.length) { deleting = true; setTimeout(tick, pause); return; }
    }
    setTimeout(tick, deleting ? speed / 2 : speed);
  }
  tick();
}

const typingEl = document.getElementById('typing-text');
if (typingEl) {
  typeEffect(typingEl, [
    'Business Consultant',
    'Full Stack Web Developer',
    'Incoming Deloitte USI Analyst',
    'Operations & Supply Chain Head',
    'ML & AI Enthusiast',
    'B.Tech CSE Graduate · 2026'
  ]);
}

// ===== SCROLL REVEAL =====
const revealEls = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); }
  });
}, { threshold: 0.12 });

revealEls.forEach(el => observer.observe(el));

// ===== ACTIVE NAV LINK =====
const sections = document.querySelectorAll('section[id]');
const navAnchors = document.querySelectorAll('.nav-links a');

window.addEventListener('scroll', () => {
  let current = '';
  sections.forEach(s => {
    if (window.scrollY >= s.offsetTop - 200) current = s.id;
  });
  navAnchors.forEach(a => {
    a.classList.toggle('active', a.getAttribute('href').includes(current));
  });
});

// ===== COUNTER ANIMATION =====
function animateCounter(el, target, duration = 1500) {
  const start = performance.now();
  const update = (now) => {
    const pct = Math.min((now - start) / duration, 1);
    el.textContent = Math.floor(pct * target);
    if (pct < 1) requestAnimationFrame(update);
  };
  requestAnimationFrame(update);
}

const counters = document.querySelectorAll('[data-count]');
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      animateCounter(e.target, parseInt(e.target.dataset.count));
      counterObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.5 });
counters.forEach(c => counterObserver.observe(c));

// ===== CURSOR GLOW =====
const glow = document.createElement('div');
glow.id = 'cursor-glow';
glow.style.cssText = `position:fixed;width:300px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(168,85,247,0.07) 0%,transparent 70%);pointer-events:none;z-index:9999;transform:translate(-50%,-50%);transition:opacity 0.3s;`;
document.body.appendChild(glow);

document.addEventListener('mousemove', e => {
  glow.style.left = e.clientX + 'px';
  glow.style.top = e.clientY + 'px';
});

// ===== PARTICLES =====
function createParticles(containerId, count = 20) {
  const container = document.getElementById(containerId);
  if (!container) return;
  for (let i = 0; i < count; i++) {
    const p = document.createElement('div');
    const size = Math.random() * 3 + 1;
    p.style.cssText = `
      position:absolute;
      width:${size}px;height:${size}px;
      border-radius:50%;
      background:rgba(168,85,247,${Math.random() * 0.5 + 0.1});
      left:${Math.random() * 100}%;
      top:${Math.random() * 100}%;
      animation:particleFloat ${Math.random() * 6 + 4}s ease-in-out ${Math.random() * 4}s infinite alternate;
      pointer-events:none;
    `;
    container.appendChild(p);
  }
}

// Add keyframes for particles
const style = document.createElement('style');
style.textContent = `@keyframes particleFloat { 0%{transform:translateY(0) scale(1);opacity:0.3;} 100%{transform:translateY(-40px) scale(1.2);opacity:0.8;} }`;
document.head.appendChild(style);

createParticles('hero-particles', 25);

// ===== PAGE TRANSITION =====
document.querySelectorAll('a[href]').forEach(link => {
  const href = link.getAttribute('href');
  if (href && !href.startsWith('#') && !href.startsWith('http') && !href.startsWith('mailto') && !href.startsWith('tel')) {
    link.addEventListener('click', e => {
      e.preventDefault();
      document.body.style.opacity = '0';
      document.body.style.transition = 'opacity 0.3s ease';
      setTimeout(() => { window.location.href = href; }, 300);
    });
  }
});

document.body.style.opacity = '0';
setTimeout(() => {
  document.body.style.transition = 'opacity 0.4s ease';
  document.body.style.opacity = '1';
}, 50);