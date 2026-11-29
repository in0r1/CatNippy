CatNippy is a Vulnerable Catnip shop bulit on php 8.3 and laravel 10 used to present various Web Application Vulnerabilites

The practical part of my engineering diploma.

App built on
```bash
php 8.3.6
composer 2.7.1
npm 9.2.0
mysql 8.0.46-0ubuntu0.24.04.4
```
to make it run
```bash
composer install
npm install
npm run build
#create your onw .env
```
Example Database configuration

```bash
sudo mysql
```
in mysql
```
CREATE DATABASE catnippy;

CREATE USER 'catnippy_user'@'localhost' IDENTIFIED BY 'your_password';

GRANT ALL PRIVILEGES ON *.* TO 'catnippy_user'@'localhost';

FLUSH PRIVILEGES;

EXIT;
```

edit .env
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=database
DB_USERNAME=user
DB_PASSWORD=password123
```
Generate key

```bash
php artisan key:generate
```

Link Storage and seed the database
```bash
php artisan storage:link
php artisan migrate:fresh --seed
```

Run the app (without anything additional just the app)
```bash
php artisan serve
```

for supplychain demo refer to:
https://github.com/in0r1/breeze-vulnerable
(vuln branch idk how to get rid of other branches)
where you need to install it through composer and then replace web.php and few other files from this project to make it all work thogether

![cute cat](/CatNippy/public/images/catnippy.svg)
