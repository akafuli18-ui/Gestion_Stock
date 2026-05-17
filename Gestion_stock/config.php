<?php
session_start();

// Paramètres de connexion MySQL pour XAMPP
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'gestion_stock');
define('DB_USER', 'root');
define('DB_PASS', '');

spl_autoload_register(function ($class) {
    $path = __DIR__ . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR . $class . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});

$db = new Database();
$userModel = new User($db);
$productModel = new Product($db);
$invoiceModel = new Invoice($db, $productModel);
