<?php

    $dsn = "mysql:host=localhost;dbname=php_page;charset=utf8mb4";
    $user = "root";
    $pass = "";


    try {
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    } catch (PDOException $e) {
        echo "Chyba DB: " . $e->getMessage();
    }