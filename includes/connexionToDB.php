<?php

    $server = getenv('DB_HOST') ?: 'localhost';
    $dbname = getenv('DB_NAME') ?: 'kouroukan';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASSWORD') ?: '';

    try{
        $db = new PDO("mysql:host=$server;dbname=$dbname;charset=utf8",$user,$pass);
        $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
    catch(PDOException $e){
        echo("Echec: ".$e->getMessage());
    }