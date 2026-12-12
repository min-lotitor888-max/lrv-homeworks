# Задание 1.2. Установка Composer

Проект создан командой:

```shell
composer init
```

В интерактивном режиме были указаны:

- **Package name** — `serg/composer-homework` (в качестве поставщика указано имя автора);
- **Description** — `Домашнее задание по Composer`;
- **Author** — `Serg <serg@example.com>`;
- **Minimum Stability** — `stable`;
- **Package Type** — `project`;
- **License** — `proprietary`;
- зависимости и dev-зависимости при инициализации — `no`;
- PSR-4 autoload — пропущен.

После этого в `dev`-зависимости был установлен пакет `psr/log`:

```shell
composer require --dev psr/log
```

## Получившийся `composer.json`

```json
{
    "name": "serg/composer-homework",
    "description": "Домашнее задание по Composer",
    "type": "project",
    "license": "proprietary",
    "authors": [
        {
            "name": "Serg",
            "email": "serg@example.com"
        }
    ],
    "minimum-stability": "stable",
    "require-dev": {
        "psr/log": "^3.0"
    }
}
```

Скриншот созданного файла `composer.json`:

![Файл composer.json](composer-json.png)

## Дополнительное задание (со звёздочкой)

**В чём разница между `composer.json` и `composer.lock`?**

`composer.json` — это файл, который заполняет разработчик: в нём перечислены пакеты, которые нужны
проекту, и правила их выбора (версии, стабильность и т.д.). `composer.lock` создаётся автоматически
и хранит точные версии всех установленных пакетов вместе с их зависимостями. Благодаря `composer.lock`
у всех разработчиков и на сервере устанавливаются одни и те же версии пакетов.

**В чём разница между `require-dev` и `require`?**

В `require` указываются пакеты, без которых приложение не может работать (например, сам фреймворк).
В `require-dev` — пакеты, нужные только во время разработки и тестирования (например, PHPUnit).
При установке на продакшене dev-зависимости можно не ставить: `composer install --no-dev`.

**В чём разница между `composer install` и `composer update`?**

`composer install` читает `composer.lock` и устанавливает ровно те версии пакетов, которые там записаны
(если файла `composer.lock` нет, он создаётся). `composer update` заново подбирает версии пакетов
по правилам из `composer.json`, обновляет их и перезаписывает `composer.lock`.
