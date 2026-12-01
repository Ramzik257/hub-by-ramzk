<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_guest();

$errors = [];
$old = ['login' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $old['login'] = $login;

    if ($login === '' || $password === '') {
        $errors[] = 'Введите логин и пароль';
    } else {
        $stmt = db()->prepare(
            'SELECT id, username, password_hash FROM users WHERE username = ? OR email = ? LIMIT 1'
        );
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $errors[] = 'Неверный логин или пароль';
        } else {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['username'] = $user['username'];

            flash('success', 'С возвращением, ' . $user['username'] . '!');
            header('Location: /index.php');
            exit;
        }
    }
}

$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Вход — Hub by Ramzik</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/auth.css">
  <?php require __DIR__ . '/includes/theme-boot.php'; ?>
</head>
<body>
  <main class="auth-page">
    <section class="auth-stage">
      <div class="stage-top">
        <div class="stage-kicker"><i></i> Online · Dota desk</div>

        <div class="brand-hero">
          <p class="eyebrow">Киберспортивный хаб</p>
          <h1>Hub <span>by Ramzik</span></h1>
          <p>Стримы, тикеты, ладер и прогнозы на пики — всё в одном месте для тех, кто смотрит мету, а не только хайлайты.</p>
        </div>
      </div>

      <?php require __DIR__ . '/includes/auth-stage-art.php'; ?>

      <div class="stage-bottom">
        <div class="ticker" aria-hidden="true">
          <div class="ticker-track">
            <span><b>Team Spirit</b> vs Falcons · <span class="live">LIVE</span></span>
            <span>MMR board refresh · 12:40</span>
            <span>Pick stage · mid <b>Storm</b></span>
            <span class="win">+48 tickets</span> за стрим Puppey
            <span><b>BetBoom</b> leads 1:0</span>
            <span><b>Team Spirit</b> vs Falcons · <span class="live">LIVE</span></span>
            <span>MMR board refresh · 12:40</span>
            <span>Pick stage · mid <b>Storm</b></span>
            <span class="win">+48 tickets</span> за стрим Puppey
            <span><b>BetBoom</b> leads 1:0</span>
          </div>
        </div>

        <div class="stage-meta">
          <article>
            <span>Сезон</span>
            <strong>TI path</strong>
          </article>
          <article>
            <span>Режим</span>
            <strong>Watch & earn</strong>
          </article>
          <article>
            <span>Рынки</span>
            <strong>Picks / Maps</strong>
          </article>
        </div>
      </div>
    </section>

    <section class="auth-panel">
      <div class="panel-head">
        <div class="code">Access // 02</div>
        <h2>Вход</h2>
        <p>Ник или почта — и ты снова в матчдее.</p>
      </div>

      <?php $themeSwitchClass = 'theme-switch theme-switch--auth'; require __DIR__ . '/includes/theme-switch.php'; ?>

      <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type'] === 'success' ? 'success' : 'error') ?>">
          <?= e($flash['message']) ?>
        </div>
      <?php endif; ?>

      <?php if ($errors): ?>
        <div class="alert alert-error">
          <?php foreach ($errors as $error): ?>
            <div><?= e($error) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="post" action="/login.php" data-auth-form novalidate>
        <div class="form-group">
          <label for="login">Ник или email</label>
          <input id="login" name="login" type="text" placeholder="puppey"
                 value="<?= e($old['login']) ?>" required autocomplete="username">
          <div class="field-error"></div>
        </div>

        <div class="form-group">
          <label for="password">Пароль</label>
          <input id="password" name="password" type="password" placeholder="••••••••"
                 required autocomplete="current-password">
          <div class="field-error"></div>
        </div>

        <button class="btn" type="submit">Войти в хаб</button>
      </form>

      <div class="auth-footer">
        Ещё без аккаунта? <a href="/register.php">Создать профиль</a>
      </div>
    </section>
  </main>

  <script src="/assets/js/theme.js"></script>
  <script src="/assets/js/auth.js"></script>
</body>
</html>
