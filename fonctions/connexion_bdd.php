<?php

	$server = getenv('DB_HOST') ?: 'localhost';
	$login = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASSWORD') ?: '';
	$db = getenv('DB_NAME') ?: 'kouroukan';

	try
	{
		$bd= new PDO("mysql:host=$server;dbname=$db; charset=utf8",$login,$pass);
		$bd->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
	}
	catch(PDOException $e){echo'Erreur :'.$e->getMessage();}


?>
