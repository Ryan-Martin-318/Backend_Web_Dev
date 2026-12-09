<?php
    $dsn = 'mysql:host=localhost;dbname=event_planner';
    $username = 'root';
    $password = '';
    try {
        $db = new PDO($dsn, $username, $password, [
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    } catch (PDOException $e) {
        $error = $e->getMessage();
        echo "Database connection error: $error";
        exit;
    }