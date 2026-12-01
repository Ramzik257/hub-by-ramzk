<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = current_user();
$errors = [];
$activeTab = 'nick';

function profile_redirect(string $message, string $type = 'success'): void
{
    flash($type, $message);
    header('Location: /profile.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $userId = (int) $user['id'];

    if ($action === 'update_username') {
        $activeTab = 'nick';
        $username = trim((string) ($_POST['username'] ?? ''));

        if ($username === '' || !preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
            $errors[] = 'Ник: 3–50 символов, только латиница, цифры и _';
        } elseif (strcasecmp($username, (string) $user['username']) === 0) {
            $errors[] = 'Это уже твой текущий ник';
        } else {
            $check = db()->prepare('SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
            $check->execute([$username, $userId]);

            if ($check->fetch()) {
                $errors[] = 'Такой ник уже занят';
            } else {
                $update = db()->prepare('UPDATE users SET username = ? WHERE id = ?');
                $update->execute([$username, $userId]);
                $_SESSION['username'] = $username;
                profile_redirect('Ник обновлён');
            }
        }
    }

    if ($action === 'update_password') {
        $activeTab = 'password';
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

        $hashStmt = db()->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
        $hashStmt->execute([$userId]);
        $row = $hashStmt->fetch();

        if (!$row || !password_verify($currentPassword, (string) $row['password_hash'])) {
            $errors[] = 'Текущий пароль неверный';
        } elseif (strlen($password) < 6) {
            $errors[] = 'Новый пароль должен быть не короче 6 символов';
        } elseif ($password !== $passwordConfirm) {
            $errors[] = 'Новые пароли не совпадают';
        } else {
            $update = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $update->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
            profile_redirect('Пароль обновлён');
        }
    }

    if ($action === 'update_avatar') {
        $activeTab = 'avatar';
        $file = $_FILES['avatar'] ?? null;

        if (!is_array($file) || (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Выбери файл аватара';
        } elseif ((int) $file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Не удалось загрузить файл';
        } elseif ((int) $file['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Аватар должен быть не больше 2 МБ';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = (string) $finfo->file((string) $file['tmp_name']);
            $map = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            if (!isset($map[$mime])) {
                $errors[] = 'Допустимы только JPG, PNG или WEBP';
            } else {
                $ext = $map[$mime];
                $relativeDir = 'assets/uploads/avatars';
                $absoluteDir = __DIR__ . '/' . $relativeDir;

                if (!is_dir($absoluteDir) && !mkdir($absoluteDir, 0775, true) && !is_dir($absoluteDir)) {
                    $errors[] = 'Не удалось создать папку для аватаров';
                } else {
                    $relativePath = $relativeDir . '/user-' . $userId . '.' . $ext;
                    $absolutePath = __DIR__ . '/' . $relativePath;

                    if (!move_uploaded_file((string) $file['tmp_name'], $absolutePath)) {
                        $errors[] = 'Не удалось сохранить аватар';
                    } else {
                        $update = db()->prepare('UPDATE users SET avatar = ? WHERE id = ?');
                        $update->execute([$relativePath, $userId]);

                        foreach (glob($absoluteDir . '/user-' . $userId . '.*') ?: [] as $oldFile) {
                            if (is_file($oldFile) && realpath($oldFile) !== realpath($absolutePath)) {
                                @unlink($oldFile);
                            }
                        }

                        profile_redirect('Аватар обновлён');
                    }
                }
            }
        }
    }

    $user = current_user();
}

$flash = take_flash();
$avatarUrl = user_avatar_url($user);
$joined = $user && !empty($user['created_at'])
    ? date('d.m.Y', strtotime((string) $user['created_at']))
    : '—';
$initial = $user ? mb_strtoupper(mb_substr((string) $user['username'], 0, 1)) : '?';
$activeNav = 'profile';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Профиль — Hub by Ramzk</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/auth.css">
  <?php require __DIR__ . '/includes/theme-boot.php'; ?>
</head>
<body>
  <div class="site-frame">
    <?php require __DIR__ . '/includes/site-topbar.php'; ?>

    <main class="cabinet profile-page">
      <section class="profile-hero">
        <div class="profile-identity">
          <div class="avatar-shell" aria-hidden="true">
            <?php if ($avatarUrl !== ''): ?>
              <img src="<?= e($avatarUrl) ?>?v=<?= time() ?>" alt="">
            <?php else: ?>
              <span><?= e($initial) ?></span>
            <?php endif; ?>
          </div>

          <div class="profile-copy">
            <p class="eyebrow">Личный профиль</p>
            <h1><?= e($user['username']) ?></h1>
            <p>Правь ник, пароль и аватар. Стримы, магазин и ладер подключим следом.</p>
          </div>
        </div>

        <div class="profile-hero-actions">
          <a class="btn btn-ghost" href="/logout.php">Выйти</a>
        </div>
      </section>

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

      <div class="stats profile-stats">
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
          <strong class="stat-mail"><?= e($user['email']) ?></strong>
        </div>
        <div class="stat">
          <span>В хабе с</span>
          <strong class="stat-date"><?= e($joined) ?></strong>
        </div>
      </div>

      <section class="profile-edit" data-profile-tabs>
        <div class="profile-tabs" role="tablist" aria-label="Редактирование профиля">
          <button type="button" class="profile-tab<?= $activeTab === 'nick' ? ' is-active' : '' ?>" data-tab="nick" role="tab" aria-selected="<?= $activeTab === 'nick' ? 'true' : 'false' ?>">Ник</button>
          <button type="button" class="profile-tab<?= $activeTab === 'password' ? ' is-active' : '' ?>" data-tab="password" role="tab" aria-selected="<?= $activeTab === 'password' ? 'true' : 'false' ?>">Пароль</button>
          <button type="button" class="profile-tab<?= $activeTab === 'avatar' ? ' is-active' : '' ?>" data-tab="avatar" role="tab" aria-selected="<?= $activeTab === 'avatar' ? 'true' : 'false' ?>">Аватар</button>
        </div>

        <div class="profile-panels">
          <article class="profile-panel<?= $activeTab === 'nick' ? ' is-active' : '' ?>" data-panel="nick">
            <div class="panel-head compact">
              <div class="code">Edit // nick</div>
              <h2>Сменить ник</h2>
              <p>Латиница, цифры и _. От 3 до 50 символов.</p>
            </div>

            <form method="post" action="/profile.php" data-profile-form="nick" novalidate>
              <input type="hidden" name="action" value="update_username">
              <div class="form-group">
                <label for="username">Новый ник</label>
                <input id="username" name="username" type="text" maxlength="50"
                       value="<?= e($user['username']) ?>" required autocomplete="username">
                <div class="field-error"></div>
              </div>
              <button class="btn" type="submit">Сохранить ник</button>
            </form>
          </article>

          <article class="profile-panel<?= $activeTab === 'password' ? ' is-active' : '' ?>" data-panel="password">
            <div class="panel-head compact">
              <div class="code">Edit // pass</div>
              <h2>Сменить пароль</h2>
              <p>Сначала текущий, потом новый дважды.</p>
            </div>

            <form method="post" action="/profile.php" data-profile-form="password" novalidate>
              <input type="hidden" name="action" value="update_password">
              <div class="form-group">
                <label for="current_password">Текущий пароль</label>
                <input id="current_password" name="current_password" type="password" required autocomplete="current-password">
                <div class="field-error"></div>
              </div>
              <div class="form-row">
                <div class="form-group">
                  <label for="password">Новый</label>
                  <input id="password" name="password" type="password" placeholder="мин. 6" required autocomplete="new-password">
                  <div class="field-error"></div>
                </div>
                <div class="form-group">
                  <label for="password_confirm">Ещё раз</label>
                  <input id="password_confirm" name="password_confirm" type="password" placeholder="повтор" required autocomplete="new-password">
                  <div class="field-error"></div>
                </div>
              </div>
              <button class="btn" type="submit">Обновить пароль</button>
            </form>
          </article>

          <article class="profile-panel<?= $activeTab === 'avatar' ? ' is-active' : '' ?>" data-panel="avatar">
            <div class="panel-head compact">
              <div class="code">Edit // avatar</div>
              <h2>Аватар</h2>
              <p>JPG / PNG / WEBP, до 2 МБ.</p>
            </div>

            <form method="post" action="/profile.php" enctype="multipart/form-data" data-profile-form="avatar" novalidate>
              <input type="hidden" name="action" value="update_avatar">

              <div class="avatar-upload">
                <div class="avatar-preview" data-avatar-preview>
                  <?php if ($avatarUrl !== ''): ?>
                    <img src="<?= e($avatarUrl) ?>?v=<?= time() ?>" alt="">
                  <?php else: ?>
                    <span><?= e($initial) ?></span>
                  <?php endif; ?>
                </div>

                <div class="form-group grow">
                  <label for="avatar">Файл</label>
                  <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                  <div class="field-error"></div>
                </div>
              </div>

              <button class="btn" type="submit">Загрузить аватар</button>
            </form>
          </article>
        </div>
      </section>
    </main>
  </div>

  <script src="/assets/js/theme.js"></script>
  <script src="/assets/js/profile.js"></script>
</body>
</html>
