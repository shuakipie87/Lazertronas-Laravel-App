<?php
error_reporting(E_ALL);
ini_set('display_errors', 'on');
//echo $_SERVER['REQUEST_URI'];
//exit;
//46.249.171.3546.249.171.3546.249.171.35
//if (!isset($_COOKIE["beenet_test"]) and !isset($_GET['data']) and $_SERVER['REQUEST_URI'] != '/cron/reminders' and $_SERVER['REQUEST_URI'] != '//order/callback' and $_SERVER['REQUEST_URI'] != '//gift/callback') {
//    echo 'Atnaujinama.';
//    exit;
//}
/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our application. We just need to utilize it! We'll simply require it
| into the script here so that we don't have to worry about manual
| loading any of our classes later on. It feels great to relax.
|
*/

require __DIR__.'/../bootstrap/autoload.php';

/*
|--------------------------------------------------------------------------
| Turn On The Lights
|--------------------------------------------------------------------------
|
| We need to illuminate PHP development, so let us turn on the lights.
| This bootstraps the framework and gets it ready for use, then it
| will load up this application so that we can run it and send
| the responses back to the browser and delight our users.
|
*/

$app = require_once __DIR__.'/../bootstrap/app.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request
| through the kernel, and send the associated response back to
| the client's browser allowing them to enjoy the creative
| and wonderful application we have prepared for them.
|
*/

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);

/* https://www.templatemonster.com/demo/52603.html
 https://www.templatemonster.com/demo/53490.html
 http://preview.themeforest.net/item/themenum-multipurpose-app-showcase-responsive-wordpress-theme/full_screen_preview/18487388?_ga=2.167815465.946804230.1508409223-1182849523.1508155233
*/
