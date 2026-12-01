<script>
(() => {
  try {
    let theme = localStorage.getItem('hub-theme') || 'signal';
    if (theme === 'void') theme = 'arc';
    if (theme === 'day') theme = 'ember';
    if (!['signal', 'arc', 'ember'].includes(theme)) theme = 'signal';
    document.documentElement.setAttribute('data-theme', theme);
  } catch (error) {
    document.documentElement.setAttribute('data-theme', 'signal');
  }
})();
</script>
