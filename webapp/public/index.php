<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH',  BASE_PATH . '/app');

require_once BASE_PATH . '/vendor/autoload.php';
require_once APP_PATH . '/helpers/SessionHelper.php';

use App\Core\Router;

session_start();

$router = new Router();

// Auth routes
$router->get('/login',    'AuthController@showLogin');
$router->post('/login',   'AuthController@login');
$router->get('/register', 'AuthController@showRegister');
$router->post('/register','AuthController@register');
$router->get('/verify',   'AuthController@verify');
$router->get('/logout',   'AuthController@logout');

// Item CRUD (protected)
$router->get('/',         'ItemController@index');
$router->get('/items',    'ItemController@index');
$router->get('/items/create',  'ItemController@create');
$router->post('/items',        'ItemController@store');
$router->get('/items/edit',    'ItemController@edit');
$router->post('/items/update', 'ItemController@update');
$router->post('/items/delete', 'ItemController@destroy');

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
