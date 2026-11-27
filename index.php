<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = current_user();
$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Кабинет — Hub by Ramzk</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body>
  <div class="site-frame">
    <header class="topbar">
      <div class="topbar-brand">Hub <span>by Ramzk</span></div>
      <div class="topbar-meta">Player desk · <?= e($user['username']) ?></div>
    </header>

    <main class="cabinet">
      <div class="cabinet-head">
        <div>
          <h1>Слот занят,<br><?= e($user['username']) ?></h1>
          <p>Авторизация в деле. Дальше подключим стримы, тикеты и магазин.</p>
        </div>
        <a class="btn btn-ghost" href="/logout.php">Выйти</a>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type'] === 'success' ? 'success' : 'error') ?>">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <div class="stats">
        <div class="stat">
          <span>Player ID</span>
          <strong>#<?= (int) $user['id'] ?></strong>
        </div>
        <div class="stat">
          <span>Tickets</span>
          <strong><?= (int) $user['tickets'] ?></strong>
        </div>
        <div class="stat">
          <span>Mail</span>
          <strong style="font-size: 1.15rem; word-break: break-all;"><?= e($user['email']) ?></strong>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
