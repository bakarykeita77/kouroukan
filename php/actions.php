<?php
    session_start();
    
  /*----------------------------------------------------------------------------------------------
    Connexion à la base de données
  ----------------------------------------------------------------------------------------------*/
    require_once __DIR__ . "/../includes/connexionToDB.php";
    global $db;
    
  /*----------------------------------------------------------------------------------------------
    Reception des données réçues.
  ----------------------------------------------------------------------------------------------*/
    $id                 = isset($_POST['id'])                 ? $_POST['id']                                    : null;
    $id_client          = isset($_POST['id_client'])          ? $_POST['id_client']                             : null;
    $phase_lesson       = isset($_POST['phase_lesson'])       ? $_POST['phase_lesson']                          : null;
    
    $prenom             = isset($_POST['prenom'])             ? $_POST['prenom']                                : null;
    $nom                = isset($_POST['nom'])                ? $_POST['nom']                                   : null;
    $naissance          = isset($_POST['naissance'])          ? $_POST['naissance']                             : null;
    $sexe               = isset($_POST['sexe'])               ? $_POST['sexe']                                  : null;
    $adresse            = isset($_POST['adresse'])            ? $_POST['adresse']                               : null;
    $email              = isset($_POST['email'])              ? $_POST['email']                                 : null;
    $pass               = isset($_POST['pass'])               ? $_POST['pass']                                  : null;
    
    $matiere            = isset($_POST['matiere'])            ? $_POST['matiere']                               : null;
    $niveau             = isset($_POST['niveau'])             ? $_POST['niveau']                                : null;
    $phase              = isset($_POST['phase'])              ? $_POST['phase']                                 : null;
    $lesson             = isset($_POST['lesson'])             ? $_POST['lesson']                                : null;
    $note               = isset($_POST['note'])               ? $_POST['note']                                  : null;
    $action             = isset($_POST['action'])             ? $_POST['action']                                : null;

    $syllabes_categorie = isset($_POST['syllabes_categorie']) ? $_POST['syllabes_categorie']                    : null;
    $image_name         = isset($_FILES['image']['name'])     ? $_FILES['image']['name']                        : null;
    $taille             = isset($_FILES['image']['size'])     ? $_FILES['image']['size']                        : null;
    $type               = isset($_FILES['image']['type'])     ? $_FILES['image']['type']                        : null;
    $image              = isset($_FILES['image']['tmp_name']) ? file_get_contents($_FILES['image']['tmp_name']) : null;
   
  /*----------------------------------------------------------------------------------------------
    Sécurisation des données réçues.
  ----------------------------------------------------------------------------------------------*/
    $id_client = securiser($id_client);
    $phase_lesson = securiser($phase_lesson);
    $id_client = (int) $id_client;
    $phase_lesson = (int) $phase_lesson;
    
    $prenom = securiser($prenom);
    $nom = securiser($nom);
    $naissance = securiser($naissance);
    $sexe = securiser($sexe);
    $adresse = securiser($adresse);
    $email = securiser($email);
    $pass = securiser($pass);
           
    $matiere = securiser($matiere);
    $niveau = securiser($niveau);
    $niveau = (int) $niveau;
    $phase = securiser($phase);
    $lesson = securiser($lesson);
    $note = securiser($note);
    $not = (int) $note;
    $action = securiser($action);

    $syllabes_categorie = securiser($syllabes_categorie);
    $image_name = securiser($image_name);
    $name = explode('.',$image_name)[0];
   // $extension = explode('.',$image_name)[1];
    $taille = securiser($taille);
    $taille = (int) $taille;
    $type = securiser($type);

    $table_name = $syllabes_categorie;

  /*----------------------------------------------------------------------------------------------
    Gestion des données dans la base de données.
  ----------------------------------------------------------------------------------------------*/
    if($matiere != '' && $id_client != '' && $niveau == '' && $phase == '' && $lesson == '' && $note == '') getAllInfo($matiere,$id_client);
    if($matiere != '' && $id_client != '' && $niveau != '' && $phase != '' && $lesson != '' && $note != '') archiverLesson($id_client,$matiere,$niveau,$phase,$lesson,$note);     
    if($matiere != '' && $id != '' && $lesson != '' && $note != '' && $action != '') {
		if($action == 'modifier_matiere_en_cours') modifierLesson($id,$matiere,$lesson,$note); 
	}        
    if($prenom != '' && $nom != '' && $naissance != '' && $sexe != '' && $adresse != '' && $email != '' && $pass != '') addClient($prenom,$nom,$naissance,$sexe,$adresse,$email,$pass);       
    if($id_client != '' && $prenom != '' && $nom != '' && $naissance != '' && $sexe != '' && $adresse != '' && $email != '' && $pass != '') modifierClient($id_client,$prenom,$nom,$naissance,$sexe,$adresse,$email,$pass);           
    if($id_client != '') getClient($id_client);       
    if($name != null && $extension != null && $taille != null && $type != null && $image != null && $table_name != null)  uploadImage($table_name,$id_client,$name,$extension,$taille,$type,$image);       
    if($matiere != '' && $id_client != '' && $action != '') {
		if($action == 'supprimer_matiere_en_cours') supprimerLesson($matiere,$id_client);
	}

	
  /* Après récupération des données reçues, la requette correspondante est éxécutée et la redirection est faite immediatement sur la page de provenance*/
	header("location: ".$_SERVER['HTTP_REFERER']);
	/*
	echo "<script>
	        alert('Brav0! Action accomplie.');
			let r = document.referrer;
		</script>";
	*/

  /*----------------------------------------------------------------------------------------------
    Les fonctions.
  ----------------------------------------------------------------------------------------------*/

?>