<?php

declare(strict_types=1);

/** @var array $user */
/** @var string $activeNav */

$activeNav = $activeNav ?? 'home';
$avatarUrl = user_avatar_url($user);
$initial = mb_strtoupper(mb_substr((string) $user['username'], 0, 1));
$homePrefix = $activeNav === 'home' ? '' : '/index.php';
?>
<header class="topbar site-topbar">
  <a class="topbar-brand" href="/index.php">Hub <span>by Ramzk</span></a>

  <nav class="topbar-nav" aria-label="Разделы хаба">
    <a class="<?= $activeNav === 'home' ? 'is-active' : '' ?>" href="/index.php">Главная</a>
    <a href="<?= e($homePrefix) ?>#live">Стримы</a>
    <a href="<?= e($homePrefix) ?>#routes">Магазин</a>
    <a href="<?= e($homePrefix) ?>#routes">Ладер</a>
    <a href="<?= e($homePrefix) ?>#routes">Прогнозы</a>
    <a class="<?= $activeNav === 'profile' ? 'is-active' : '' ?>" href="/profile.php">Профиль</a>
  </nav>

  <div class="topbar-user">
    <?php require __DIR__ . '/theme-switch.php'; ?>
    <div class="topbar-tickets" title="Тикеты">
      <span>Tickets</span>
      <strong><?= (int) $user['tickets'] ?></strong>
    </div>
    <a class="topbar-chip" href="/profile.php">
      <span class="topbar-chip-avatar" aria-hidden="true">
        <?php if ($avatarUrl !== ''): ?>
          <img src="<?= e($avatarUrl) ?>" alt="">
        <?php else: ?>
          <?= e($initial) ?>
        <?php endif; ?>
      </span>
      <span class="topbar-chip-name"><?= e($user['username']) ?></span>
    </a>
  </div>
</header>
