<?php
    session_start();
    
  /*----------------------------------------------------------------------------------------------
    Connexion à la base de données
  ----------------------------------------------------------------------------------------------*/
        
    require_once __DIR__ . "/../includes/connexionToDB.php";
    global $db;

    $niveau = isset($_POST['niveau']) ? $_POST['niveau'] : null;
    $niveau = (int) $niveau+1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>blog</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

	<link rel = "stylesheet" href = "../css/blog.css"/>
</head>
<body>
            
    <div class="page_head"><?php require __DIR__ . '/../includes/tete-de-page.php'; ?></div>
    <?php require __DIR__ . '/../includes/haut-de-page.php'; ?>
    
    <div id="message_de_bien_venu_au_blog">ߌ ߣߌ߫ ߛߣߍ߫ ߞߊ߬ߙߊ߲߬ߜߍ ߞߐߜߍ ߞߊ߲߬.</div>

    <div class="gros_titre_de_lecture" id="">ߡߐ߰ ߕߐ߮ ߘߏ߫ ߟߎ߫</div>
    <div class="gros_titre_de_lecture" id="">ߓߋߦߊ߲߫ ߕߐ߮ ߘߏ߫ ߟߎ߫</div>
    <div class="gros_titre_de_lecture" id="">ߦߙߌ߫ ߕߐ߮ ߘߏ߫ ߟߎ߫</div>
    <div class="gros_titre_de_lecture" id="">ߛߏ߫ ߕߐ߮ ߘߏ߫ ߟߎ߫</div>
    <div class="gros_titre_de_lecture" id="">ߞߎߡߊߘߋ߲ ߜߘߍ ߘߏ߫ ߟߎ߫</div>
    
</body>
</html>