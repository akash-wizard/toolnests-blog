(() => {
  const fillAds = () => {
    document.querySelectorAll('ins.adsbygoogle').forEach((unit) => {
      if (unit.getAttribute('data-adsbygoogle-status')) return;
      try {
        (window.adsbygoogle = window.adsbygoogle || []).push({});
      } catch (error) {
        // Ad blockers can reject the queue; the page should still work.
      }
    });
  };
  if (document.querySelector('ins.adsbygoogle')) {
    if (document.readyState === 'complete') fillAds();
    else window.addEventListener('load', fillAds);
    const hideEmpty = (force) => {
      document.querySelectorAll('.ad-slot').forEach((slot) => {
        const unit = slot.querySelector('ins.adsbygoogle');
        if (!unit) return;
        const status = unit.getAttribute('data-ad-status');
        if (status === 'filled') {
          slot.hidden = false;
          return;
        }
        if (status === 'unfilled') {
          slot.hidden = true;
          return;
        }
        if (force) {
          const iframe = unit.querySelector('iframe');
          if (!iframe || iframe.offsetHeight < 20) {
            slot.hidden = true;
          }
        }
      });
    };
    const observer = new MutationObserver(() => hideEmpty(false));
    document.querySelectorAll('ins.adsbygoogle').forEach((unit) => {
      observer.observe(unit, { attributes: true, attributeFilter: ['data-ad-status'] });
    });
    window.setTimeout(() => hideEmpty(true), 6000);
  }

  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('#site-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  const progress = document.getElementById('read-progress');
  const article = document.querySelector('.article-body');
  if (progress && article) {
    progress.hidden = false;
    const onScroll = () => {
      const rect = article.getBoundingClientRect();
      const total = article.offsetHeight - window.innerHeight;
      const seen = Math.min(Math.max(-rect.top, 0), Math.max(total, 1));
      progress.style.width = `${(seen / Math.max(total, 1)) * 100}%`;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  document.querySelectorAll('[data-share]').forEach((button) => {
    button.addEventListener('click', async () => {
      const url = button.getAttribute('data-share');
      if (navigator.share) {
        await navigator.share({ url, title: document.title });
        return;
      }
      await navigator.clipboard.writeText(url);
      button.textContent = 'Link copied';
    });
  });

  document.querySelectorAll('[data-bookmark]').forEach((button) => {
    const slug = button.getAttribute('data-bookmark');
    const key = 'toolnests.journal.saved';
    const saved = new Set(JSON.parse(localStorage.getItem(key) || '[]'));
    const paint = () => {
      button.textContent = saved.has(slug) ? 'Saved' : 'Save';
    };
    paint();
    button.addEventListener('click', () => {
      if (saved.has(slug)) saved.delete(slug);
      else saved.add(slug);
      localStorage.setItem(key, JSON.stringify([...saved]));
      paint();
    });
  });
})();
