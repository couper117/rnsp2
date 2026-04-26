/* ================================================================
   RNSP — Rwanda National Sports Platform
   main.js  —  Light/Dark Toggle + All UI Logic
   ================================================================ */

'use strict';

/* ── 1. THEME (Light / Dark) ──────────────────────────────────── */
const ThemeManager = {
  KEY: 'rnsp-theme',

  init() {
    const saved   = localStorage.getItem(this.KEY);
    const prefers = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme   = saved || (prefers ? 'dark' : 'light');
    this.apply(theme);
    this.renderBtn();
    document.getElementById('themeBtn')?.addEventListener('click', () => this.toggle());
  },

  apply(theme) {
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem(this.KEY, theme);
    this.renderBtn();
  },

  toggle() {
    const isDark = document.documentElement.classList.contains('dark');
    this.apply(isDark ? 'light' : 'dark');
  },

  renderBtn() {
    const btn  = document.getElementById('themeBtn');
    const dark = document.documentElement.classList.contains('dark');
    if (btn) btn.title = dark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
    if (btn) btn.innerHTML = dark ? '☀️' : '🌙';
  }
};

/* ── 2. PRELOADER ─────────────────────────────────────────────── */
window.addEventListener('load', () => {
  const pre = document.getElementById('preloader');
  if (pre) setTimeout(() => pre.classList.add('done'), 350);
});

/* ── 3. STICKY HEADER ─────────────────────────────────────────── */
const hdr = document.getElementById('header');
if (hdr) {
  const onScroll = () => hdr.classList.toggle('scrolled', window.scrollY > 40);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* ── 4. MOBILE NAV ────────────────────────────────────────────── */
const mobBtn  = document.getElementById('mob-btn');
const navMenu = document.getElementById('nav-menu');
if (mobBtn && navMenu) {
  mobBtn.addEventListener('click', () => {
    const open = navMenu.classList.toggle('open');
    mobBtn.classList.toggle('open', open);
    mobBtn.setAttribute('aria-expanded', String(open));
  });
  // Close on link click
  navMenu.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      navMenu.classList.remove('open');
      mobBtn.classList.remove('open');
    });
  });
  // Close on outside click
  document.addEventListener('click', e => {
    if (!mobBtn.contains(e.target) && !navMenu.contains(e.target)) {
      navMenu.classList.remove('open');
      mobBtn.classList.remove('open');
    }
  });
}

/* ── 5. ACTIVE NAV LINK ───────────────────────────────────────── */
(function () {
  const path = location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('#nav-menu a').forEach(a => {
    const href = (a.getAttribute('href') || '').split('/').pop().split('?')[0];
    if (href === path || (path === '' && href === 'index.php')) {
      a.classList.add('active');
    }
  });
})();

/* ── 6. SCROLL REVEAL ─────────────────────────────────────────── */
const revEls = document.querySelectorAll('.reveal');
if (revEls.length && 'IntersectionObserver' in window) {
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -20px 0px' });
  revEls.forEach(el => io.observe(el));
}

/* ── 7. COUNT-UP ANIMATION ────────────────────────────────────── */
function animateCount(el) {
  const target = parseInt(el.dataset.target || el.textContent, 10);
  if (isNaN(target)) return;
  const dur  = 1600;
  const step = 16;
  const inc  = target / (dur / step);
  let cur    = 0;
  const timer = setInterval(() => {
    cur += inc;
    if (cur >= target) { cur = target; clearInterval(timer); }
    el.textContent = Math.floor(cur).toLocaleString();
  }, step);
}
const countEls = document.querySelectorAll('.count-up');
if (countEls.length && 'IntersectionObserver' in window) {
  const cio = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { animateCount(e.target); cio.unobserve(e.target); }
    });
  }, { threshold: 0.3 });
  countEls.forEach(el => cio.observe(el));
}

/* ── 8. TABS ──────────────────────────────────────────────────── */
document.querySelectorAll('.tab-nav').forEach(nav => {
  const btns   = nav.querySelectorAll('.tab-btn');
  const target = nav.dataset.target;
  const panes  = target
    ? document.querySelectorAll(target + ' .tab-pane')
    : nav.nextElementSibling?.querySelectorAll('.tab-pane');

  btns.forEach((btn, i) => {
    btn.addEventListener('click', () => {
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      if (panes) {
        panes.forEach(p => p.classList.remove('active'));
        if (panes[i]) panes[i].classList.add('active');
      }
    });
  });
  // Activate first tab
  if (btns[0]) btns[0].click();
});

