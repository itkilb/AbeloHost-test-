# AbeloHost test task Smarty + Rapira

PHP 8.5, Composer 2, Smarty 5 и Rapira 0.10.0.

## Запуск

```sh
docker compose up -d --build
```

Страница: http://localhost:8080. Другой порт: `APP_PORT=8081 docker compose up -d`.

Исходники `public/` и шаблоны `templates/` подключены с хоста: изменения видны без сборки. После изменения `rapira.toml` выполните `docker compose restart app`.

## Composer

Composer доступен внутри контейнера:

```sh
docker compose exec app composer --version
```

Для изменения зависимостей и установки vendor в каталог проекта:

```sh
docker compose run --rm --no-deps --user root --volume "$PWD:/app" --entrypoint composer app require vendor/package
docker compose up -d --build
```

Зависимости приложения устанавливаются в образ при сборке из `composer.lock`. Локальный `vendor/` не монтируется поверх зависимостей образа.

## Управление

```sh
docker compose logs -f app
docker compose down
```

Настройки сервера: `rapira.toml`; точка входа: `public/index.php`; шаблон: `templates/index.tpl`. Каталоги компиляции и кеша Smarty находятся внутри контейнера в `/app/var`.

## MySQL

MySQL 8.4 запускается отдельным сервисом `mysql`. Настройки и пароли находятся в `.env` (не добавляется в Git); образец — `.env.example`. На новом компьютере скопируйте образец в `.env` и задайте пароли до запуска.

Из приложения: `mysql:3306`. Из IDE или клиента на компьютере: `127.0.0.1:3306`. База и пользователь по умолчанию: `testing`, пароль — `MYSQL_PASSWORD` из `.env`. Для другого локального порта измените `MYSQL_PORT`.

Подключение из PHP:

```php
$pdo = require dirname(__DIR__) . '/src/database.php';
$rows = $pdo->query('SELECT 1 AS connected')->fetchAll();
```

Данные хранятся в Docker volume `mysql_data` и сохраняются после `docker compose down`. Команда `docker compose down -v` удаляет базу. Изменение переменных MYSQL в `.env` не меняет пользователей и пароли уже созданной базы: для неё используйте SQL-команды управления пользователями.

```sh
docker compose logs -f mysql
docker compose exec mysql sh -c 'mysql -u "$MYSQL_USER" -p "$MYSQL_DATABASE"'
```
