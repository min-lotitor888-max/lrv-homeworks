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

Текущая ветка — `003-middleware` (занятие 1.3).

## Требования

- PHP 8.3 или новее;
- Composer;
- SQLite (в Laravel идёт по умолчанию, отдельно устанавливать ничего не нужно).

## Как скачать, установить и проверить

### Скачать проект

```shell
git clone git@github.com:ВАШ-ЛОГИН/lrv-homeworks.git
cd lrv-homeworks
git checkout 003-middleware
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

В репозитории нет базы данных и пользователей (они не хранятся в git),
поэтому для проверки входа нужно зарегистрироваться на `/register`.

### Что проверить в задании 1.3

1. Открыть http://localhost:8000/profile без входа — должно перенаправить на `/login`.
2. Зарегистрироваться на `/register` и войти под созданным пользователем.
3. Открыть `/profile` — отображаются **id**, **имя** и **email** авторизованного пользователя.
4. Нажать «Выйти» и снова открыть `/profile` — снова перенаправление на `/login`.

## Занятие 1.1. Введение в Laravel

Проект создан командой `composer create-project laravel/laravel`, используется
Laravel 13.46.0. Задание по Composer (`composer init` + `psr/log` в `require-dev`)
лежит в папке [`composer-task`](composer-task/README.md). Ответы на вопросы задания
1.1 есть в ветке `main` / `001-intro`.

## Занятие 1.2. MVC. Базы данных

Приложение для ведения учебных групп и студентов.

### 1. Настройка конфигурации БД

В `.env` и `.env.example` указано подключение к SQLite (это настройка Laravel по умолчанию):

```dotenv
DB_CONNECTION=sqlite
```

Файл базы данных — `database/database.sqlite`. Если его нет, он создаётся командой
`touch database/database.sqlite` (см. раздел «Как скачать, установить и проверить»).

### 2. Миграции и модели

Модели и миграции созданы командами Artisan:

```shell
php artisan make:model Group -m
php artisan make:model Student -m
```

Таблица `groups`:

| Поле | Тип | Описание |
|------|-----|----------|
| `id` | bigint | первичный ключ |
| `title` | string | название группы |
| `start_from` | date | дата начала обучения |
| `is_active` | boolean | начала ли группа обучение |
| `created_at`, `updated_at` | timestamp | служебные поля |

Таблица `students`:

| Поле | Тип | Описание |
|------|-----|----------|
| `id` | bigint | первичный ключ |
| `group_id` | bigint, внешний ключ на `groups.id` | группа студента |
| `surname` | string | фамилия |
| `name` | string | имя |
| `created_at`, `updated_at` | timestamp | служебные поля |

Для `group_id` задано ограничение внешнего ключа `constrained()` с удалением студентов
вместе с группой (`cascadeOnDelete`).

### 3. Отношения моделей

В группе может быть много студентов, у студента — только одна группа:

- `Group::students()` — `hasMany(Student::class)`;
- `Student::group()` — `belongsTo(Group::class)`.

### 4. Ресурсные контроллеры

```shell
php artisan make:controller GroupController --resource
php artisan make:controller StudentController --resource
```

### 5. Маршруты и логика

Маршруты описаны в `routes/web.php` через `Route::resource`:

| Метод | Маршрут | Контроллер | Описание |
|-------|---------|------------|----------|
| GET | `/groups` | `GroupController@index` | список всех групп и ссылка на создание |
| GET | `/groups/create` | `GroupController@create` | форма создания группы |
| POST | `/groups` | `GroupController@store` | создание группы, редирект на список |
| GET | `/groups/{group}` | `GroupController@show` | группа и её студенты, ссылка на добавление студента |
| GET | `/groups/{group}/students/create` | `StudentController@create` | форма добавления студента |
| POST | `/groups/{group}/students` | `StudentController@store` | создание студента, редирект на группу |
| GET | `/groups/{group}/students/{student}` | `StudentController@show` | информация о студенте |

Для вложенных маршрутов студентов включены scoped-привязки: студент ищется только
внутри своей группы. Шаблоны сделаны на Blade, на страницах просмотра выводится вся
информация из базы данных, есть ссылки навигации назад.

После миграций база пустая — создайте группу и студентов через интерфейс.

### Ответы на вопросы

**1. Для чего нужны миграции? Какую роль они играют или какую проблему решают?**

Миграции — это «версии» структуры базы данных, записанные кодом. Они позволяют
создавать и изменять таблицы командами Artisan, а не вручную в клиенте БД.
Благодаря миграциям структура базы одинаковая у всех разработчиков и на сервере:
достаточно выполнить `php artisan migrate`. Кроме того, миграции можно откатывать
(`php artisan migrate:rollback`), а история изменений структуры хранится в git
вместе с кодом.

**2. Для чего нужен Eloquent ORM?**

Eloquent — это ORM (объектно-реляционное отображение) Laravel. Он представляет
каждую таблицу как модель (класс), а строку таблицы — как объект этой модели.
Вместо ручных SQL-запросов мы работаем с методами: `Group::all()`, `$group->students`,
`$group->students()->create([...])`. Eloquent сам строит SQL-запросы, загружает
связанные записи (отношения), приводит типы данных (например, `start_from` к дате)
и защищает от ошибок при работе с несколькими таблицами.

## Занятие 1.3. Middleware. Авторизация

В проект установлен пакет [Laravel UI](https://github.com/laravel/ui):

```shell
composer require laravel/ui
php artisan ui bootstrap --auth
```

Команда `ui bootstrap --auth` добавила:

- маршруты авторизации `Auth::routes()` в `routes/web.php` (вход, регистрация, выход, сброс пароля);
- контроллеры в `app/Http/Controllers/Auth`;
- шаблоны форм в `resources/views/auth`;
- страницу `/home` с `HomeController`.

Bootstrap подключён в шаблоне `resources/views/layouts/app.blade.php` через CDN,
поэтому для работы приложения не нужно собирать фронтенд (`npm install` не требуется).

### Защищённый контроллер

Создан `ProfileController` (`app/Http/Controllers/ProfileController.php`) и маршрут:

```php
Route::get('/profile', [ProfileController::class, 'index'])
    ->middleware('auth')
    ->name('profile');
```

Посредник `auth` не пускает гостей на страницу: вместо неё открывается форма входа.
Контроллер передаёт в шаблон `resources/views/profile.blade.php` авторизованного
пользователя и выводит его **id**, **имя** и **email**.

### Как проверить

1. Выполнить миграции и запустить `php artisan serve`.
2. Открыть http://localhost:8000/register и зарегистрироваться.
3. Открыть http://localhost:8000/profile — на странице будут id, имя и email пользователя.
4. Нажать «Выйти» и снова открыть `/profile` — произойдёт перенаправление на `/login`.
