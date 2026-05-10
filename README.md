#SocialNet

A simple soial network web application.

## Tech Stack
- PHP 8.4
- Mariadb 11.8
- Nginx 1.30
- Linux (Kali)

## Set up Instructions

### 1. Install dependencies
```bash
sudo apt install -y nginx php-fpm php-mysql mariadb-server
sudo systemctl start nginx mariadb php8.4-fpn
```
### 2. Create Database
```bash
sudo cp -r . /var/www/socialnet/
sudo chown -R www-data:www-data /car/www/socialnet/
```

### 3. Copy files to web root
```bash
sudo cp -r . /var/www/socialnet/
sudo chown -R www-data:www-data /var/www/socialnet/

### 4. Configure Nginx
- Set root to `/var/www/socialnet`
- Enable PHP-FPM with socket `/run/php/php8.4-fpm.sock`

## Pages
- Admin: http://localhost/admin/newuser.php
- Sign In: http://localhost/socialnet/signin.php
- Home: http://localhost/socialnet/index.php
- Profile: http://localhost/socialnet/profile.php
- Setting: https://localhost/socialnet.php
- About: http://localhost/socialnet/about.php
- Sign Out: http://localhost/socialnet/signout.php

## Usage
1. Create a user at `/admin/newuser.php`
2. Login at ` /socialnet/signin.php` 
