/**
 * Style Trends Studio – Main JavaScript
 * Clean, production-ready frontend logic
 */

'use strict';

/* ── Preloader ─────────────────────────────────────────────── */
window.addEventListener('load', () => {
  const pre = document.getElementById('preloader');
  if (!pre) return;
  setTimeout(() => {
    pre.style.opacity = '0';
    pre.style.transition = 'opacity .6s ease';
    setTimeout(() => pre.remove(), 650);
  }, 900);
});

/* ── Navbar scroll behaviour ───────────────────────────────── */
const navbar = document.getElementById('navbar');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });
}

/* ── Mobile nav toggle ─────────────────────────────────────── */
const navToggle = document.getElementById('navToggle');
const navLinks  = document.getElementById('navLinks');
if (navToggle && navLinks) {
  navToggle.addEventListener('click', () => {
    const open = navLinks.classList.toggle('open');
    const [s0, s1, s2] = navToggle.querySelectorAll('span');
    if (open) {
      s0.style.transform = 'rotate(45deg) translate(5px,5px)';
      s1.style.opacity   = '0';
      s2.style.transform = 'rotate(-45deg) translate(5px,-5px)';
    } else {
      s0.style.transform = s2.style.transform = '';
      s1.style.opacity = '';
    }
  });
  navLinks.querySelectorAll('a').forEach(a =>
    a.addEventListener('click', () => {
      navLinks.classList.remove('open');
      [navToggle.querySelectorAll('span')].flat().forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
    })
  );
}

/* ── Active nav link on scroll ─────────────────────────────── */
const sections = [...document.querySelectorAll('section[id]')];
if (sections.length) {
  window.addEventListener('scroll', () => {
    const scrollY = window.scrollY + 120;
    let current = sections[0].id;
    sections.forEach(s => { if (scrollY >= s.offsetTop) current = s.id; });
    document.querySelectorAll('.nav-links a').forEach(a => {
      a.classList.toggle('active',
        a.getAttribute('href') === `#${current}` ||
        a.getAttribute('href') === `${current}.php`
      );
    });
  }, { passive: true });
}

/* ── Service tabs ───────────────────────────────────────────── */
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.service-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(btn.dataset.tab)?.classList.add('active');
  });
});

/* ── Payment option selector ────────────────────────────────── */
document.querySelectorAll('.pay-opt').forEach(opt => {
  opt.addEventListener('click', () => {
    document.querySelectorAll('.pay-opt').forEach(o => o.classList.remove('selected'));
    opt.classList.add('selected');
    const radio = opt.querySelector('input[type="radio"]');
    if (radio) radio.checked = true;
  });
});

/* ── Star rating picker ─────────────────────────────────────── */
let currentRating = 5;
const stars = [...document.querySelectorAll('.star-picker i')];
if (stars.length) {
  const paintStars = n => stars.forEach((s, i) => s.classList.toggle('active', i < n));
  paintStars(5);
  stars.forEach((star, i) => {
    star.addEventListener('mouseover', () => paintStars(i + 1));
    star.addEventListener('mouseout',  () => paintStars(currentRating));
    star.addEventListener('click', () => {
      currentRating = i + 1;
      paintStars(currentRating);
      const inp = document.getElementById('ratingValue');
      if (inp) inp.value = currentRating;
    });
  });
}

