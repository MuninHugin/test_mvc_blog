# MVC Blog - Простой блог на чистом PHP

Простой, но полностью рабочий веб-сайт блога на чистом PHP с использованием MySQL и шаблонизатора Smarty.

## Технологический стек

- PHP 8.1+
- Шаблонизатор Smarty 5.7
- База данных MySQL
- SCSS для стилей
- JavaScript для интерактивности

## Структура проекта
├── app/
│   ├── Controllers/
│   ├── Models/
│   └── views/          # шаблоны Smarty
├── assets/
│   ├── scss/
├── public/
│   ├── css/            # скомпилированный CSS
│   ├── js/             
│   ├── uploads/        # изображения статей
│   └── index.php       # точка входа
├── vendor/             # Composer (Smarty)
├── tmp/                # кэш Smarty
├── config/
│   └── db.php
│   └── database.php
├── database/
│   └── seed.php
│   └── schema.sql
├── composer.json
├── package.json
└── docker-compose.yml
└── Dockerfile


## Установка

### 1. Клонирование и установка зависимостей

```bash
# Установка зависимостей через Composer
composer install
```

### 2. Настройка базы данных

1. Создайте базу данных MySQL:
```sql
CREATE DATABASE mvc_blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Импортируйте схему базы данных:
```bash
mysql -u root -p mvc_blog < /var/www/mvc_blog/database/schema.sql
```

Или выполните SQL файл через phpMyAdmin или другой инструмент управления БД.

3. Настройте подключение к базе данных в файле `config/database.php`:
```php
return [
    'host' => 'host.docker.internal',
    'dbname' => 'mvc_blog',
    'user' => 'your_user',
    'pass' => 'your_password',
];
```


### 4. Заполнение тестовыми данными

Запустите сидер для заполнения базы данных тестовыми данными:

```bash
php database/seed.php
```
### В database/seed.php значение host=127.0.0.1, т.к. предполагается, что БД будет не в docker, а на хостинге. Соответственно обращение кобращение к ней из CLI будет по 127.0.0.1
### Само приложение будет на docker, и обращение к БД будет по host.docker.internal . Разработку вёл на wsl2 Ubuntu.

### 5. Права доступа

Убедитесь, что директории имеют правильные права на запись:

```bash
sudo chown 33:33 /var/www/mvc_blog/tmp  # Обычно: uid=33(www-data)
sudo chmod 755 /var/www/mvc_blog/tmp
```
 либо Разрешить запись всем (для разработки):
```bash
chmod 777 /var/www/mvc_blog/tmp
```

### 6. Скомпилировать стили, запустив одну из команд ниже:
```bash
npm run css:build # для production
npm run css:watch # для разработки
```

### 7. Смонтировать образ docker

#### Все команды docker выполняются из папки проекта

##### Запустить контейнер
docker compose up -d

##### Пересобрать и запустить контейнер
sudo docker compose up -d --build

##### Перезапустить контейнер без пересборки:
sudo docker compose down
sudo docker compose up -d

### 8. Открываем проект по адресу localhost:8080