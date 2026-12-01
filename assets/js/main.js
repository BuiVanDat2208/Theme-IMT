/**
 * REE M&E Exact Homepage Interactions (Vanilla JS, Zero jQuery)
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Header Topbar Collapse (>64px collapse, <=24px restore) + #toTop conic-gradient (--p)
  const header = document.getElementById('site-header');
  const toTop = document.getElementById('toTop');

  const onScroll = () => {
    const y = window.scrollY;
    if (header) {
      if (y > 64) header.classList.add('is-collapsed');
      else if (y <= 24) header.classList.remove('is-collapsed');
    }
    if (toTop) {
      toTop.hidden = y <= 700;
      const docH = document.documentElement.scrollHeight - window.innerHeight;
      const p = docH > 0 ? Math.min(1, y / docH) : 0;
      toTop.style.setProperty('--p', p.toFixed(4));
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  toTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

  // 2. Slide-in Drawer (#site-drawer) with Staggered Links
  const drawer = document.getElementById('site-drawer');
  const backdrop = document.getElementById('drawer-backdrop');
  const menuToggle = document.getElementById('menu-toggle');
  const menuClose = document.getElementById('menu-close');

  drawer?.querySelectorAll('.site-drawer__nav a').forEach((link, idx) => {
    link.style.transitionDelay = `${180 + idx * 55}ms`;
  });

  const setDrawer = (open) => {
    if (!drawer || !backdrop) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', String(!open));
    backdrop.hidden = !open;
    menuToggle?.setAttribute('aria-expanded', String(open));
  };
  menuToggle?.addEventListener('click', () => setDrawer(true));
  menuClose?.addEventListener('click', () => setDrawer(false));
  backdrop?.addEventListener('click', () => setDrawer(false));

  // 3. Deferred Hero Video (600ms after load, respects prefers-reduced-motion & Save-Data)
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const conn = navigator.connection;
  const slowConn = conn && (conn.saveData || ['slow-2g', '2g', '3g'].includes(conn.effectiveType));

  if (!reducedMotion && !slowConn) {
    setTimeout(() => {
      const isDesktop = window.innerWidth >= 768;
      const target = document.querySelector(`[data-hero-video="${isDesktop ? 'desktop' : 'mobile'}"]`);
      if (target && target.dataset.src) {
        target.src = target.dataset.src;
        target.play().catch(() => {});
      }
    }, 600);
  }

  document.querySelector('[data-hero-cue]')?.addEventListener('click', () => {
    document.getElementById('about')?.scrollIntoView({ behavior: 'smooth' });
  });

  // 4. IntersectionObserver (.reveal & 1800ms Count-Up Stats)
  const revealObs = new IntersectionObserver((entries, obs) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      e.target.classList.add('is-visible');
      obs.unobserve(e.target);
    });
  }, { threshold: 0.15 });
  document.querySelectorAll('.reveal').forEach((el) => revealObs.observe(el));

  const countObs = new IntersectionObserver((entries, obs) => {
    entries.forEach((e) => {
      if (!e.isIntersecting) return;
      const el = e.target;
      const target = parseInt(el.dataset.countTo || '0', 10);
      const suffix = el.dataset.suffix || '';
      const start = performance.now();
      const tick = (now) => {
        const p = Math.min(1, (now - start) / 1800);
        const val = Math.floor(target * (1 - Math.pow(1 - p, 3)));
        el.textContent = val.toLocaleString('vi-VN') + suffix;
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
      obs.unobserve(el);
    });
  }, { threshold: 0.3 });
  document.querySelectorAll('[data-count-to]').forEach((el) => countObs.observe(el));

  // 5. Embla Carousels (#cap-track + 01-08 Dot Rail, #pt-track, #awards-track)
  if (typeof EmblaCarousel === 'function') {
    ['#cap-track', '#pt-track', '#awards-track'].forEach((sel) => {
      const root = document.querySelector(sel);
      if (!root) return;
      const api = EmblaCarousel(root, { align: 'start', loop: true, slidesToScroll: 1 });
      document.querySelectorAll(`[data-carousel-prev="${sel}"]`).forEach((b) => b.addEventListener('click', () => api.scrollPrev()));
      document.querySelectorAll(`[data-carousel-next="${sel}"]`).forEach((b) => b.addEventListener('click', () => api.scrollNext()));

      if (sel === '#cap-track') {
        const dots = document.querySelectorAll('[data-timeline-dot]');
        const syncDots = () => {
          const active = api.selectedScrollSnap();
          dots.forEach((d, i) => d.classList.toggle('is-active', i === active));
        };
        api.on('select', syncDots);
        dots.forEach((d) => d.addEventListener('click', () => api.scrollTo(Number(d.dataset.timelineDot))));
      }
    });
  }

  // 6. HVAC Equipment Video Tabs (AHU / Chiller / FCU)
  const hvacBtns = document.querySelectorAll('[data-hvac-tab]');
  const hvacPanels = document.querySelectorAll('[data-hvac-panel]');
  hvacBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.hvacTab;
      hvacBtns.forEach((b) => b.classList.toggle('is-active', b === btn));
      hvacPanels.forEach((p) => p.classList.toggle('is-active', p.dataset.hvacPanel === key));
    });
  });

  // 7. Featured Projects: 9 Hover-Expanding Panels (30ms intent) + #fp-lightbox
  const fpPanels = document.querySelectorAll('.fp-panel');
  let hoverTimer = null;
  fpPanels.forEach((panel) => {
    const activate = () => {
      fpPanels.forEach((p) => p.setAttribute('data-active', 'false'));
      panel.setAttribute('data-active', 'true');
    };
    panel.addEventListener('mouseenter', () => {
      clearTimeout(hoverTimer);
      hoverTimer = setTimeout(activate, 30);
    });
    panel.addEventListener('focus', activate);
  });

  const fpDataEl = document.getElementById('fp-data');
  const fpItems = fpDataEl ? JSON.parse(fpDataEl.textContent || '[]') : [];
  const lightbox = document.getElementById('fp-lightbox');
  const lbContent = document.getElementById('lightbox-content');
  const lbNav = document.getElementById('lightbox-nav');
  let lbIdx = 0;

  const renderLightbox = (idx) => {
    if (!lightbox || !lbContent || !fpItems[idx]) return;
    lbIdx = (idx + fpItems.length) % fpItems.length;
    const item = fpItems[lbIdx];
    lbContent.innerHTML = `
      ${item.img ? `<img src="${item.img}" alt="${item.name}" style="width:100%;max-height:50vh;object-fit:cover;border-radius:10px;margin-bottom:1rem;">` : ''}
      <span class="ruler text-red">${item.scope}</span>
      <h3 class="display text-navy" style="margin:0.4rem 0;font-size:1.5rem;">${item.name}</h3>
      <p class="text-muted" style="margin:0 0 1.25rem;">${item.place}</p>
      <a href="${item.url}" class="btn-red">Xem chi tiết dự án</a>
    `;
    if (lbNav) lbNav.hidden = false;
    lightbox.hidden = false;
  };

  document.querySelectorAll('[data-lightbox-open]').forEach((btn) => {
    btn.addEventListener('click', () => renderLightbox(Number(btn.dataset.lightboxOpen)));
  });
  document.getElementById('lb-prev')?.addEventListener('click', () => renderLightbox(lbIdx - 1));
  document.getElementById('lb-next')?.addEventListener('click', () => renderLightbox(lbIdx + 1));

  document.querySelectorAll('[data-aw-title]').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!lightbox || !lbContent) return;
      if (lbNav) lbNav.hidden = true;
      lbContent.innerHTML = `
        <span class="ruler text-red">GHI NHẬN &amp; CHỨNG NHẬN</span>
        <h3 class="display text-navy" style="margin:0.5rem 0;">${btn.dataset.awTitle}</h3>
        <p class="text-muted">${btn.dataset.awOrg}</p>
      `;
      lightbox.hidden = false;
    });
  });

  document.querySelector('[data-close-lightbox]')?.addEventListener('click', () => {
    if (lightbox) lightbox.hidden = true;
  });
  document.addEventListener('keydown', (e) => {
    if (!lightbox || lightbox.hidden) return;
    if (e.key === 'Escape') lightbox.hidden = true;
    if (e.key === 'ArrowLeft' && !lbNav?.hidden) renderLightbox(lbIdx - 1);
    if (e.key === 'ArrowRight' && !lbNav?.hidden) renderLightbox(lbIdx + 1);
  });

  // 8. Ecosystem 2-Slide Native Scroll-Snap Rail + Dynamic Title Swap
  const ecoRail = document.querySelector('[data-eco-rail]');
  const ecoTitle = document.querySelector('[data-eco-title]');
  const ecoDots = document.querySelectorAll('[data-eco-dot]');
  const ecoTitles = ['Nhóm công ty R.E.E', 'Đơn vị trực thuộc & Thầu phụ chiến lược'];
  let ecoPage = 0;

  const setEcoPage = (page) => {
    if (!ecoRail) return;
    ecoPage = Math.max(0, Math.min(1, page));
    ecoRail.scrollTo({ left: ecoPage * ecoRail.clientWidth, behavior: 'smooth' });
    ecoDots.forEach((d, i) => d.classList.toggle('is-on', i === ecoPage));
    if (ecoTitle) ecoTitle.textContent = ecoTitles[ecoPage];
  };
  document.querySelectorAll('[data-eco-dir]').forEach((b) => {
    b.addEventListener('click', () => setEcoPage(ecoPage + Number(b.dataset.ecoDir)));
  });
  ecoDots.forEach((d) => d.addEventListener('click', () => setEcoPage(Number(d.dataset.ecoDot))));

  // 9. Contact Modal
  const contactModal = document.getElementById('contact-modal');
  document.querySelectorAll('[data-open-contact]').forEach((btn) => {
    btn.addEventListener('click', () => {
      setDrawer(false);
      if (contactModal) contactModal.hidden = false;
    });
  });
  document.querySelector('[data-close-contact]')?.addEventListener('click', () => {
    if (contactModal) contactModal.hidden = true;
  });

  // 10. Archive 3-Dropdown AJAX Filter
  const filterForm = document.getElementById('project-filter-form');
  const resultsGrid = document.getElementById('project-results-grid');
  if (filterForm && resultsGrid && typeof reemeData !== 'undefined') {
    const runFilter = async () => {
      const formData = new FormData(filterForm);
      formData.append('action', 'filter_projects');
      formData.append('nonce', reemeData.nonce);
      resultsGrid.style.opacity = '0.5';
      try {
        const res = await fetch(reemeData.ajaxUrl, { method: 'POST', body: formData });
        const json = await res.json();
        if (json.success) resultsGrid.innerHTML = json.data.html;
      } finally {
        resultsGrid.style.opacity = '1';
      }
    };
    filterForm.querySelectorAll('select').forEach((sel) => sel.addEventListener('change', runFilter));
    document.getElementById('filter-reset')?.addEventListener('click', () => setTimeout(runFilter, 0));
  }
});
