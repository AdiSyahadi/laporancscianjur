<?php

/**
 * index.php untuk SHARED HOSTING
 * 
 * INSTRUKSI DEPLOY:
 * 1. Upload seluruh folder Laravel ke server (contoh: /home/username/laravel4/)
 *    JANGAN upload ke dalam public_html
 * 2. Salin file INI ke public_html/index.php
 * 3. Salin public/.htaccess ke public_html/.htaccess
 * 4. Sesuaikan path di bawah ini dengan lokasi upload Laravel Anda
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// ===================================================
// SESUAIKAN PATH INI dengan lokasi folder Laravel Anda
// Contoh jika upload ke /home/username/laravel4/
// maka: /home/username/laravel4
// ===================================================
$laravelPath = dirname(__DIR__) . '/laravel4';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $laravelPath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $laravelPath . '/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
(require_once $laravelPath . '/bootstrap/app.php')
    ->handleRequest(Request::capture());
