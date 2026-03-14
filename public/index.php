<?php 
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

const DATABASES_DIR_ = __DIR__ . '/../databases/';
const INCLUDES_DIR_ = __DIR__ . '/../includes/';
const ROUTES_DIR_ = __DIR__ . '/../routes/';
const TEMPLETES_DIR_ = __DIR__ . '/../templetes/';

require_once INCLUDES_DIR_ . 'router.php';
require_once INCLUDES_DIR_ . 'database.php';
require_once INCLUDES_DIR_ . 'view.php';

const PUBLIC_ROUTES = ['/', '/login'];

if (in_array(strtolower($_SERVER['REQUEST_URI']), PUBLIC_ROUTES)) {
    dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
    exit;
} elseif (isset($_SESSION['timestamp']) && time() - $_SESSION['timestamp'] < 600) {
    $unix_timestamp = time();
    $_SESSION['timestamp'] = $unix_timestamp;
    dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
} else {
    unset($_SESSION['timestamp']);
    header('Location: /');
    exit;
}