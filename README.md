# AbeloHost test task — Smarty + Rapira

PHP 8.5 · Rapira 0.10.0 · Smarty 5 · MySQL 8.4 · Composer 2

<details>
<summary>Требования тестового задания</summary>

Разработать простой, полностью рабочий блог с категориями и статьями на чистом PHP, MySQL и Smarty, без фреймворков.

### Технологии

- PHP 8.1+.
- Шаблонизатор Smarty.
- MySQL.
- Без PHP-фреймворков.

### Структура данных

**Категория:** название и описание.

**Статья:** изображение, название, описание, текст, одна или несколько категорий, количество просмотров.

### Обязательные страницы

**Главная страница:**

- Вывести каждую категорию, в которой есть статьи.
- Для каждой категории показать 3 последних поста по дате публикации.
- Добавить кнопку «Все статьи» для каждой категории.

**Страница категории:**

- Вывести название, описание и список статей.
- Реализовать сортировку по количеству просмотров и дате публикации.
- Реализовать пагинацию.

**Страница статьи:**

- Вывести всю информацию о статье.
- Показать блок из 3 похожих статей.

### Дополнительный функционал

- Реализовать сидинг категорий и статей.

### Критерии оценки

- Простота, читаемость и структура кода.
- Структура проекта.
- Работа с MySQL.
- Уровень самостоятельной реализации.
- Глубина понимания решения.

### Будет плюсом

- SCSS для стилей.
- Docker-окружение.

### Сдача задания

- Ссылка на открытый репозиторий GitHub, GitLab или Bitbucket.
- Вносить коммиты поэтапно, чтобы был виден ход разработки.

</details>

## Первый запуск

Все команды выполняются из корня проекта. Если `.env` ещё нет:

```sh
cp .env.example .env
```

Задайте в `.env` пароли `MYSQL_PASSWORD` и `MYSQL_ROOT_PASSWORD`, затем:

```sh
docker compose build app
docker compose run --rm --no-deps --user root --entrypoint composer app install
docker compose up -d
docker compose exec app composer db:setup
```

Сайт: http://localhost:8080. PHP и шаблоны можно менять без пересборки. Шаблоны находятся в `src/resources/views/`; кеш Smarty хранится в отдельном Docker volume `smarty_storage`.

## База данных

```sh
# Создать таблицы
docker compose exec app composer db:migrate

# Добавить 8 категорий и 100 статей в пустую базу
docker compose exec app composer db:seed

# Создать таблицы и заполнить их одной командой
docker compose exec app composer db:setup

# Удалить существующие категории и статьи и заполнить заново
docker compose exec app composer db:seed:reset
```

Миграция создаёт отсутствующие таблицы, но не изменяет структуру существующих.

Подключение из приложения: `mysql:3306`; из IDE: `127.0.0.1:3306`. База и пользователь по умолчанию — `testing`, пароль — `MYSQL_PASSWORD` из `.env`.

## Composer

```sh
# Установить пакет (для зависимости разработки добавьте --dev)
docker compose exec --user root app composer require vendor/package

# Обновить autoload после изменения его настроек
docker compose exec --user root app composer dump-autoload
```

Каталог `vendor/` общий для IDE и контейнера. После установки пакетов пересборка не нужна.

## Стили (SCSS)

Готовый CSS включён в репозиторий. Для изменения стилей нужен Node.js 20.19+:

```sh
npm ci
npm run build:css   # Разовая сборка
npm run watch:css   # Следить за изменениями SCSS
```

Исходники: `resources/scss/`, результат: `public/assets/css/app.css`. После изменения SCSS коммитьте и скомпилированный CSS.

## Тесты (PHPUnit)

```sh
# Запустить отдельную тестовую MySQL (первый запуск занимает около 30 секунд)
docker compose --profile test up -d mysql-test

# Все тесты
docker compose exec app composer test

# Отдельно: без БД / интеграционные
docker compose exec app composer test:unit
docker compose exec app composer test:integration

# Остановить тестовую базу
docker compose --profile test stop mysql-test
```

Интеграционные тесты подключаются только к `mysql-test/blog_phpunit`, независимо от `DB_*` приложения. Данные тестов откатываются после каждого теста; тестовая MySQL хранит данные в tmpfs. При недоступной тестовой базе проверки завершаются ошибкой. Для unit-тестов MySQL не требуется.

## Управление

```sh
docker compose up -d              # Запуск
docker compose down               # Остановка с сохранением базы
docker compose logs -f            # Логи
docker compose up -d --build      # После изменения Dockerfile
docker compose restart app       # После изменения rapira.toml
```

Данные MySQL хранятся в Docker volume. `docker compose down -v` удаляет базу.
