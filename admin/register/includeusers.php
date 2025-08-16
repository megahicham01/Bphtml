<?php
include '../../config.php';

// edit data:                 kasna nzido les cases lokhrin w l'image w video mn ba3d

// Vérifier si le bouton a été cliqué
if (isset($_POST['editer'])) {
$id_hidden = $_POST['id_hidden'];

// Récupérer l'ancienne valeur de la base de données
$result = mysqli_query($connect, "SELECT * FROM users WHERE id = '$id_hidden'");
$old_data = mysqli_fetch_assoc($result);

// Vérifier chaque champ : Si vide, conserver l'ancienne valeur
$name_edit = $_POST['name_edit'] ?: $old_data['name'];
$tele_edit = $_POST['tele_edit'] ?: $old_data['tele'];
$email_edit = $_POST['email_edit'] ?: $old_data['email'];
$metier_edit = $_POST['metier_edit'] ?: $old_data['metier'];

// Mettre à jour la base de données
$edit = "UPDATE `users` SET 
            `name`='$name_edit', 
            `tele`='$tele_edit', 
            `email`='$email_edit', 
            `metier`='$metier_edit' 
         WHERE `id`='$id_hidden'";

if (mysqli_query($connect, $edit)) {
    header("location:users.php");
} else {
    echo "Erreur : " . mysqli_error($connect);
}
}

// delete data:


$id_delete = $_GET['delet'];
$result_delete = mysqli_query($connect, "DELETE  FROM `users` WHERE id='$id_delete'");
if($result_delete){                 
    header ('location:users.php');   
}

?>