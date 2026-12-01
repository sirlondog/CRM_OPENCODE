<?php
// Шаблон настроек подключения к MySQL.
// На хостинге используется файл db.php с реальными значениями.
// В репозиторий эти пароли НЕ добавляем.
$DB_HOST = 'localhost';
$DB_NAME = 'u2959673_workflow1';
$DB_USER = 'u2959673_...';
$DB_PASS = '...';
$DB_CHARSET = 'utf8mb4';
// Необязательно: папка для файлов чеков и вложений заказов.
// По умолчанию — /var/www/u2959673/data/www/crm.star-comp.ru/crm_files (в папке сайта, доступ закрыт .htaccess).
// define('CRM_FILES_DIR', '/var/www/u2959673/data/www/crm.star-comp.ru/crm_files');
