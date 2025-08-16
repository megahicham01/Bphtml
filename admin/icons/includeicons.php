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
$secteur = $_POST['data_secteur'];
$href = $_POST['data_href'];

$image = $_FILES['data_src']['name'];
$img_loc = $_FILES['data_src']['tmp_name'];
$img_name = $_FILES['data_src']['name'];
$img_des = "uploadImage/".$img_name;





// insert data:

if(isset($_POST['ajouter'])){
    $insert = "INSERT INTO `icons`(`secteur`,`href`, `image` ) VALUES ('$secteur','$href','$img_des')";    
    $result = mysqli_query($connect,$insert);
    
    if($result){
     move_uploaded_file($img_loc,'uploadImage/'.$img_name); 
     header("location:index.php");
    }

}



// delete data:

   $id_delete = $_GET['delet'];
    $result_delete = mysqli_query($connect, "DELETE  FROM `icons` WHERE id='$id_delete'");
    if($result_delete){
                        
        header ('location:index.php');
            
    }

 

// update data:
    // Vérifier si le bouton a été cliqué
if(isset($_POST['button_modif'])){
    $id_hidden = $_POST['id_hidden']; 

    // Récupérer l'ancienne valeur de la base de données
    $result = mysqli_query($connect, "SELECT * FROM icons WHERE id = '$id_hidden'");
    $old_data = mysqli_fetch_assoc($result);

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $secteur_edit = $_POST['secteur_edit'] ?: $old_data['secteur'];
    $href_edit = $_POST['href_edit'] ?: $old_data['href'];
     
    // Vérifier si une nouvelle image a été téléchargée
    $image_des_edit = $old_data['image'];
    if (!empty($_FILES['image_edit']['name'])) {
        $image_des_edit = "uploadImage/" . $_FILES['image_edit']['name'];
        move_uploaded_file($_FILES['image_edit']['tmp_name'], $image_des_edit);
    }

        // Mettre à jour la base de données
        $edit = "UPDATE `icons` SET 
        `date_modification`=NOW(),
        `secteur`='$secteur_edit',
        `href`='$href_edit',        
        `image`='$image_des_edit' 
        WHERE `id`='$id_hidden'";
        } 

if (mysqli_query($connect, $edit)) {
header("location:index.php#slide");
} else {
echo "Erreur : " . mysqli_error($connect);
}
?>