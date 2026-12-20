# КиноТека

[![Laravel CI](https://github.com/Gumanga/kinoteka/actions/workflows/laravel.yml/badge.svg)](https://github.com/Gumanga/kinoteka/actions/workflows/laravel.yml)

Учебная веб-библиотека фильмов курса «Серверные технологии». Гость выбирает фильмы по жанру, году и рейтингу. После регистрации можно собрать избранное, поставить оценку и написать отзыв. Администратор редактирует каталог и страницы, модерирует отзывы и читает обращения.

## Docker и доступ через интернет

[Инструкция для Docker Compose, MySQL, HTTPS и Railway](docs/docker.md) описывает серверную установку. Для проверки на компьютере с Docker из новой копии проекта выполните команды ниже.

```bash
./docker/init.sh
./docker/compose up -d --build --wait
./docker/check.sh
```

Контейнер доступен на [порту 8080](http://127.0.0.1:8080). Для доступа через интернет нужен публичный сервер с доменом или облачный веб-сервис. В production нет стандартного администратора. Создайте его командой `./docker/compose exec app php artisan kinoteka:admin owner@example.org`, заменив адрес своим. Демо-пароли далее относятся только к локальной установке с сидерами.

## Если проект уже установлен

Из корня настроенной копии запустите `php artisan serve` и откройте [главную](http://127.0.0.1:8000). Если порт занят уже работающей КиноТекой, достаточно открыть ссылку. Не заменяйте существующий `.env` и не генерируйте ключ повторно.

| Раздел | Адрес |
| --- | --- |
| Каталог и карточка | [/movies](http://127.0.0.1:8000/movies) · [Интерстеллар](http://127.0.0.1:8000/movies/interstellar) |
| Аккаунт | [/register](http://127.0.0.1:8000/register) · [/login](http://127.0.0.1:8000/login) · [/dashboard](http://127.0.0.1:8000/dashboard) · [/profile](http://127.0.0.1:8000/profile) |
| Страницы | [/page/about](http://127.0.0.1:8000/page/about) · [/page/contacts](http://127.0.0.1:8000/page/contacts) · [/page/rules](http://127.0.0.1:8000/page/rules) |
| Управление | [Filament](http://127.0.0.1:8000/admin) |
| API | [Swagger UI](http://127.0.0.1:8000/api/documentation) · [клиент](http://127.0.0.1:8000/client) · [JSON](http://127.0.0.1:8000/api/movies) |

## Стек и структура

- PHP 8.3+, Laravel 12, Eloquent, MySQL 8 или SQLite. Понадобятся Composer 2, расширения PDO с нужным драйвером, SQLite для тестов, intl, mbstring, XML, GD, ZIP и стандартные расширения Laravel.
- Blade и Breeze для сайта, Filament 3 для панели, Sanctum для токенов, L5-Swagger для OpenAPI. Интерфейс использует CSS, Tailwind 4, Vite 7 и JavaScript. Рекомендуется Node.js 22.12+ или 24 с npm.
- Входные точки находятся в `routes/web.php`, `routes/auth.php` и `routes/api.php`. Общие действия сайта и API описаны в `routes/community.php`. Проверки ввода находятся в `app/Http/Requests`, правила доступа к отзывам в `app/Policies`, панель в `app/Filament`.
- Шаблоны находятся в `resources/views`, основные стили в `public/css/style.css`, клиент в `resources/js/client.js`. Сайт и API используют одну БД. Сессия сайта и токен клиента независимы.

## Установка с нуля

Используйте копию, содержащую этот README, или распакуйте архив исходников. Репозиторий команды — [Gumanga/kinoteka](https://github.com/Gumanga/kinoteka). При работе через Git сначала убедитесь, что выбрана ветка с этим кодом. Ветка по умолчанию может содержать более ранний спринт.

В терминале из корня проекта, где находится `artisan`, выполните команды для новой установки.

```bash
cp .env.example .env
composer install
composer check-platform-reqs
php artisan key:generate
npm ci
```

В PowerShell вместо `cp` можно использовать `Copy-Item .env.example .env`. Значение `APP_KEY` создаётся локально. Файл `.env`, базы SQLite, токены и пароли рабочих систем не включайте в Git.

### Настройка окружения

В `.env` оставьте для локальной разработки следующие параметры.

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
APP_LOCALE=ru
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
MAIL_MAILER=log
L5_SWAGGER_UI_DOC_EXPANSION=list
```

При использовании Herd укажите адрес сайта, например `APP_URL=http://kinoteka.test`, и обслуживайте каталог `public/`. Этот адрес используется в ссылках на постеры. Сброс пароля доступен через `/forgot-password`. В режиме `log` откройте ссылку из `storage/logs/laravel.log`. Для доставки писем замените драйвер на `smtp` и заполните `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` по настройкам почтового сервера.

### Вариант A · MySQL 8

Запустите MySQL, например через DBngin. Войдите в MySQL командой `mysql -u root -p` или откройте SQL-консоль DBeaver. Выполните под учётной записью с правами создания БД.

```sql
CREATE DATABASE IF NOT EXISTS kinoteka
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Укажите в `.env` параметры своего сервера и пользователя с правами на эту базу. Замените пример пароля.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kinoteka
DB_USERNAME=root
DB_PASSWORD="ваш пароль"
```

### Вариант B · SQLite без отдельного сервера

Создайте файл в корне проекта командой ниже. В `.env` установите `DB_CONNECTION=sqlite` и **удалите строку** `DB_DATABASE=kinoteka`. Laravel по умолчанию использует созданный файл. Для другого файла задайте абсолютный путь в `DB_DATABASE`.

```bash
php -r "if (!file_exists('database/database.sqlite')) touch('database/database.sqlite');"
```

### Миграции, данные и запуск

После выбора одной БД выполните следующие команды.

```bash
php artisan config:clear
php artisan migrate --seed
php artisan migrate:status
php artisan storage:link
php artisan l5-swagger:generate
npm run build
php artisan serve
```

Откройте [КиноТеку](http://127.0.0.1:8000). Для разработки можно запустить `npm run dev` в отдельном терминале. При смене порта обновите `APP_URL`. Встроенный сервер останавливается сочетанием Ctrl+C.

На существующей базе применяйте `php artisan migrate`. Команда `php artisan db:seed` отдельно добавляет демонстрационные данные и обновляет примеры фильмов и страниц. Используйте её только в учебной базе. `migrate:fresh` удаляет все таблицы. Для повторного запуска после обновления кода проверьте зависимости, выполните миграции и повторите сборку и генерацию Swagger.

## Демо и администрирование

На пустой базе сидер создаёт 30 фильмов, 8 жанров, 3 страницы, 10 зрителей, администратора, 300 оценок и два отзыва. Для части карточек используются демонстрационные данные и логотип вместо постера.

| Роль | Email | Пароль |
| --- | --- | --- |
| Администратор | `admin@kinoteka.test` | `CinemaDemo!2026` |
| Зритель | `user1@kinoteka.test` … `user10@kinoteka.test` | `ViewerDemo!2026` |

**Эти реквизиты публичны и подходят только для локального демо.** Сидер ограничен окружениями local и testing. Повторный запуск не меняет пароли существующих аккаунтов.

1. Войдите в `/admin` под администратором. Доступ получают только пользователи с `is_admin=true` и `is_blocked=false`.
2. В разделе фильмов заполните название, уникальный slug, год, страну, режиссёра, длительность и описание. Выберите жанры и загрузите JPEG, PNG или WebP до 4 МБ. Для загруженных постеров нужна ссылка `public/storage`.
3. В разделе отзывов выберите статус `pending` и одобрите или отклоните отзыв. До одобрения текст доступен автору и модератору. Изменение отзыва возвращает его на проверку.
4. В разделе пользователей можно назначать администраторов и блокировать другие аккаунты. Блокировка отзывает токены. Обращения из `/page/contacts` находятся в разделе обратной связи.

Для отдельного рабочего окружения используйте свою БД, `APP_ENV=production`, `APP_DEBUG=false`, HTTPS и `php artisan migrate --force` без сидеров. Создайте пользователя через `php artisan make:filament-user`, затем в `php artisan tinker` назначьте права именно созданному аккаунту, подставив его адрес.

```php
App\Models\User::where('email', 'admin@example.org')->sole()->forceFill(['is_admin' => true])->save();
```

## REST API

Базовый адрес — `http://127.0.0.1:8000/api`. Передавайте `Accept: application/json`, для тела JSON также `Content-Type: application/json`. В Swagger раскройте операцию и выберите **Try it out**. Для закрытых операций выполните вход, скопируйте поле `token` и вставьте сам токен в **Authorize**.

Пример для Bash или zsh в отдельном терминале. Команда входа сохраняет токен в переменную текущей оболочки.

```bash
API=http://127.0.0.1:8000/api
curl -sS "$API/movies?genre=fantastika&sort=rating&page=1"
TOKEN=$(curl -fsS -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -d '{"email":"user1@kinoteka.test","password":"ViewerDemo!2026"}' "$API/login" \
  | php -r 'echo json_decode(stream_get_contents(STDIN), true)["token"];')
curl -fsS -H "Authorization: Bearer $TOKEN" "$API/profile"
curl -fsS -X PUT -H "Authorization: Bearer $TOKEN" -H 'Content-Type: application/json' \
  -d '{"score":8}' "$API/movies/interstellar/rating"
curl -fsS -X POST -H "Authorization: Bearer $TOKEN" "$API/logout"
unset TOKEN
```

Все пути в таблице указаны относительно `/api`.

| Метод и путь | Доступ и данные |
| --- | --- |
| POST /register | Имя name, email, password от 8 символов и совпадающий password_confirmation. Ответ 201 с user и token |
| POST /login | Email и пароль в полях email и password. До 5 попыток в минуту. Ответ 200 с user и token |
| GET /profile · POST /logout | Токен. Профиль или отзыв текущего токена |
| GET /movies · GET /movies/{slug} | Открыто. Поиск search, жанр genre по slug, year, sort по rating, year или title, page. По 12 карточек |
| GET /genres · GET /pages · GET /pages/{id} | Открыто. Страницы API выбираются по числовому id, на сайте по url |
| GET /movies/{slug}/reviews | Открыто. Одобренные отзывы с пагинацией |
| POST /movies/{slug}/reviews | Токен. title до 120 символов, body от 20 до 5000. Один отзыв на фильм |
| PUT или DELETE /reviews/{id} | Только автор. Для PUT нужны title и body |
| PUT или DELETE /movies/{slug}/rating | Токен. PUT с целым score от 1 до 10 заменяет оценку. DELETE удаляет |
| GET /favorites · POST или DELETE /movies/{slug}/favorite | Токен. Список, добавление или удаление |
| POST /movies · PUT или DELETE /movies/{slug} | Администратор. При создании обязательны title, slug, year, duration_min, director, country, description. Жанры передаются массивом genre_ids |
| POST /pages · PUT или DELETE /pages/{id} | Администратор. При создании нужны url, title, body |

Карточка находится в `data`. В ней есть массив `genres`, объект `rating` с полями `avg` и `count`. При передаче токена добавляется `my` с оценкой и признаком избранного. Для удаления успешный ответ — 204 без тела. Ошибки возвращают JSON с `message`. Код 401 означает ошибку входа или токена, 403 — запрет доступа, 404 — отсутствие ресурса, 409 — повторный отзыв, 422 — ошибки полей в `errors`, 429 — превышение лимита.

В `/client` токен хранится в localStorage. Завершайте сеанс кнопкой «Выйти из API», особенно на общем компьютере.

## Проверки и CI

```bash
php artisan test
vendor/bin/pint --test
npm run build
php artisan l5-swagger:generate
```

PHPUnit использует SQLite в памяти. Для интеграционных проверок оставьте сайт запущенным на порту 8000 с отдельной демонстрационной БД. Коллекция создаёт тестового пользователя и меняет данные. Импортируйте [коллекцию Postman](docs/kinoteka.postman_collection.json) в чистое окружение и выполните по порядку либо запустите Newman.

```bash
npx --yes newman@6 run docs/kinoteka.postman_collection.json
```

Для другого адреса добавьте `--env-var baseUrl=http://127.0.0.1:8001/api`. После изменения атрибутов в `app/ApiDocumentation.php` снова сгенерируйте Swagger.

[GitHub Actions](.github/workflows/laravel.yml) запускает проверки на push и pull request. Вызов HTTPS-вебхука после успешного push в main по умолчанию выключен. Для него нужны серверный обработчик, переменная `DEPLOY_ENABLED=true` и секреты `DEPLOY_URL`, `DEPLOY_TOKEN` в GitHub. Бейдж отражает состояние опубликованного workflow.

## Если сайт не открывается

- При ошибке подключения проверьте драйвер PDO, имя БД и порт. После изменения `.env` выполните `php artisan config:clear`.
- При ошибке Vite manifest выполните `npm ci` и `npm run build`. Если нет стилей админки, выполните `php artisan filament:upgrade`.
- При 403 в панели выйдите из аккаунта зрителя или откройте приватное окно. Проверьте флаги администратора и блокировки.
- Если Swagger не показывает спецификацию, выполните `php artisan l5-swagger:generate` и проверьте права записи в `storage` и `bootstrap/cache`.

## Команда

Тимофей Шило — frontend, Перегородиев Даниил — backend, Селявко Марат — руководитель разработки, Шило Степан — тестирование.
