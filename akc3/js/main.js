/**
 * js/main.js — Amashuri Kagame Cup — Public Site JavaScript
 * ────────────────────────────────────────────────────────────
 * All public-facing JavaScript in one file.
 * No jQuery or external libraries required — pure vanilla JS.
 *
 * Features:
 *   1. Preloader — fade out after page load
 *   2. Sticky Header — hides ticker, compacts on scroll
 *   3. Mobile Navigation — hamburger menu open/close
 *   4. Active Nav Link — highlights current page link
 *   5. Scroll Reveal — animate elements as they enter viewport
 *   6. Count-Up Animation — numbers count from 0 in hero section
 *   7. Filter Buttons — filter fixtures/schools/announcements by category
 *   8. Confirm Dialogs — [data-confirm] on delete links
 *   9. Auto-Dismiss Alerts — success/error messages disappear after 5s
 * ────────────────────────────────────────────────────────────
 */
document.addEventListener('DOMContentLoaded', () => {

  /* ── 1. PRELOADER ──────────────────────────────────────────────
     Shows a branded loading screen that fades out once the
     browser has finished loading all resources (images, fonts, etc.)
  ─────────────────────────────────────────────────────────────── */
  const pre = document.getElementById('preloader');
  if (pre) {
    // Wait for full page load (not just DOM), then fade out after 350ms
    window.addEventListener('load', () =>
      setTimeout(() => pre.classList.add('done'), 350)
    );
  }

  /* ── 2. STICKY HEADER ──────────────────────────────────────────
     The header starts below the news ticker (top: 32px).
     When the user scrolls past the ticker height, the header
     snaps to top (top: 0) via the .scrolled class.
  ─────────────────────────────────────────────────────────────── */
  const hdr    = document.getElementById('hdr');
  const ticker = document.querySelector('.ticker-bar');
  if (hdr) {
    const onScroll = () => {
      const tickerH = ticker ? ticker.offsetHeight : 32;
      hdr.classList.toggle('scrolled', window.scrollY > tickerH);
    };
    // passive: true improves scroll performance on mobile
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll(); // run once on page load to set initial state
  }

  /* ── 3. MOBILE NAVIGATION ──────────────────────────────────────
     Hamburger button toggles nav visibility on screens ≤768px.
     Clicking any nav link closes the menu automatically.
  ─────────────────────────────────────────────────────────────── */
  const menuBtn = document.getElementById('menuBtn');
  const navList = document.getElementById('navList');
  if (menuBtn && navList) {
    menuBtn.addEventListener('click', () => {
      // Toggle open class on both button (animates to X) and nav list
      menuBtn.classList.toggle('open');
      navList.classList.toggle('open');
    });
    // Close nav when any link is tapped (navigating away or same-page)
    navList.querySelectorAll('a').forEach(a =>
      a.addEventListener('click', () => {
        menuBtn.classList.remove('open');
        navList.classList.remove('open');
      })
    );
  }

  /* ── 4. ACTIVE NAV LINK ────────────────────────────────────────
     Adds .cur class to the nav link that matches the current page URL.
     This gives the user visual feedback of which section they're in.
  ─────────────────────────────────────────────────────────────── */
  const currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('#navList a').forEach(a => {
    const href = (a.getAttribute('href') || '').split('/').pop();
    if (href && href !== '#' && href === currentPage) {
      a.classList.add('cur');
    }
  });

  /* ── 5. SCROLL REVEAL ANIMATION ────────────────────────────────
     Elements with class .rv start invisible (opacity:0, translateY).
     IntersectionObserver watches for them entering the viewport,
     then adds .show which triggers the CSS transition.
  ─────────────────────────────────────────────────────────────── */
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
        revealObserver.unobserve(entry.target); // only animate once
      }
    });
  }, {
    threshold: 0.1,          // trigger when 10% of element is visible
    rootMargin: '0px 0px -30px 0px' // slight offset from bottom
  });
  document.querySelectorAll('.rv').forEach(el => revealObserver.observe(el));

  /* ── 6. COUNT-UP ANIMATION ─────────────────────────────────────
     Elements with class .count-up and data-n="NUMBER" will animate
     the number from 0 to the target value using an easeOutCubic curve.
     Only fires when the element scrolls into view.
  ─────────────────────────────────────────────────────────────── */
  const countObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el     = entry.target;
      const target = parseInt(el.dataset.n, 10);
      if (isNaN(target)) return;

      const duration = 1600; // ms for full count animation
      const startTime = performance.now();

      const tick = (now) => {
        const progress = Math.min((now - startTime) / duration, 1);
        // easeOutCubic — fast at start, slows near end
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.round(eased * target).toLocaleString();
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
      countObserver.unobserve(el);
    });
  }, { threshold: 0.5 }); // trigger when element is 50% visible
  document.querySelectorAll('.count-up').forEach(el => countObserver.observe(el));

  /* ── 7. FILTER BUTTONS ─────────────────────────────────────────
     Filter buttons have [data-filter="category"] attribute.
     Clicking one:
       a) removes .on from all buttons in the same bar
       b) adds .on to the clicked button
       c) shows/hides elements with matching [data-cat] attribute
     Example usage: filter fixtures by sport, schools by province.
  ─────────────────────────────────────────────────────────────── */
  document.querySelectorAll('.f-btn[data-filter]').forEach(btn => {
    btn.addEventListener('click', function () {
      // Deactivate all sibling filter buttons
      const bar = this.closest('.filter-bar');
      bar.querySelectorAll('.f-btn').forEach(b => b.classList.remove('on'));
      this.classList.add('on');

      const filter    = this.dataset.filter;
      // target selector can be overridden via data-target attribute
      const targetSel = this.dataset.target || '.filterable';

      document.querySelectorAll(targetSel).forEach(el => {
        const match = filter === 'all' || (el.dataset.cat || '') === filter;
        // Use display:none to hide non-matching items
        el.style.display = match ? '' : 'none';
      });
    });
  });

  /* ── 8. CONFIRM DIALOGS ────────────────────────────────────────
     Any element with [data-confirm="message"] will show a browser
     confirm dialog before the action (e.g. delete) proceeds.
     If the user clicks Cancel, the event is prevented.
  ─────────────────────────────────────────────────────────────── */
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', e => {
      if (!confirm(el.dataset.confirm || 'Are you sure?')) {
        e.preventDefault(); // stop the link/form from proceeding
      }
    });
  });

  /* ── 9. AUTO-DISMISS ALERTS ────────────────────────────────────
     Alert boxes with class .auto-dismiss will fade out after 5 seconds.
     This gives users time to read success/error messages without
     requiring them to manually close the notification.
  ─────────────────────────────────────────────────────────────── */
  document.querySelectorAll('.auto-dismiss').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity .4s ease';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 420);
    }, 5000);
  });

}); // end DOMContentLoaded
