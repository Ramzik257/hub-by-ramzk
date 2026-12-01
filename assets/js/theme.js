(() => {
  const THEMES = ['signal', 'arc', 'ember'];
  const STORAGE_KEY = 'hub-theme';

  function normalizeTheme(theme) {
    if (theme === 'void') return 'arc';
    if (theme === 'day') return 'ember';
    return THEMES.includes(theme) ? theme : 'signal';
  }

  function currentTheme() {
    const fromDom = document.documentElement.getAttribute('data-theme');
    if (THEMES.includes(fromDom)) return fromDom;
    try {
      return normalizeTheme(localStorage.getItem(STORAGE_KEY));
    } catch (error) {
      return 'signal';
    }
  }

  function applyTheme(theme) {
    const next = normalizeTheme(theme);
    document.documentElement.setAttribute('data-theme', next);
    try {
      localStorage.setItem(STORAGE_KEY, next);
    } catch (error) {
      // ignore
    }
    syncButtons(next);
  }

  function syncButtons(theme) {
    document.querySelectorAll('[data-theme-set]').forEach((btn) => {
      const active = btn.getAttribute('data-theme-set') === theme;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    applyTheme(currentTheme());

    document.querySelectorAll('[data-theme-set]').forEach((btn) => {
      btn.addEventListener('click', () => {
        applyTheme(btn.getAttribute('data-theme-set'));
      });
    });
  });
})();
