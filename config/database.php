<?php
// Edit these values (or set environment variables). NEVER commit real passwords.
define('BASE_URL', getenv('CC_BASE_URL') ?: '/CampusConnect');
$cfg = ['host'=>getenv('DB_HOST')?:'localhost','name'=>getenv('DB_NAME')?:'campusconnect',
        'user'=>getenv('DB_USER')?:'root','pass'=>getenv('DB_PASS')?:''];
try {
    $pdo = new PDO("mysql:host={$cfg['host']};dbname={$cfg['name']};charset=utf8mb4", $cfg['user'], $cfg['pass'],
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]);
} catch (PDOException $e) { http_response_code(500); exit('Database connection failed. Check config/database.php'); }
