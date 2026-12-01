# Hub by Ramzk

Стек: HTML / CSS / JS / PHP + MySQL (Open Server Panel).

## Запуск через Open Server

1. Закрой **Laragon** (не нужен license key).
2. Запусти `C:\OSPanel\bin\ospanel.exe` → нажми **Запустить**.
3. Домен уже привязан: `dota.local` → папка `Desktop\dota`.
4. Сайт: http://dota.local или https://dota.local  
5. БД: `dota_forum` (схема в `sql/schema.sql`, уже создана).  
   Подключение: `config/database.php` → host `127.0.1.31`, user `root`, пароль пустой.

## Запасной запуск (если Apache ещё не поднят)

PHP-сервер уже можно поднять так:

```bat
C:\OSPanel\modules\PHP-8.3\php.exe -S 127.0.0.1:8080 -t C:\Users\User\Desktop\dota
```

Открыть: http://127.0.0.1:8080/register.php

## Готово на сегодня

| Страница | URL |
|----------|-----|
| Главная | `/index.php` |
| Профиль | `/profile.php` |
| Регистрация | `/register.php` |
| Вход | `/login.php` |
| Выход | `/logout.php` |

Тестовый аккаунт (можно пересоздать): `reportuser` / `secret12`
