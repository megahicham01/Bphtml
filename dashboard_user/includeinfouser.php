<?php
include '../config.php';
session_start();
// Vérifier si le bouton a été cliqué
if (isset($_POST['editer_pers'])) {
    $id_hidden = $_POST['id_hidden'];
    $id_user = $_POST['id_user'];

    // Vérifier si l'ID est valide
    if (empty($id_hidden)) {
        die("Erreur : ID utilisateur manquant.");
    }

    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM users WHERE id_user = '$id_user'");

    if (!$result) {
        die("Erreur SQL : " . mysqli_error($connect));
    }

    $old_data = mysqli_fetch_assoc($result);

    if (!$old_data) {
        die("Erreur : Utilisateur non trouvé.");
    }

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    
    $name = !empty($_POST['name']) ? $_POST['name'] : $old_data['name'];
    $tele = !empty($_POST['tele']) ? $_POST['tele'] : $old_data['tele'];
    $email = !empty($_POST['email']) ? $_POST['email'] : $old_data['email'];
    $pass = !empty($_POST['pass']) ? $_POST['pass'] : $old_data['pass'];
    $metier = !empty($_POST['metier']) ? $_POST['metier'] : $old_data['metier'];
    $adresse = !empty($_POST['adresse']) ? $_POST['adresse'] : $old_data['adresse'];
    $ville = !empty($_POST['ville']) ? $_POST['ville'] : $old_data['ville'];
    

    // Gestion de l'image
    $image_des = $old_data['image']; // Conserver l'ancienne image si pas de nouvelle
    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_loc = $_FILES['image']['tmp_name'];
        $image_des = "uploadImageuser/" . $image_name;
        move_uploaded_file($image_loc, $image_des);
    }

    // Mise à jour de la base de données
    $edit = "UPDATE `users` SET 
                `name`='$name', 
                `tele`='$tele', 
                `email`='$email', 
                `pass`='$pass',
                `metier`='$metier',
                `image`='$image_des',
                `adresse`='$adresse',
                `ville`='$ville'
            WHERE `id_user`='$id_user'";

    $resultat = mysqli_query($connect,$edit);

    if($resultat){

        $row = mysqli_fetch_array($resultat);

    
        // Mise à jour immédiate de la session avec les nouvelles données
        $_SESSION['name'] = $name;
        $_SESSION['tele'] = $tele;
        $_SESSION['email'] = $email;
        $_SESSION['metier'] = $metier;
        $_SESSION['adresse'] = $adresse;
        $_SESSION['ville'] = $ville;

        $_SESSION['image'] = $image_des;

        // Rediriger vers info_pers.php
        header("location:info_pers.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connect);
    }
}

// page info_supp.php -----------------------------------------------------------------------------------
if (isset($_POST['editer_supp'])) {
    $id_hidden = $_POST['id_hidden'];
    $id_user = $_POST['id_user'];

    // Vérifier si l'ID est valide
    if (empty($id_hidden)) {
        die("Erreur : ID utilisateur manquant.");
    }

    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM users WHERE id_user = '$id_user'");

    if (!$result) {
        die("Erreur SQL : " . mysqli_error($connect));
    }

    $old_data = mysqli_fetch_assoc($result);

    if (!$old_data) {
        die("Erreur : Utilisateur non trouvé.");
    }

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $maitre = !empty($_POST['maitre']) ? $_POST['maitre'] : $old_data['maitre'];
    $description = !empty($_POST['description']) ? $_POST['description'] : $old_data['description'];

    // Gestion de la vidéo
    $video_des = $old_data['video']; // Conserver l'ancienne vidéo si pas de nouvelle
    if (!empty($_FILES['video']['name'])) {
        $video_name = $_FILES['video']['name'];
        $video_loc = $_FILES['video']['tmp_name'];
        $video_des = "uploadVideo/" . $video_name;
        move_uploaded_file($video_loc, $video_des);
    }

   

    // Mise à jour de la base de données
    $edit = "UPDATE `users` SET 
                `maitre`='$maitre',
                `description`='$description',
                `video`='$video_des'
            WHERE `id_user`='$id_user'";

    $resultat = mysqli_query($connect,$edit);

    if($resultat){

        $row = mysqli_fetch_array($resultat);

    
        // Mise à jour immédiate de la session avec les nouvelles données
        
        $_SESSION['maitre'] = $maitre;
        $_SESSION['description'] = $description;
        $_SESSION['video'] = $video_des;

        // Rediriger vers info_pers.php
        header("location:info_supp.php");
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connect);
    }
}


?>
