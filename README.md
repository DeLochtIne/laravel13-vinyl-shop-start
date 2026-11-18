# Laravel 13 - Vinyl Shop starter project

- Clone this repository to the folder **C:\Sites_laravel**  
  `$ git clone https://github.com/pverhaert/laravel13-vinyl-shop-start.git vinyl_shop`
- Start and open Laravel Herd
  - Secure the site with https (the site will be available on https://vinyl_shop.test)
- Open the folder **C:\Sites_laravel\vinyl_shop** in PHPStorm
    - Rename the file **.env.example** to **.env**
    - Run the command `composer install` in the terminal
    - Run the command `npm install`
    - Configure PhpStorm (https://itf-webdev.netlify.app/config/laravel#configure-your-development-environment)
    - Run the command `php artisan key:generate`
    - Run the command `php artisan storage:link`
    - Run the command `php artisan migrate` (just enter or type `yes` when asked for creating the SQLite database)
    - Run the command `php artisan dev` to open the project in the browser

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>