/* ── 9. FILTER BUTTONS ────────────────────────────────────────── */
document.querySelectorAll('.filter-bar').forEach(bar => {
  bar.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      bar.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const items  = document.querySelectorAll(btn.dataset.target || '');
      const filter = btn.dataset.filter || 'all';
      items.forEach(item => {
        const show = filter === 'all' || item.dataset.cat === filter || item.dataset.sport === filter;
        item.style.display = show ? '' : 'none';
      });
    });
  });
});

/* ── 10. FAQ ACCORDION ────────────────────────────────────────── */
document.querySelectorAll('.faq-item').forEach(item => {
  const q = item.querySelector('.faq-question');
  const a = item.querySelector('.faq-answer');
  if (!q || !a) return;
  q.addEventListener('click', () => {
    const isOpen = item.classList.contains('open');
    document.querySelectorAll('.faq-item.open').forEach(o => {
      o.classList.remove('open');
      const ans = o.querySelector('.faq-answer');
      if (ans) ans.style.maxHeight = '0';
    });
    if (!isOpen) {
      item.classList.add('open');
      a.style.maxHeight = a.scrollHeight + 'px';
    } else {
      a.style.maxHeight = '0';
    }
  });
  a.style.maxHeight = '0';
  a.style.overflow = 'hidden';
  a.style.transition = 'max-height .3s ease';
});

/* ── 11. CONFIRM DIALOGS ──────────────────────────────────────── */
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm || 'Are you sure?')) {
      e.preventDefault();
      e.stopPropagation();
    }
  });
});

/* ── 12. AUTO-DISMISS ALERTS ──────────────────────────────────── */
document.querySelectorAll('.alert[data-auto-dismiss]').forEach(el => {
  const delay = parseInt(el.dataset.autoDismiss || '4000', 10);
  setTimeout(() => {
    el.style.transition = 'opacity .5s, margin .5s, padding .5s, max-height .5s';
    el.style.opacity    = '0';
    el.style.maxHeight  = '0';
    el.style.padding    = '0';
    el.style.margin     = '0';
    setTimeout(() => el.remove(), 500);
  }, delay);
});

/* ── 13. LIVE SCORE POLLING ───────────────────────────────────── */
(function () {
  const liveEls = document.querySelectorAll('[data-live-id]');
  if (!liveEls.length) return;

  async function poll() {
    for (const el of liveEls) {
      const fid = el.dataset.liveId;
      try {
        const res  = await fetch(`/rnsp2/api/live.php?fid=${fid}&t=${Date.now()}`);
        if (!res.ok) continue;
        const data = await res.json();
        const scoreEl  = el.querySelector('[data-live-score]');
        const minEl    = el.querySelector('[data-live-minute]');
        const eventsEl = el.querySelector('[data-live-events]');
        if (scoreEl && data.home_score !== undefined) {
          scoreEl.textContent = data.home_score + ' – ' + data.away_score;
        }
        if (minEl && data.minute !== undefined) {
          minEl.textContent = data.minute + "'";
        }
      } catch (_) { /* silently fail */ }
    }
  }

  poll();
  setInterval(poll, 15000);
})();

/* ── 14. VIDEO STREAM TOGGLE ──────────────────────────────────── */
const watchBtn  = document.getElementById('watchStreamBtn');
const streamBox = document.getElementById('streamContainer');
if (watchBtn && streamBox) {
  watchBtn.addEventListener('click', () => {
    const showing = streamBox.style.display !== 'none';
    streamBox.style.display = showing ? 'none' : 'block';
    watchBtn.textContent    = showing ? '▶ Watch Live' : '✕ Close Stream';
  });
}

/* ── 15. TABLE SEARCH ─────────────────────────────────────────── */
document.querySelectorAll('[data-search-table]').forEach(input => {
  const tableId = input.dataset.searchTable;
  const table   = document.getElementById(tableId);
  if (!table) return;
  input.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    table.querySelectorAll('tbody tr').forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});

/* ── INIT ─────────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  ThemeManager.init();
});
// Also run immediately if DOM is already loaded
if (document.readyState !== 'loading') {
  ThemeManager.init();
}
