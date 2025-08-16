
// produit variables:

//1 data-count (order)
//3 data-title (title)
//4 data-descr (description)

//2 data-src (image)



// products variables:

//2 alt     (altitude)
//3 h5_title    (title)
//4 p_desc  (description)
//5 p_prix  (price)

//1 src (image) 
<?php

include '../../config.php';

$id_hidden = $_POST['id_hidden'];

$id_delete = $_GET['delet'];
$result_delete = mysqli_query($connect, "DELETE  FROM `register` WHERE id='$id_delete'");
if($result_delete){                 
    header ('location:encour.php');   
}

if(isset($_POST['accept'])){
    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM register WHERE id = '$id_hidden'");
    $old_data = mysqli_fetch_assoc($result);

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $name = $_POST['name_edit'] ?: $old_data['name'];
    $tele = $_POST['tele_edit'] ?: $old_data['tele'];
    $email = $_POST['email_edit'] ?: $old_data['email'];
    $metier = $_POST['metier_edit'] ?: $old_data['metier'];
    $pass = $_POST['pass'];
    date_default_timezone_set('UTC'); 
    $id_user = date("ymdHis");
    $insert = "INSERT INTO `users` (`id_user`,`name`,`tele`, `email`, `pass`, `metier`) 
                    VALUES ('$id_user','$name','$tele', '$email', '$pass', '$metier') ";

    $result_register = mysqli_query($connect, $insert);

    if ($result_register) {
        // Suppression des données de la table "register"
        $delete = "DELETE FROM `register` WHERE id = $id_hidden"; 
        mysqli_query($connect, $delete);

        header('location:encour.php');
    } else {
        echo "error";
    }
}

        

        /*editer in register/encour.php */
// edit data:

// Vérifier si le bouton a été cliqué
if (isset($_POST['editer'])) {

    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM register WHERE id = '$id_hidden'");
    $old_data = mysqli_fetch_assoc($result);

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $name_edit = $_POST['name_edit'] ?: $old_data['name'];
    $tele_edit = $_POST['tele_edit'] ?: $old_data['tele'];
    $email_edit = $_POST['email_edit'] ?: $old_data['email'];
    $metier_edit = $_POST['metier_edit'] ?: $old_data['metier'];

    // Mettre à jour la base de données
    $edit = "UPDATE `register` SET 
                `name`='$name_edit', 
                `tele`='$tele_edit', 
                `email`='$email_edit', 
                `metier`='$metier_edit' 
             WHERE `id`='$id_hidden'";

    if (mysqli_query($connect, $edit)) {
        header("location:encour.php");
    } else {
        echo "Erreur : " . mysqli_error($connect);
    }
}


        /*delete in register/encour.php */
// delete data:



?>









