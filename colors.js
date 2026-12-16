(() => {
  const nav = document.querySelector('.category-nav');
  const browse = document.querySelector('.browse');
  const panel = document.getElementById('category-panel');
  const letters = nav.querySelectorAll('.letter');
  const groups = panel.querySelectorAll('.category-group');
  const mobile = matchMedia('(max-width: 980px)');
  let lastTrigger = browse;

  function showCategories(open, letter = '') {
    nav.classList.toggle('is-open', open);
    browse.setAttribute('aria-expanded', String(open));
    panel.hidden = !open;
    letters.forEach(button => {
      button.setAttribute('aria-expanded', String(open && button.dataset.letter === letter));
    });
    groups.forEach(group => {
      group.hidden = Boolean(letter && group.dataset.letter !== letter);
    });
    if (open) {
      panel.scrollTop = 0;
      nav.scrollTop = 0;
    }
  }

  browse.addEventListener('click', () => {
    lastTrigger = browse;
    showCategories(panel.hidden);
  });
  letters.forEach(button => {
    button.addEventListener('click', () => {
      const selected = button.getAttribute('aria-expanded') === 'true';
      lastTrigger = button;
      showCategories(!selected || mobile.matches, selected ? '' : button.dataset.letter);
    });
  });
  document.addEventListener('click', event => {
    if (!panel.hidden && !nav.contains(event.target) && !browse.contains(event.target)) showCategories(false);
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !panel.hidden) {
      showCategories(false);
      (mobile.matches ? browse : lastTrigger).focus();
    }
  });
  mobile.addEventListener('change', () => showCategories(false));

  const intro = document.getElementById('collection-info');
  if (intro) {
    const toggle = document.querySelector('.read-more');
    const narrow = matchMedia('(max-width: 760px)');
    const syncIntro = () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      intro.classList.toggle('compact', narrow.matches && !expanded);
      toggle.hidden = !narrow.matches || (!expanded && intro.scrollHeight <= intro.clientHeight + 1);
      toggle.textContent = expanded ? 'Show less' : 'Read more';
    };
    toggle.addEventListener('click', () => {
      toggle.setAttribute('aria-expanded', String(toggle.getAttribute('aria-expanded') !== 'true'));
      syncIntro();
    });
    syncIntro();
    new ResizeObserver(syncIntro).observe(intro);
  }

  const sheet = document.querySelector('.sheet');
  if (sheet) {
    const viewer = document.querySelector('.viewer');
    const page = sheet.querySelector('.page');
    sheet.addEventListener('click', async () => {
      if (document.fullscreenEnabled && page.requestFullscreen) {
        try {
          await page.requestFullscreen();
          return;
        } catch { /* Use the dialog where fullscreen is restricted. */ }
      }
      if (!viewer.querySelector('img')) viewer.append(page.cloneNode());
      viewer.showModal();
    });
    viewer.addEventListener('click', () => viewer.close());
    document.querySelector('.print').addEventListener('click', () => window.print());
  }

  const install = document.querySelector('.install');
  let prompt;
  window.addEventListener('beforeinstallprompt', event => {
    event.preventDefault();
    prompt = event;
    install.hidden = false;
  });
  install.addEventListener('click', async () => {
    if (!prompt) return;
    const event = prompt;
    prompt = null;
    install.hidden = true;
    await event.prompt();
  });
  window.addEventListener('appinstalled', () => {
    prompt = null;
    install.hidden = true;
  });
})();
