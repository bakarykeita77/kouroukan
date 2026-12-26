<?php
    session_start();
    
    $id_client = isset($_SESSION["id_client"])? $_SESSION["id_client"]:'';
    if($id_client){
        if($_SESSION["id_client"]){
            
            include __DIR__ . '/../includes/connexionToDB.php';
            global $db; 
            
            if(!empty($_FILES['image']['tmp_name'])){
                
                $nom = $_FILES['image']['name'];
                $taille = $_FILES['image']['size'];
                $type = $_FILES['image']['type'];
                $image = file_get_contents($_FILES['image']['tmp_name']);
                
                $requette = $db->prepare("INSERT INTO avatar(id_client,nom,taille,type,image) VALUES(:id_client,:nom,:taille,:type,:image)");
                
                $requette->bindValue(':id_client',$id_client,PDO::PARAM_INT);
                $requette->bindValue(':nom',$nom,PDO::PARAM_STR);
                $requette->bindValue(':taille',$taille,PDO::PARAM_INT);
                $requette->bindValue(':type',$type,PDO::PARAM_STR);
                $requette->bindValue(':image',$image,PDO::PARAM_STR);
                
                $requette->execute();
                header("location:accueil.php");
            }else{
                echo('Selectionner une image');
            }
        }
    }else {
        header("location:connexion.php?error=no_conncted_to_change_avatar");
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>avatar</title>
        <meta charset="UTF-8">
    </head>
    <body>
        <div align='center' style="position:absolute; left:50%; top:50%; transform:translateX(-50%)">
        <form method="POST" enctype="multipart/form-data">
            <input type="file" name="image" id="avatar_image"><br><br>
            <input type="submit" name="submit" id="avatar_submit" value="Envoi l'image">
        </form>
        </div>
    </body>
</html>