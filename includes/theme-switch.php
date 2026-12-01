<?php
$themeSwitchClass = $themeSwitchClass ?? 'theme-switch';
?>
<div class="<?= e($themeSwitchClass) ?>" role="group" aria-label="Тема оформления">
  <button type="button" class="theme-btn" data-theme-set="signal" title="Красная" aria-label="Красная тема">R</button>
  <button type="button" class="theme-btn" data-theme-set="arc" title="Холодная" aria-label="Холодная тема">A</button>
  <button type="button" class="theme-btn" data-theme-set="ember" title="Медная" aria-label="Медная тема">E</button>
</div>
