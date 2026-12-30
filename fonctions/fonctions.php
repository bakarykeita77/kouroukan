<?php 
    $server = getenv('DB_HOST') ?: 'localhost';
    $login = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASSWORD') ?: '';
    $db = getenv('DB_NAME') ?: 'kouroukan';

	try{
		$db = new PDO("mysql:host=$server;dbname=$db;charset=utf8",$login,$pass);
		$db -> setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        $db -> setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
    
        function createTables() {
            //$sql_database = "CREATE DATABASE IF NOT EXISTS `kouroukan`";
            $sql_table_users    = "CREATE TABLE IF NOT EXISTS `kouroukan`.`users`(
                `id` INT(255) NOT NULL AUTO_INCREMENT,
                `date` TIMESTAMP NOT NULL CURRENT_TMESTAMP,
                `prenom` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                `nom` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                `naissance` VARCHAR(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                `sexe` VARCHAR(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                `adresse` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                `email` VARCHAR(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                `pass` VARCHAR(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
                PRIMARY KEY (`id`)
             ) ENGINE = MyISAM CHARSET = utf8 COLLATE utf8_general_ci";
            $sql_table_avatar   = "CREATE TABLE IF NOT EXISTS `kouroukan`.`avatar`(
                `id` int(255) not null auto_increment,
                `id_client` int(255) not null,
                `nom` varchar(100) character set utf8 collate utf8_general_ci,
                `taille` varchar(100) character set utf8 collate utf8_general_ci,
                `type` varchar(100) character set utf8 collate utf8_general_ci,
                `image` longblob cahacter set utf8 collate utf8_general_ci,
                primary key (`id`)
             ) engine = myisam charset utf8 collate utf8_general_ci";
            $sql_table_alphabet = "CREATE TABLE IF NOT EXISTS `kouroukan`.`alphabet`( 
                `id` INT(255) NOT NULL AUTO_INCREMENT , 
                `id_client` INT(255) NOT NULL , 
                `niveau` INT(2) NOT NULL , 
                `date` TIMESTAMP NOT NULL , 
                `phase` VARCHAR(25) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `lesson` LONGTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `note` INT(3) NOT NULL , 
                PRIMARY KEY (`id`)
             ) ENGINE = MyISAM CHARSET=utf8 COLLATE utf8_general_ci";
            $sql_table_syllabes = "CREATE TABLE IF NOT EXISTS `kouroukan`.`syllabes`( 
                `id` INT(255) NOT NULL AUTO_INCREMENT , 
                `id_client` INT(255) NOT NULL , 
                `niveau` INT(2) NOT NULL , 
                `date` TIMESTAMP NOT NULL , 
                `phase` VARCHAR(25) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `lesson` LONGTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `note` INT(3) NOT NULL , 
                PRIMARY KEY (`id`)
             ) ENGINE = MyISAM CHARSET=utf8 COLLATE utf8_general_ci";
            $sql_table_tons     = "CREATE TABLE IF NOT EXISTS `kouroukan`.`tons`( 
                `id` INT(255) NOT NULL AUTO_INCREMENT , 
                `id_client` INT(255) NOT NULL , 
                `niveau` INT(2) NOT NULL , 
                `date` TIMESTAMP NOT NULL , 
                `phase` VARCHAR(25) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `lesson` LONGTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `note` INT(3) NOT NULL , 
                PRIMARY KEY (`id`)
             ) ENGINE = MyISAM CHARSET=utf8 COLLATE utf8_general_ci";
            $sql_table_chiffres = "CREATE TABLE IF NOT EXISTS `kouroukan`.`chiffres`( 
                `id` INT(255) NOT NULL AUTO_INCREMENT , 
                `id_client` INT(255) NOT NULL , 
                `niveau` INT(2) NOT NULL , 
                `date` TIMESTAMP NOT NULL , 
                `phase` VARCHAR(25) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `lesson` LONGTEXT CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL , 
                `note` INT(3) NOT NULL , 
                PRIMARY KEY (`id`)
            ) ENGINE = MyISAM CHARSET=utf8 COLLATE utf8_general_ci";

            $sql_table_image1syllabes = "CREATE TABLE IF NOT EXISTS `kouroukan`.`image1syllabes`(
                `id` int(255) not null auto_increment,
                `id_client` int(255) not null,
                `nom` varchar(100) character set utf8 collate utf8_general_ci,
                `taille` int(100) not null,
                `type` varchar(100) character set utf8 collate utf8_general_ci,
                `image` longblob,
                primary key (`id`)
             ) engine = myisam charset = utf8 collate utf8_general_ci";
            $sql_table_image2syllabes = "CREATE TABLE IF NOT EXISTS `kouroukan`.`image2syllabes`(
                `id` int(255) not null auto_increment,
                `id_client` int(255) not null,
                `nom` varchar(100) character set utf8 collate utf8_general_ci,
                `taille` int(100) not null,
                `type` varchar(100) character set utf8 collate utf8_general_ci,
                `image` longblob,
                primary key (`id`)
             ) engine = myisam charset = utf8 collate utf8_general_ci";
            $sql_table_image3syllabes = "CREATE TABLE IF NOT EXISTS `kouroukan`.`image3syllabes`(
                `id` int(255) not null auto_increment,
                `id_client` int(255) not null,
                `nom` varchar(100) character set utf8 collate utf8_general_ci,
                `taille` int(100) not null,
                `type` varchar(100) character set utf8 collate utf8_general_ci,
                `image` longblob,
                primary key (`id`)
             ) engine = myisam charset = utf8 collate utf8_general_ci";
            $sql_table_image4syllabes = "CREATE TABLE IF NOT EXISTS `kouroukan`.`image4syllabes`(
                `id` int(255) not null auto_increment,
                `id_client` int(255) not null,
                `nom` varchar(100) character set utf8 collate utf8_general_ci,
                `taille` int(100) not null,
                `type` varchar(100) character set utf8 collate utf8_general_ci,
                `image` longblob,
                primary key (`id`)
             ) engine = myisam charset = utf8 collate utf8_general_ci";
            $sql_table_images = "CREATE TABLE IF NOT EXISTS `kouroukan`.`images`(
                `id` int(255) not null auto_increment,
                `id_client` int(255) not null,
                `nom` varchar(100) character set utf8 collate utf8_general_ci,
                `taille` int(100) not null,
                `type` varchar(100) character set utf8 collate utf8_general_ci,
                `image` longblob,
                primary key (`id`)
            ) engine = myisam charset = utf8 collate utf8_general_ci";


            $db->exec($sql_table_users);
            $db->exec($sql_table_avatar);
            $db->exec($sql_table_alphabet);
            $db->exec($sql_table_syllabes);
            $db->exec($sql_table_tons);
            $db->exec($sql_table_chiffres);	

			$db->exec($sql_table_image1syllabes);
			$db->exec($sql_table_image2syllabes);
			$db->exec($sql_table_image3syllabes);
			$db->exec($sql_table_image4syllabes);
			$db->exec($sql_table_images);
			
			header("Location: /?username=root&db=kouroukan");
			exit;
        } 
		function addClient($prenom,$nom,$naissance,$sexe,$adresse,$email,$pass) {
			global $db;
			
		 /*
		  Voyons si le mail envoye par l'utilisateur n'est pas deja utilisé.
		  Pour cela, on extrait et place tous les emails déja enregistrés de la base de données dans une variable $emails_table.
		 */
			$requette = $db->prepare("SELECT email FROM users");
			$requette->execute();
			$emails = $requette->fetchAll();
			
			$emails_table = [];
			for($i=0;$i<count($emails);$i++) $emails_table[$i] = $emails[$i]['email'];
	
		 /*
		  On teste la présence de l'email saisi dans la variable $emails_table.
		  Si oui un message s'affiche pour signaler l'utilisateur que cet email est déja utilisé.
		  Si non le processus d'inscription est engagé.
		 */
			if(in_array($_POST['email'],$emails_table) == false) {
			
				$sql = "INSERT INTO users(prenom, nom, naissance, sexe, adresse, email, pass)
						VALUES(:prenom, :nom, :naissance, :sexe, :adresse, :email, :pass)
				";
	
				$requette = $db->prepare($sql);
	
				$requette->bindValue(':prenom',   $prenom,   PDO::PARAM_STR);
				$requette->bindValue(':nom',      $nom,      PDO::PARAM_STR);
				$requette->bindValue(':naissance',$naissance,PDO::PARAM_STR);
				$requette->bindValue(':sexe',     $sexe,     PDO::PARAM_STR);
				$requette->bindValue(':adresse',  $adresse,  PDO::PARAM_STR);
				$requette->bindValue(':email',    $email,    PDO::PARAM_STR);
				$requette->bindValue(':pass',     $pass,     PDO::PARAM_STR);
	
				$utilisateurs =  $requette->execute();
				return $utilisateurs;
			}else{ 
				header("location:".$_SERVER['HTTP_REFERER']);   
			}
		 }
		function getAllClients(){
			global $db;

			$sql = "SELECT * FROM users ORDER BY id DESC LIMIT 12";

			$requette = $db->prepare($sql);
			$requette->execute();
			return $utilisateurs = $requette->fetchAll(PDO::FETCH_ASSOC);
		 }
		function getAllInfo($matiere,$id_client) {
			global $db;
			
			$sql = "SELECT * FROM ".$matiere." WHERE id_client = :id_client";
			
			$requete = $db -> prepare($sql);
			$requete -> bindValue(':id_client', $id_client, PDO::PARAM_INT);
			$requete -> execute();
			$data = $requete-> fetch(PDO::FETCH_ASSOC);
			
			return $data;
		 }
		function getClient($id) {
			$niveau = securiser($niveau);
			$niveau = (int) $niveau;
			global $db;
	
			$sql = "SELECT * FROM users WHERE id=:id";
	
			$requette = $db->prepare($sql);
			$requette->bindValue(':id',$id,PDO::PARAM_INT);
			$requette->execute();
			return $utilisateurs = $requette->fetch(PDO::FETCH_ASSOC);
		 }
		function getEmailsAndPasswords(){
			global $db;

			$sql = "SELECT email, password FROM users";
			$requette = $db->prepare($sql);
			$requette->execute();

			$emailsAndPass = $requette->fetchAll(PDO::FETCH_ASSOC);

			return $emailsAndPass;
		 }
		function modifierClient($id, $prenom, $nom, $naissance, $sexe, $adresse, $email, $password){
			global $db;

			$sql = "UPDATE users SET prenom=:prenom, nom=:nom, naissance=:naissance, sexe=:sexe, adresse=:adresse, email=:email, password=:password WHERE id=:id";

			$requette = $db->prepare($sql);

			$requette->bindValue(':id',       $id,       PDO::PARAM_INT);
			$requette->bindValue(':prenom',   $prenom,   PDO::PARAM_STR);
			$requette->bindValue(':nom',      $nom,      PDO::PARAM_STR);
			$requette->bindValue(':naissance',$naissance,PDO::PARAM_STR);
			$requette->bindValue(':sexe',     $sexe,     PDO::PARAM_STR);
			$requette->bindValue(':adresse',  $adresse,  PDO::PARAM_STR);
			$requette->bindValue(':email',    $email,    PDO::PARAM_STR);
			$requette->bindValue(':password', $password, PDO::PARAM_STR);

			$utilisateurs =  $requette->execute();
			return $utilisateurs;
		 }
		function modifierLesson($id,$matiere,$lesson,$note) {
			global $db;
	
			$sql = "UPDATE ".$matiere." SET lesson=:lesson, note=:note WHERE id=:id";
	
			$requette = $db->prepare($sql);
	
			$requette->bindValue(':id',$id,PDO::PARAM_INT);
			$requette->bindValue(':lesson',$lesson,PDO::PARAM_STR);
			$requette->bindValue(':note',$note,PDO::PARAM_INT);
	
			$matiere_actualisee = $requette->execute();
			return $matiere_actualisee;
		 }
		function nbrEmails(){
			global $db;

			$sql = "SELECT COUNT(email) FROM users";
			$requette = $db->prepare($sql);
			$requette->execute();
			$mails = $requette->fetchAll(PDO::FETCH_ASSOC);
			$nbr_emails = $mails[0]['COUNT(email)'];

			return $nbr_emails;
		 }
		function passCorrespondant($client_email){
			global $db;

			$sql = "SELECT password FROM users WHERE email=:email";
			$requette = $db->prepare($sql);
			$requette->bindValue(':email',$client_email,PDO::PARAM_STR);
			$requette->execute();
			$pass_table= $requette->fetchAll(PDO::FETCH_ASSOC);
			$pass_correspondant = $pass_table[0]['password'];

			return $pass_correspondant;
		 }
		function supprimerClient($id){
			global $db;

			$sql = "DELETE FROM users WHERE id=:id";

			$requette = $db->prepare($sql);
			$requette->bindValue(':id',   $id,   PDO::PARAM_INT);
			$utilisateurs =  $requette->execute();
			return $utilisateurs;
		}
		function archiverLesson($id_client,$matiere,$niveau,$phase,$lesson,$note) {
			global $db;
			
			$sql = "INSERT INTO ".$matiere." (id_client,niveau,phase,lesson,note)
					VALUES (:id_client,:niveau,:phase,:lesson,:note)";
				   
			$requete = $db -> prepare($sql);
			
			$requete -> bindValue(':id_client', $id_client, PDO::PARAM_INT);
			$requete -> bindValue(':niveau',    $niveau,    PDO::PARAM_INT);
			$requete -> bindValue(':phase',     $phase,     PDO::PARAM_STR);
			$requete -> bindValue(':lesson',    $lesson,    PDO::PARAM_STR);
			$requete -> bindValue(':note',      $note,      PDO::PARAM_INT);
			
			$requete -> execute();
			$data = $requete -> fetchAll();
			
			return $data;
		 }
		function archiverNotes($numero, $question, $reponse, $points){
			global $db;

			$sql = "INSERT INTO notes(numero, question, reponse, points) 
					VALUES(:numero, :question, :reponse, :points)";
			$requette = $db -> prepare($sql);

			$requette->bindValue(':numero',  $numero,   PDO::PARAM_STR);
			$requette->bindValue(':question',$question, PDO::PARAM_STR);
			$requette->bindValue(':reponse', $reponse,  PDO::PARAM_STR);
			$requette->bindValue(':points',  $points,   PDO::PARAM_STR);

			$notes = $requette->execute();

			return $notes;
		 }
		function archiverPratique($id_user,$pratique){
		    global $db;

			$sql = "INSERT INTO pratiques(id_user, pratique) 
					VALUES(:id_user, :pratique)";
			$requette = $db -> prepare($sql);

			$requette->bindValue(':id_user',  $id_user,   PDO::PARAM_STR);
			$requette->bindValue(':pratique', $pratique,  PDO::PARAM_STR);

			$pratiques = $requette->execute();

			return $pratiques;
		 }
		function archiverPratiques($id_user,$course,$phase,$pratiques,$point) {
		    global $db;
		    
		    $sql = "INSERT INTO alphabet (id_client,matiere,phase,cour,note)
		            VALUES ($id_user,$course,$phase,$course,$point)";
		}
		function securiser($donnee) {
			$donnee = trim($donnee);
			$donnee = stripslashes($donnee);
			$donnee = strip_tags($donnee);
			
			return $donnee;
		 }
		
		function supprimerLesson($matiere,$id_client) {
			global $db;
	
			$sql = "DELETE FROM ".$matiere." WHERE id_client=:id_client";
	
			$requette = $db->prepare($sql);
			$requette->bindValue(':id_client', $id_client, PDO::PARAM_INT);
			$data =  $requette->execute();
			return $data;
		 }
		function uploadImage($table_name,$id_client,$name,$extension,$taille,$type,$image) {
			global $db;
			
			$sql = "INSERT INTO `{$table_name}`(id_client,nom,extension,taille,type,image) 
					VALUES(:id_client,:nom,:extension,:taille,:type,:image)";
			$requete = $db -> prepare($sql);
			
			$requete -> bindValue(':id_client', $id_client, PDO::PARAM_INT);
			$requete -> bindValue(':nom',       $name,      PDO::PARAM_STR);
			$requete -> bindValue(':extension', $extension, PDO::PARAM_STR);
			$requete -> bindValue(':taille',    $taille,    PDO::PARAM_INT);
			$requete -> bindValue(':type',      $type,      PDO::PARAM_STR);
			$requete -> bindValue(':image',     $image,     PDO::PARAM_STR);
			
			$image_data = $requete -> execute();
			return $image_data;
		 }
	


		
		function dataURI_encode($file) {
		  //argument devant etre un chemin vers le fichier à encoder
		    $mime_type = mime_content_type($file);
		    $file_binary = file_get_contents($file);
		    return 'data:'.$mime_type.';base64,'.base64_encode($file_binary);
		}
	 }
	catch(PDOException $e){
		echo "Echec :".$e -> getMessage();
	 }
 