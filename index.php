<?php
// index.php — Front Controller MVC
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('ROOT_PATH', __DIR__);

session_start();

// Config & Core
require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/app/Core/Database.php';
require_once ROOT_PATH . '/app/Core/Model.php';
require_once ROOT_PATH . '/app/Core/Controller.php';
require_once ROOT_PATH . '/app/Core/Router.php';

// Récupérer la page et l'action depuis l'URL
$page   = isset($_GET['page'])   ? $_GET['page']   : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Sécurisation basique des paramètres
$page   = preg_replace('/[^a-zA-Z0-9_\/]/', '', $page);
$action = preg_replace('/[^a-zA-Z0-9_]/', '', $action);

// Dispatcher
$router = new Router();
$router->dispatch($page, $action);
