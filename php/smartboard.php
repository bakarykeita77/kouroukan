
<?php 
	try{

		$server = getenv('DB_HOST') ?: 'localhost';
		$login = getenv('DB_USER') ?: 'root';
		$pass = getenv('DB_PASSWORD') ?: '';
		$db = getenv('DB_NAME') ?: 'kouroukan';

		$db = new PDO("mysql:host=$server;dbname=$db;charset=utf8",$login,$pass);
		$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
      /*
		$requete = $db->prepare("SELECT * FROM dictionnaire");
		$requete->execute();
		$resultat = $requete->fetchall(PDO::FETCH_ASSOC);
     */
	}
	catch(PDOException $e){echo 'Echec:' .$e->getMessage();}
?>

<!DOCTYPE html>
<html>
<head>
	<title>smartboard</title>
	<meta charset="utf-8"/>
	<link rel="stylesheet" type="text/css" href="../css/smartboard.css"/>
</head>
<body>

<!-- Dictionnaire -->

    <?php include __DIR__ . "/dictionnaire.php"; ?>
    
	<div id="smartboard">
	    <form method="POST" id="recherche_form">
	        <input type="search" id="recherche_input"/>
	    </form>

		<div id="suggestions">
			<table id="suggestions_noms"></table>
			<table id="suggestions_pronoms"></table>
			<table id="suggestions_verbes"></table>
			<table id="suggestions_prepos"></table>
			<table id="suggestions_preps"></table>
		</div>

	</div>

	<script src="../js/smartboard.js" type="text/javascript"></script>
</body>
</html>