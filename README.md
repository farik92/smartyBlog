# Simple PHP Blog (Smarty + MySQL)

## Stack
- PHP 8.1+
- MySQL 8+
- Smarty 4
- Без фреймворков

## Features
- Категории и посты (многие‑ко‑многим)
- Главная: категории с 3 последними постами
- Категория: сортировка по дате/просмотрам + пагинация
- Пост: полный контент + 3 похожих
- Страница всех постов: `/posts`
- Slug‑маршруты
- Базовая sanitize‑allowlist для HTML тела статьи
- Smarty‑кеширование (учет sort/page)
- Демонстрационный сидинг

## Project structure
- `public/` — public root
- `app/` — MVC слой
- `templates/` — Smarty шаблоны
- `database/` — схема БД и сидинг
- `docker/` — Dockerfile и связанные файлы
- `var/` — компиляция Smarty

## Requirements
- PHP 8.1+
- MySQL 8+
- Composer

## Setup
```bash
docker compose up -d --build
```

Установить зависимости:
```bash
docker compose exec web composer install
```

Настроить переменные окружения в `.env` при необходимости.
Порты на хосте задаются через `APP_PORT` (веб) и `DB_HOST_PORT` (MySQL).

Импорт схемы БД:
```bash
docker compose exec db sh -c "MYSQL_PWD=root mysql -uroot blog < /var/www/html/database/schema.sql"
```

Сидинг:
```bash
docker compose exec web php database/clear_db.php
docker compose exec web php database/seed.php
```

SCSS:
```bash
# watch
docker compose up sass

# build once
docker compose run --rm sass /sass:/css
```

Настроить параметры подключения в `app/Config/config.php` при необходимости.

Открыть в браузере:
- http://localhost:8088/

## Routes
- `/posts`
- `/category/{slug}`
- `/post/{slug}`