/* ── Toast notifications ────────────────────────────────────── */
function showToast(msg, type = 'success') {
  let container = document.getElementById('toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  const icons = { success:'fa-check-circle', error:'fa-times-circle', info:'fa-info-circle' };
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<i class="fas ${icons[type]||icons.info}"></i><span>${msg}</span>`;
  container.appendChild(toast);
  setTimeout(() => { toast.style.opacity='0'; setTimeout(()=>toast.remove(),400); }, 3500);
}

/* ── Modal helpers ──────────────────────────────────────────── */
function openModal(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
  const m = document.getElementById(id);
  if (m) { m.classList.remove('open'); document.body.style.overflow = ''; }
}
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', e => {
    if (e.target === overlay) { overlay.classList.remove('open'); document.body.style.overflow = ''; }
  });
});
document.querySelectorAll('.modal-close').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.closest('.modal-overlay')?.classList.remove('open');
    document.body.style.overflow = '';
  });
});

/* ── Date picker: prevent past dates ────────────────────────── */
const dateInput = document.getElementById('booking_date');
if (dateInput) {
  dateInput.min = new Date().toISOString().split('T')[0];
  dateInput.addEventListener('change', () => loadTimeSlots(dateInput.value));
}

/* ── Load time slots via AJAX ───────────────────────────────── */
function loadTimeSlots(date) {
  const wrap      = document.getElementById('slots-container');
  const slotInput = document.getElementById('time_slot');
  if (!wrap || !date) return;

  wrap.innerHTML = '<p style="color:var(--text-muted);font-size:.82rem;padding:12px 0;"><i class="fas fa-circle-notch fa-spin" style="margin-right:8px;color:var(--gold);"></i>Loading available slots…</p>';

  fetch(`api/slots.php?date=${encodeURIComponent(date)}`)
    .then(r => { if (!r.ok) throw new Error('Network error'); return r.json(); })
    .then(slots => {
      if (!slots.length) {
        wrap.innerHTML = '<p style="color:var(--text-muted);font-size:.82rem;padding:10px 0;">No slots available for this date.</p>';
        return;
      }

      const grid = document.createElement('div');
      grid.className = 'slots-grid';

      slots.forEach(slot => {
        const btn = document.createElement('button');
        btn.type      = 'button';
        btn.className = 'slot-btn' + (slot.booked ? ' booked' : '');
        btn.textContent = slot.time;
        btn.disabled  = slot.booked;
        btn.title     = slot.booked ? 'Already booked' : 'Click to select';
        if (!slot.booked) {
          btn.addEventListener('click', () => {
            grid.querySelectorAll('.slot-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            if (slotInput) slotInput.value = slot.time;
          });
        }
        grid.appendChild(btn);
      });

      const legend = document.createElement('div');
      legend.className = 'slot-legend';
      legend.innerHTML = `
        <span class="leg"><span class="dot dot-avail"></span>Available</span>
        <span class="leg"><span class="dot dot-booked"></span>Booked</span>
        <span class="leg"><span class="dot dot-selected"></span>Selected</span>`;

      wrap.innerHTML = '';
      wrap.appendChild(grid);
      wrap.appendChild(legend);
    })
    .catch(() => {
      wrap.innerHTML = '<p style="color:var(--red);font-size:.82rem;padding:10px 0;"><i class="fas fa-exclamation-triangle"></i> Failed to load slots. Please try again.</p>';
    });
}

/* ── Booking form submission ────────────────────────────────── */
const bookingForm = document.getElementById('bookingForm');
if (bookingForm) {
  bookingForm.addEventListener('submit', async e => {
    e.preventDefault();

    const slot    = document.getElementById('time_slot')?.value;
    const payOpt  = bookingForm.querySelector('.pay-opt.selected input');

    if (!slot) { showToast('Please select a time slot.', 'error'); return; }
    if (!payOpt) { showToast('Please select a payment option.', 'error'); return; }

    const btn = bookingForm.querySelector('[type="submit"]');
    const origHtml = btn.innerHTML;
    btn.disabled   = true;
    btn.innerHTML  = '<i class="fas fa-circle-notch fa-spin"></i> Booking…';

    try {
      const res  = await fetch('api/book.php', { method:'POST', body: new FormData(bookingForm) });
      const data = await res.json();

      if (data.success) {
        fillConfirmModal(data);
        openModal('confirmModal');
        bookingForm.reset();
        document.getElementById('slots-container').innerHTML =
          '<p style="color:var(--text-muted);font-size:.82rem;padding:10px 0;">Select a date to see available slots.</p>';
        document.querySelectorAll('.pay-opt').forEach((o,i) => o.classList.toggle('selected', i===0));
      } else {
        showToast(data.message || 'Booking failed. Please try again.', 'error');
      }
    } catch {
      showToast('Network error. Please check your connection and try again.', 'error');
    } finally {
      btn.disabled  = false;
      btn.innerHTML = origHtml;
    }
  });
}

function fillConfirmModal(data) {
  const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val||'—'; };
  set('conf-ref',     data.booking_ref);
  set('conf-name',    data.name);
  set('conf-date',    data.date);
  set('conf-slot',    data.slot);
  set('conf-service', data.service);
}

/* ── Cancellation form ──────────────────────────────────────── */
const cancelForm = document.getElementById('cancelForm');
if (cancelForm) {
  cancelForm.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = cancelForm.querySelector('[type="submit"]');
    btn.disabled = true;
    try {
      const res  = await fetch('api/cancel.php', { method:'POST', body: new FormData(cancelForm) });
      const data = await res.json();
      showToast(data.message || 'Request processed.', data.success ? 'success' : 'error');
      if (data.success) { closeModal('cancelModal'); cancelForm.reset(); }
    } catch {
      showToast('Network error. Please try again.', 'error');
    } finally {
      btn.disabled = false;
    }
  });
}

/* ── Review form ────────────────────────────────────────────── */
const reviewForm = document.getElementById('reviewForm');
if (reviewForm) {
  reviewForm.addEventListener('submit', async e => {
    e.preventDefault();
    const btn = reviewForm.querySelector('[type="submit"]');
    const orig = btn.innerHTML;
    btn.disabled  = true;
    btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Submitting…';
    try {
      const res  = await fetch('api/review.php', { method:'POST', body: new FormData(reviewForm) });
      const data = await res.json();
      showToast(data.message || 'Submitted.', data.success ? 'success' : 'error');
      if (data.success) { reviewForm.reset(); currentRating = 5; stars.forEach((s,i) => s.classList.toggle('active', i < 5)); }
    } catch {
      showToast('Network error. Please try again.', 'error');
    } finally {
      btn.disabled  = false;
      btn.innerHTML = orig;
    }
  });
}

/* ── Scroll-reveal with IntersectionObserver ────────────────── */
const revealObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity   = '1';
      entry.target.style.transform = 'translateY(0)';
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

document.querySelectorAll('.service-card, .review-card, .stat-card, .about-feature, .gallery-item').forEach(el => {
  el.style.opacity    = '0';
  el.style.transform  = 'translateY(28px)';
  el.style.transition = 'opacity .6s ease, transform .6s ease';
  revealObserver.observe(el);
});

/* ── Counter animation ──────────────────────────────────────── */
const counterObserver = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const el = entry.target;
    const raw = el.textContent.trim();
    const num = parseInt(raw.replace(/[^0-9]/g, ''), 10);
    const suffix = raw.replace(/[0-9]/g, '');
    if (!num) return;
    let cur = 0;
    const step = Math.ceil(num / 60);
    const timer = setInterval(() => {
      cur = Math.min(cur + step, num);
      el.textContent = cur.toLocaleString() + suffix;
      if (cur >= num) clearInterval(timer);
    }, 25);
    counterObserver.unobserve(el);
  });
}, { threshold: 0.6 });

document.querySelectorAll('.hero-stat .num').forEach(el => counterObserver.observe(el));

/* ── Gallery lightbox ───────────────────────────────────────── */
document.querySelectorAll('.gallery-item').forEach(item => {
  item.addEventListener('click', () => {
    const src = item.querySelector('img')?.src;
    if (!src) return;
    const overlay = Object.assign(document.createElement('div'), {
      style: 'position:fixed;inset:0;background:rgba(0,0,0,.95);z-index:9999;display:flex;align-items:center;justify-content:center;cursor:zoom-out;padding:20px;'
    });
    const img = Object.assign(document.createElement('img'), {
      src,
      style: 'max-width:90vw;max-height:90vh;object-fit:contain;border:2px solid #C9A84C;border-radius:4px;box-shadow:0 0 60px rgba(201,168,76,.3);'
    });
    const close = Object.assign(document.createElement('button'), {
      innerHTML: '&times;',
      style: 'position:absolute;top:20px;right:24px;background:none;border:none;color:#C9A84C;font-size:2.5rem;cursor:pointer;line-height:1;'
    });
    overlay.appendChild(img);
    overlay.appendChild(close);
    overlay.addEventListener('click', e => { if (e.target===overlay||e.target===close) overlay.remove(); });
    document.addEventListener('keydown', e => { if (e.key==='Escape') overlay.remove(); }, { once:true });
    document.body.appendChild(overlay);
  });
});
