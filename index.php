<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = current_user();
$flash = take_flash();
$activeNav = 'home';

$liveStreams = [
    [
        'name' => 'Yatoro',
        'title' => 'Spirit carry desk · farm & fight',
        'viewers' => '24.1K',
        'game' => 'Dota 2',
        'team' => 'Team Spirit',
        'reward' => '+2 / 5 мин',
        'portrait' => '/assets/img/yatoro.png',
    ],
    [
        'name' => 'Collapse',
        'title' => 'Offlane pressure · Tempo TS',
        'viewers' => '11.8K',
        'game' => 'Dota 2',
        'team' => 'Team Spirit',
        'reward' => '+2 / 5 мин',
        'portrait' => '',
    ],
    [
        'name' => 'Mira',
        'title' => 'Support vision · smoke timing',
        'viewers' => '7.4K',
        'game' => 'Dota 2',
        'team' => 'Team Spirit',
        'reward' => '+2 / 5 мин',
        'portrait' => '',
    ],
];

$routes = [
    [
        'code' => '01',
        'title' => 'Стримы',
        'text' => 'Прямые эфиры и тикеты за просмотр.',
        'meta' => 'Twitch desk',
        'href' => '#live',
        'state' => 'soon',
    ],
    [
        'code' => '02',
        'title' => 'Магазин',
        'text' => 'Мок-лоты за тикеты — скины профиля и плюшки.',
        'meta' => 'Tickets shop',
        'href' => '#routes',
        'state' => 'soon',
    ],
    [
        'code' => '03',
        'title' => 'Топ тикетов',
        'text' => 'Кто нафармил больше всех в хабе.',
        'meta' => 'Hub ladder',
        'href' => '#routes',
        'state' => 'soon',
    ],
    [
        'code' => '04',
        'title' => 'MMR Europe',
        'text' => 'Живой ладер по Европе через OpenDota.',
        'meta' => 'OpenDota',
        'href' => '#routes',
        'state' => 'soon',
    ],
    [
        'code' => '05',
        'title' => 'Прогнозы',
        'text' => 'Матчи, карты, ФБ и пики на миникарте.',
        'meta' => 'Pick board',
        'href' => '#routes',
        'state' => 'soon',
    ],
    [
        'code' => '06',
        'title' => 'Профиль',
        'text' => 'Ник, пароль, аватар — уже доступно.',
        'meta' => 'Ready',
        'href' => '/profile.php',
        'state' => 'ready',
    ],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hub by Ramzk</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800&family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/auth.css">
  <?php require __DIR__ . '/includes/theme-boot.php'; ?>
</head>
<body>
  <div class="site-frame home-frame">
    <?php require __DIR__ . '/includes/site-topbar.php'; ?>

    <main>
      <?php if ($flash): ?>
        <div class="home-flash">
          <div class="alert alert-<?= e($flash['type'] === 'success' ? 'success' : 'error') ?>">
            <?= e($flash['message']) ?>
          </div>
        </div>
      <?php endif; ?>

      <?php $featured = $liveStreams[0]; ?>
      <section class="home-hero">
        <div class="home-ticker" aria-hidden="true">
          <div class="home-ticker-track">
            <span><b>Team Spirit</b> vs Falcons · <span class="live">LIVE</span></span>
            <span class="win">Yatoro · Collapse · Mira · Larl · Rueen</span>
            <span>Tickets · +2 каждые 5 мин просмотра</span>
            <span>Spirit desk · black & white heat</span>
            <span class="win">Yatoro online · <?= e($featured['viewers']) ?></span>
            <span><b>Team Spirit</b> vs Falcons · <span class="live">LIVE</span></span>
            <span class="win">Yatoro · Collapse · Mira · Larl · Rueen</span>
            <span>Tickets · +2 каждые 5 мин просмотра</span>
            <span>Spirit desk · black & white heat</span>
            <span class="win">Yatoro online · <?= e($featured['viewers']) ?></span>
          </div>
        </div>

        <div class="home-hero-shell">
          <div class="home-hero-visual" aria-hidden="true">
            <img src="<?= e($featured['portrait']) ?>?v=orig" alt="" draggable="false">
          </div>
          <div class="home-hero-shade" aria-hidden="true"></div>
          <div class="home-spirit-mark" aria-hidden="true">
            <span>Team</span>
            <strong>Spirit</strong>
          </div>

          <div class="home-hero-copy">
            <p class="home-kicker"><i></i> Live · <?= e($featured['name']) ?> · <?= e($featured['viewers']) ?></p>
            <h1 class="home-brand">Hub <span>by Ramzk</span></h1>
            <p class="home-lead">Стримы Spirit, тикеты за просмотр, ладер и прогнозы на пики — киберфорум в одном столе.</p>

            <div class="home-cta">
              <button type="button" class="btn" data-soon-toast="Стримы скоро подключим">Смотреть Yatoro</button>
              <a class="btn btn-ghost" href="/profile.php">Мой профиль</a>
            </div>

            <div class="home-livebar">
              <span class="live-dot">LIVE</span>
              <strong><?= e($featured['name']) ?></strong>
              <span><?= e($featured['team']) ?></span>
              <span>TS vs Falcons</span>
              <span><?= e($featured['reward']) ?></span>
            </div>

            <div class="home-hero-meta">
              <div>
                <span>Орг</span>
                <strong>Team Spirit</strong>
              </div>
              <div>
                <span>Регион</span>
                <strong>EU West</strong>
              </div>
              <div>
                <span>Слот</span>
                <strong><?= e($user['username']) ?></strong>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="home-section" id="live">
        <div class="home-section-head">
          <div>
            <p class="home-kicker"><i></i> Live desk</p>
            <h2>Сейчас в эфире</h2>
          </div>
          <p>За просмотр будут капать тикеты. Пока витрина — дальше подключим Twitch.</p>
        </div>

        <div class="live-rail" data-live-rail>
          <?php foreach ($liveStreams as $stream): ?>
            <button type="button" class="live-tile live-tile--spirit" data-soon-toast="Стримы скоро подключим">
              <div class="live-tile-top">
                <span class="live-dot">LIVE</span>
                <span><?= e($stream['viewers']) ?></span>
              </div>
              <strong><?= e($stream['name']) ?></strong>
              <p><?= e($stream['title']) ?></p>
              <div class="live-tile-foot">
                <span><?= e($stream['team']) ?></span>
                <span><?= e($stream['reward']) ?></span>
              </div>
            </button>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="home-section" id="routes">
        <div class="home-section-head">
          <div>
            <p class="home-kicker">Routes</p>
            <h2>Куда дальше</h2>
          </div>
          <p>Карта хаба: что уже есть и что подключаем следом.</p>
        </div>

        <div class="route-grid">
          <?php foreach ($routes as $route): ?>
            <a
              class="route-link <?= $route['state'] === 'soon' ? 'is-soon' : 'is-ready' ?>"
              href="<?= e($route['href']) ?>"
              <?= $route['state'] === 'soon' ? 'data-soon-toast="Раздел в работе — скоро"' : '' ?>
            >
              <div class="route-link-top">
                <span class="route-code"><?= e($route['code']) ?></span>
                <span class="route-meta"><?= e($route['meta']) ?></span>
              </div>
              <h3><?= e($route['title']) ?></h3>
              <p><?= e($route['text']) ?></p>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    </main>
  </div>

  <div class="home-toast" data-home-toast hidden></div>
  <script src="/assets/js/theme.js"></script>
  <script src="/assets/js/home.js"></script>
</body>
</html>
