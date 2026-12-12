# Домашние задания по курсу «PHP Laravel»

Учебный проект на Laravel. Все домашние задания курса лежат в одном репозитории,
для каждого занятия — своя ветка.

## Ветки репозитория

| Ветка | Занятие | Что внутри |
|-------|---------|------------|
| `main`, `001-intro` | 1.1. Введение в Laravel | проект Laravel + задание по Composer |
| `002-basics` | 1.2. MVC. Базы данных | приложение для учебных групп и студентов |
| `003-middleware` | 1.3. Middleware. Авторизация | Laravel UI, вход/регистрация, защищённая страница профиля |
| `004-rest` | 1.4. Работа с REST API | Sanctum, выпуск токенов и REST API для машин |

Домашнее задание 1.1 находится в ветке `main` (она же `001-intro`). Чтобы посмотреть
другие задания, переключитесь на нужную ветку:

```shell
git checkout 002-basics
```

## Требования

- PHP 8.3 или новее;
- Composer;
- SQLite (в Laravel идёт по умолчанию, отдельно устанавливать ничего не нужно).

## Как скачать, установить и проверить

### Скачать проект

```shell
git clone git@github.com:ВАШ-ЛОГИН/lrv-homeworks.git
cd lrv-homeworks
git checkout 001-intro
```

`ВАШ-ЛОГИН` замените на свой логин GitHub. Вместо SSH можно нажать на GitHub
**Code → Download ZIP**, но тогда ветку нужно выбрать в списке веток до скачивания.

### Установить и запустить

```shell
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Проект откроется по адресу http://localhost:8000.

### Что проверить в задании 1.1

1. Открыть http://localhost:8000 — должна открыться стандартная страница Laravel (ответ HTTP 200).
2. Открыть `.env.example`: в нём указаны `APP_NAME="Laravel Homework"` и `APP_DEBUG=true`.
3. Открыть папку `composer-task`: в `composer.json` пакет `serg/composer-homework`, автор `Serg`,
   описание «Домашнее задание по Composer», а `psr/log` установлен в `require-dev`.
   Рядом лежит скриншот `composer-json.png`.
4. Ответы на вопросы задания 1.1 — в разделе «Занятие 1.1» ниже.

## Занятие 1.1. Введение в Laravel

### Задание 1. Знакомство с документацией

Выполнено: изучены Composer и документация Laravel, отдельного файла с решением не требуется.

### Задание 2. Установка Composer

Проект создан через `composer init`, в `dev`-зависимости установлен `psr/log`.
Файл `composer.json` и ответы на дополнительные вопросы лежат в папке
[`composer-task`](composer-task/README.md).

### Задание 3. Установка Laravel

Проект создан командой:

```shell
composer create-project laravel/laravel lrv-homeworks
```

Используется последняя актуальная версия фреймворка — **Laravel 13.46.0** (PHP 8.5).

В файле `.env.example` изменены настройки по умолчанию:

- `APP_NAME="Laravel Homework"` — название проекта;
- `APP_DEBUG=true` — режим отладки включён.

Проект запускается командой `php artisan serve`, по адресу http://localhost:8000
отдаётся стандартная страница Laravel (проверено, ответ HTTP 200).

#### 1. Список composer-пакетов, которые использует Laravel после установки

Пакеты, указанные в `composer.json`:

Основные зависимости (`require`):

- `laravel/framework` — сам фреймворк;
- `laravel/tinker` — консоль для работы с приложением (REPL).

Зависимости для разработки (`require-dev`):

- `fakerphp/faker` — генерация тестовых данных;
- `laravel/pail` — просмотр логов в реальном времени;
- `laravel/pao` — инструменты разработчика;
- `laravel/pint` — форматирование кода;
- `mockery/mockery` — моки для тестов;
- `nunomaduro/collision` — красивые ошибки в консоли;
- `phpunit/phpunit` — тестирование.

Вместе со всеми зависимостями этих пакетов Composer устанавливает 110 пакетов
(полный список: `composer show`).

#### 2. Какие файлы хранятся в директории `config`

- `app.php` — основные настройки приложения: название, окружение, режим отладки, адрес, часовой пояс, локаль, ключ шифрования;
- `auth.php` — настройки аутентификации: провайдеры пользователей, охраны (guards), сброс пароля;
- `cache.php` — драйверы кеша;
- `database.php` — подключения к базам данных (sqlite, mysql, pgsql и др.);
- `filesystems.php` — диски для хранения файлов;
- `logging.php` — каналы логирования;
- `mail.php` — настройки почты;
- `queue.php` — настройки очередей;
- `services.php` — ключи внешних сервисов (например, почтовых и облачных);
- `session.php` — настройки сессий.

#### 3. Где хранятся основные файлы (классы) с бизнес-логикой

В директории `app`: модели — в `app/Models`, контроллеры — в `app/Http/Controllers`,
посредники (middleware) — в `app/Http/Middleware`, контроллеры API — в `app/Http/Controllers/Api`.
