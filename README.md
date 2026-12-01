# CRM-STARCOMP

## Как работать с репозиторием

Рабочая CRM находится по адресу **https://crm.star-comp.ru/**.

- `index.html` — единственный рабочий файл CRM. Редактируйте его здесь, в GitHub.
- `api.php` — передаточник между страницей и MySQL. Тоже хранится здесь и заливается на хостинг автоматически.
- `db.php` — настройки подключения к базе с реальными паролями. Хранится **только на хостинге** и в репозиторий не добавляется. Шаблон — `db.example.php`.
- `legacy/` — старая версия на Supabase и страница выгрузки для неё. В деплое не участвует.

После коммита и `push` в ветку `main` GitHub Actions автоматически загружает `index.html` и `api.php` в папку `/www/crm.star-comp.ru/` на хостинг reg.ru.

GitHub Pages (`https://sirlondog.github.io/CRM_OPENCODE/`) нужен только для просмотра исходников: он перенаправляет на рабочую CRM. Статический GitHub Pages не может запускать PHP, поэтому не может работать с базой хостинга напрямую.

## База данных

Одна база — MySQL на хостинге. К ней обращается `api.php`, который лежит рядом с `index.html` на `crm.star-comp.ru`.

Данные склада и метаданные чеков хранятся в таблице `settings` (ключи `stock_items`, `stock_receipts`, `archive_dates`), заказы — в `orders`, детали — в `parts`, расходы — в таблице `expenses`. Сами файлы чеков и вложений заказов лежат на диске в папке сайта `crm_files` (см. ниже).

## Файлы чеков и вложений

Файлы хранятся в папке сайта рядом с `api.php`:

```
/var/www/u2959673/data/www/crm.star-comp.ru/crm_files/
```

Внутри — `ГГГГ/ММ/<sha256>.<расширение>` для чеков и `orders/<номер заказа>/` для файлов заказов. Прямой доступ к папке закрыт `.htaccess` (`Require all denied`, `Options -Indexes`). В базе лежат только метаданные: `settings.stock_receipts` и `settings.order_files`.

При первом входе admin файлы из старой папки `/var/www/u2959673/data/crm_files/` автоматически копируются в новую; старые записи продолжают открываться и до копирования.

Для защиты от одновременного редактирования заказа двумя пользователями в `orders` должна быть колонка `updated_at` (TIMESTAMP/DATETIME, обновляется при сохранении). Если колонки нет, добавьте, например:

```sql
ALTER TABLE orders ADD COLUMN updated_at DATETIME NULL DEFAULT NULL;
```

Таблица расходов (выполнить один раз):

```sql
CREATE TABLE IF NOT EXISTS expenses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  dt DATE NOT NULL,
  category VARCHAR(100) NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  note VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Полный бэкап создаётся кнопкой «Создать полный бэкап» на вкладке «Дашборд» (только admin). Всё складывается в одно место:

```
/var/www/u2959673/data/crm_backups/
```

Каждый бэкап — отдельная папка `<ГГГММДД_ЧЧММСС>/` и такой же `.zip` рядом:

```
crm_backups/20261201_101500/
  db/crm.sql          # дамп всей базы
  site/index.html     # файлы сайта
  site/api.php
  site/db.php         # параметры подключения (без него не восстановить БД)
  files/              # все чеки и вложения заказов
  manifest.json
crm_backups/20261201_101500.zip
```

Папка бэкапов вне публичного каталога сайта и закрыта `.htaccess`. В архиве есть `db.php` с паролем БД — храните архив соответствующим образом.

Дебаг-логи CRM пишутся на сервер по одному файлу на день:

```
/var/www/u2959673/data/crm_logs/YYYY-MM-DD.log
```

Открыть лог можно кнопкой 🐞 в CRM → «С сервера». Запись логов включается после входа в CRM.

## Важно

Никогда не добавляйте в репозиторий пароли SFTP и пароль базы данных. Они хранятся в GitHub Secrets и в файле `db.php` на хостинге.
