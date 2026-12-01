document.addEventListener('DOMContentLoaded', () => {
  initSoonToasts();
  initLiveRailHint();
});

function initSoonToasts() {
  const toast = document.querySelector('[data-home-toast]');
  if (!toast) return;

  let hideTimer = 0;

  document.querySelectorAll('[data-soon-toast]').forEach((el) => {
    el.addEventListener('click', (event) => {
      const message = el.getAttribute('data-soon-toast');
      if (!message) return;

      if (el.tagName === 'A' || el.tagName === 'BUTTON') {
        event.preventDefault();
      }

      toast.textContent = message;
      toast.hidden = false;
      requestAnimationFrame(() => toast.classList.add('is-visible'));

      window.clearTimeout(hideTimer);
      hideTimer = window.setTimeout(() => {
        toast.classList.remove('is-visible');
        hideTimer = window.setTimeout(() => {
          toast.hidden = true;
        }, 220);
      }, 2200);
    });
  });
}

function initLiveRailHint() {
  const tiles = document.querySelectorAll('.live-tile');
  tiles.forEach((tile, index) => {
    tile.style.animationDelay = `${index * 70}ms`;
    tile.classList.add('is-enter');
  });
}
