<?php
date_default_timezone_set('America/Sao_Paulo');

define('DB_HOST','localhost');
define('DB_NAME','sigaa');
define('DB_USER','root');
define('DB_PASS',''); // ajuste sua senha

if (session_status() === PHP_SESSION_NONE) session_start();

try {
  $pdo = new PDO(
    "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
    DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
  );
} catch (Throwable $e) {
  die("Erro ao conectar no banco: ".$e->getMessage());
}

function base_url() {
  $proto = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
  return $proto.'://'.$host.$dir;
}
