<?php
include ('../config.php');


if(isset($_POST['sifat'])){
    $valeurnav = $_POST['nv'];
    $valeurrefer = $_POST['rfr'];


    $tadkhal="INSERT INTO `admin_tables` (`nav`,`refer`) VALUES ('$valeurnav','$valeurrefer')";


    $natija = mysqli_query($connect,$tadkhal);

    if($natija){ 
        header('location:admin.php'); 
    }
}



// delet data:
$msah = $_GET['delet'];

$delete = mysqli_query($connect, "DELETE  FROM `admin_tables` WHERE id=$msah ");

header('location:admin.php');




// edit data:

// Vérifier si le bouton a été cliqué

if (isset($_POST['editer'])) {
    $id_hidden = $_POST['id_hidden'];

    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM `admin_tables` WHERE `id` = '$id_hidden'");
    $old_data = mysqli_fetch_assoc($result);  // l ikhtilaf hna hwa darouri khasak tjib 
                                            // l9iyam dyal la table li bghiti t editiha hiyach rahum disable
                                            // machi bhal l code l9dim li katmodifi 3adi mn page modification 
                                            // hitach kaykuno able 

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $nom_nav = $_POST['nav_edit'] ?: $old_data['nav'];
    $refer = $_POST['refer_edit'] ?: $old_data['refer'];  // kandiro l9ima l9dima bach ila mabdalnach matmchich khawya


    // Mettre à jour la base de données
    $edit = "UPDATE `admin_tables` SET 
                    `nav` = '$nom_nav',
                    `refer` = '$refer' 
                    WHERE `id` = $id_hidden" ;

    if (mysqli_query($connect, $edit)) {
        header("location:admin.php");
    } else {
        echo "Erreur : " . mysqli_error($connect);
    }
}
?>
?>



