<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

require_once __DIR__.'/../app/config.php';
require_once __DIR__.'/../app/Database.php';
require_once __DIR__.'/../app/helpers.php';
require_once __DIR__.'/../app/Auth.php';
require_once __DIR__.'/../app/Module.php';
require_once __DIR__.'/../app/Router.php';

$router = new Router();
$GLOBALS['__router__']=$router;

require_once __DIR__.'/../routes.php';

$router->dispatch();
