<?php
// slide variables:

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

include '../../config.php';
$ordre = $_POST['data_count'];
$titre = $_POST['data_title'];
$descr = $_POST['data_descr'];

$image = $_FILES['data_src']['name'];
$img_loc = $_FILES['data_src']['tmp_name'];
$img_name = $_FILES['data_src']['name'];
$img_des = "uploadImage/".$img_name;





// insert data:

if(isset($_POST['ajouter'])){
    $insert = "INSERT INTO `slide`( `ordre`, `titre`, `description`, `image` ) VALUES ('$ordre','$titre','$descr','$img_des')";    
    $result = mysqli_query($connect,$insert);
    
    if($result){
     move_uploaded_file($img_loc,'uploadImage/'.$img_name); 
     header("location:index.php");
    }

}



// delete data:

   $id_delete = $_GET['delet'];
    $result_delete = mysqli_query($connect, "DELETE  FROM `slide` WHERE id='$id_delete'");
    if($result_delete){
                        
        header ('location:index.php');
            
    }

 

// update data:
    // Vérifier si le bouton a été cliqué
if(isset($_POST['button_modif'])){
    $id_hidden = $_POST['id_hidden']; 

    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM slide WHERE id = '$id_hidden'");
    $old_data = mysqli_fetch_assoc($result);

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $ordre_edit = $_POST['ordre_edit'] ?: $old_data['ordre'];
    $titre_edit = $_POST['titre_edit'] ?: $old_data['titre'];
    $descr_edit = $_POST['descr_edit'] ?: $old_data['description'];

 
    // Vérifier si une nouvelle image a été téléchargée
    $image_des_edit = $old_data['image'];
    if (!empty($_FILES['image_edit']['name'])) {
        $image_des_edit = "uploadImage/" . $_FILES['image_edit']['name'];
        move_uploaded_file($_FILES['image_edit']['tmp_name'], $image_des_edit);
    }

        // Mettre à jour la base de données
        $edit = "UPDATE `slide` SET 
        `ordre`='$ordre_edit',
        `titre`='$titre_edit',
        `description`='$descr_edit',
        `image`='$image_des_edit' 
        WHERE `id`='$id_hidden'";
        } 

if (mysqli_query($connect, $edit)) {
header("location:index.php#slide");
} else {
echo "Erreur : " . mysqli_error($connect);
}
?>