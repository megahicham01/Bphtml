<?php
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

include '../config.php';

// edit produit:

// Vérifier si le bouton a été cliqué
if (isset($_POST['button_modif'])) {
    $id_hidden = $_POST['id_hidden'];

    // استرجاع بيانات المنتج من قاعدة البيانات
    $result = mysqli_query($connect, "SELECT * FROM produit WHERE id_produit = '$id_hidden'");
    $old_data = mysqli_fetch_assoc($result);

    // تحديث فقط إذا كان الحقل مفعّلاً (تم إرساله)
    $titre_edit       = isset($_POST['titre_edit'])       ? $_POST['titre_edit']       : $old_data['titre'];
    $description_edit = isset($_POST['description_edit']) ? $_POST['description_edit'] : $old_data['description'];
    $prix_edit        = isset($_POST['prix_edit'])        ? $_POST['prix_edit']        : $old_data['prix'];
    $categorie_edit   = isset($_POST['categorie_edit'])   ? $_POST['categorie_edit']   : $old_data['categorie'];
    $ville_edit       = isset($_POST['ville_edit'])       ? $_POST['ville_edit']       : $old_data['ville'];
    $quantite_edit    = isset($_POST['quantite_edit'])    ? $_POST['quantite_edit']    : $old_data['quantite'];

    // الصورة القديمة (تم إرسالها دائمًا كـ input hidden)
    $image_old = $_POST['image_old'];

    // إذا تم رفع صورة جديدة
    if (isset($_FILES['image_edit']) && !empty($_FILES['image_edit']['name'])) {
        $image_des_edit = "uploadImagepr/" . basename($_FILES['image_edit']['name']);
        move_uploaded_file($_FILES['image_edit']['tmp_name'], $image_des_edit);
    } else {
        $image_des_edit = $image_old;
    }

    // تنفيذ التحديث
    $edit = "UPDATE `produit` SET 
                `titre`='$titre_edit', 
                `description`='$description_edit', 
                `prix`='$prix_edit', 
                `image`='$image_des_edit', 
                `categorie`='$categorie_edit',
                `ville`='$ville_edit',
                `quantite`='$quantite_edit'
             WHERE `id_produit`='$id_hidden'";

    if (mysqli_query($connect, $edit)) {
        header("Location: ../admin/products_globale/index.php#produit-" . $id_hidden);
        exit();
    } else {
        echo "Erreur lors de la mise à jour : " . mysqli_error($connect);
    }
}

 

// delete data:

$id_delete = $_GET['delet'];
$result_delete = mysqli_query($connect, "DELETE  FROM `produit` WHERE id_produit='$id_delete'");
if($result_delete){
                    
        header("Location: ../admin/products_globale/index.php#produit-" . $id_hidden);
        
} exit();

?>
