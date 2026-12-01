<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
define('ROOTDIR', dirname(__DIR__) . DIRECTORY_SEPARATOR);
require_once ROOTDIR . 'vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';
$error = [];
try{
    $PDO = getDatabaseConnection();
} catch(Exception $e){
    $error = $e->getMessage();
    echo 'Không thể kết nối đến PostgreSQL,
        kiểm tra lại username/password đến PostgreSQL.<br>';
}