<?php

    $dsn = "mysql:host=localhost;dbname=record_store";
    $username = "root";
    $password = "";

    try{
    $db = new PDO($dsn, $username, $password, [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        // echo("connected from db.php");
    } catch (PDOException $e)
    {
        $error_message = $e->getMessage();
        echo("<p>Error message: $error_message");
    }

?>