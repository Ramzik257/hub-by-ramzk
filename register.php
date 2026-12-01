<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_guest();

$errors = [];
$old = [
    'username' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

    $old['username'] = $username;
    $old['email'] = $email;

    if ($username === '' || !preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Ник: 3–50 символов, только латиница, цифры и _';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный email';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не короче 6 символов';
    }

    if ($password !== $passwordConfirm) {
        $errors[] = 'Пароли не совпадают';
    }

    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $check->execute([$username, $email]);

        if ($check->fetch()) {
            $errors[] = 'Такой ник или email уже занят';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = db()->prepare(
                'INSERT INTO users (username, email, password_hash, tickets) VALUES (?, ?, ?, 0)'
            );
            $insert->execute([$username, $email, $hash]);

            $_SESSION['user_id'] = (int) db()->lastInsertId();
            $_SESSION['username'] = $username;

            flash('success', 'Добро пожаловать в Hub by Ramzk!');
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
  <title>Регистрация — Hub by Ramzk</title>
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
        <div class="stage-kicker"><i></i> Draft your nick</div>

        <div class="brand-hero">
          <p class="eyebrow">Новый слот в лобби</p>
          <h1>Hub <span>by Ramzik</span></h1>
          <p>Заведи профиль один раз — дальше тикеты за стримы, магазин и прогнозы на героев на миникарте.</p>
        </div>
      </div>

      <?php require __DIR__ . '/includes/auth-stage-art.php'; ?>

      <div class="stage-bottom">
        <div class="ticker" aria-hidden="true">
          <div class="ticker-track">
            <span>Старт сезона тикетов</span>
            <span><b>Shop</b> · скины профиля</span>
            <span class="live">LIVE</span> стримы про
            <span>Прогнозы · TB / TM / maps</span>
            <span>Старт сезона тикетов</span>
            <span><b>Shop</b> · скины профиля</span>
            <span class="live">LIVE</span> стримы про
            <span>Прогнозы · TB / TM / maps</span>
          </div>
        </div>

        <div class="stage-meta">
          <article>
            <span>Шаг</span>
            <strong>01 / Sign</strong>
          </article>
          <article>
            <span>Награда</span>
            <strong>0 tickets</strong>
          </article>
          <article>
            <span>Доступ</span>
            <strong>Full hub</strong>
          </article>
        </div>
      </div>
    </section>

    <section class="auth-panel">
      <div class="panel-head">
        <div class="code">Create // 01</div>
        <h2>Регистрация</h2>
        <p>Короткий ник, почта, пароль — и слот твой.</p>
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

      <form method="post" action="/register.php" data-auth-form novalidate>
        <div class="form-group">
          <label for="username">Ник в хабе</label>
          <input id="username" name="username" type="text" maxlength="50" placeholder="yatoro"
                 value="<?= e($old['username']) ?>" required autocomplete="username">
          <div class="field-error"></div>
        </div>

        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@mail.com"
                 value="<?= e($old['email']) ?>" required autocomplete="email">
          <div class="field-error"></div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" placeholder="мин. 6"
                   required autocomplete="new-password">
            <div class="field-error"></div>
          </div>

          <div class="form-group">
            <label for="password_confirm">Ещё раз</label>
            <input id="password_confirm" name="password_confirm" type="password" placeholder="повтор"
                   required autocomplete="new-password">
            <div class="field-error"></div>
          </div>
        </div>

        <button class="btn" type="submit">Занять слот</button>
      </form>

      <div class="auth-footer">
        Уже в составе? <a href="/login.php">Войти</a>
      </div>
    </section>
  </main>

  <script src="/assets/js/theme.js"></script>
  <script src="/assets/js/auth.js"></script>
</body>
</html>
