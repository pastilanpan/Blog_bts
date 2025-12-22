<?php
function db() {
    static $pdo;
    if (!$pdo) {
        $dsn = "mysql:host=localhost;dbname=fans_user;charset=utf8mb4";
        $pdo = new PDO($dsn, "root", "", [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
    }
    return $pdo;
}
