<?php

// データベースの接続情報を読み込む
$config = require __DIR__ . '/private/db-config.php';

// 接続先を指定する
$dsn = 'mysql:host=' . $config['host']
    . ';dbname=' . $config['dbname']
    . ';charset=utf8mb4';

// MySQLに接続する
$pdo = new PDO(
    $dsn,
    $config['user'],
    $config['password'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);