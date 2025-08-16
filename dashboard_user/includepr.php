
<?php
include '../config.php';



// قراءة البيانات من النموذج
$id_user = $_POST['id_user'];
$titre = $_POST['input_titre'];
$description = $_POST['input_description'];
$prix = $_POST['input_prix'];
$quantite = $_POST['input_quantite'];
$unite = $_POST['input_unite'];
$poids = $_POST['input_poids'];
$unite_poids = $_POST['input_unite_poids'];
$longueur = $_POST['input_longueur'];
$largeur = $_POST['input_largeur'];
$hauteur = $_POST['input_hauteur'];
$unite_dimension = $_POST['input_unite_dimention'];
$ville = $_POST['input_ville'];
// قراءة البيانات الإضافية
$niveau_tech = $_POST['input_niveau_tech'];
$temps_prod = $_POST['input_temps_prod'];
$savoir_faire = $_POST['input_savoir_faire'];
$orgn_mater = $_POST['input_orgn_mater'];


$categorie = $_POST['input_categorie'];
$type_artisan = $_POST['type_artisan'] ?? '';

$matiere_premiere = isset($_POST['matiere_premiere']) ? implode(', ', $_POST['matiere_premiere']) : '';
$techniques = isset($_POST['techniques_de_fabrication']) ? implode(', ', $_POST['techniques_de_fabrication']) : '';
$utilisation = isset($_POST['utilisation_finale']) ? implode(', ', $_POST['utilisation_finale']) : '';
$motifs = isset($_POST['fonction_Motifs_et_styles']) ? implode(', ', $_POST['fonction_Motifs_et_styles']) : '';
$finitions = isset($_POST['finitions_fonction_decorative_ou_pratique']) ? implode(', ', $_POST['finitions_fonction_decorative_ou_pratique']) : '';

if (isset($_POST['button_ajouter'])) {

    // 1. إدخال المنتج
    $insert = "INSERT INTO `produit` (`id_user`, `titre`, `description`, `prix`, `date_modification`,
     `categorie`, `type_artisan`, `matiere_premiere`, `techniques_de_fabrication`, 
     `utilisation_finale`, `fonction_Motifs_et_styles`, `finitions_fonction_decorative_ou_pratique`, 
     `niveau_tech`, `temps_prod`, `savoir_faire`, `orgn_mater`,     
     `poids`, `unite_poids`, `longueur`, `largeur`, `hauteur`, `unite_dimension`, 
     `ville`, `quantite`, `unite`) 
    VALUES (
        '$id_user', '$titre', '$description', '$prix', NOW(),
        '$categorie', '$type_artisan', '$matiere_premiere', '$techniques',
        '$utilisation', '$motifs', '$finitions',
        '$niveau_tech', '$temps_prod', '$savoir_faire', '$orgn_mater',
        '$poids', '$unite_poids', '$longueur', '$largeur', '$hauteur', '$unite_dimension', 
        '$ville', '$quantite', '$unite')";

    mysqli_query($connect, $insert);

    // 2. جلب id المنتج الجديد
    $id_produit = mysqli_insert_id($connect);
    // 3. معالجة الصور
    // مصفوفة أسماء حقول الصور
    $images = [
    ['field' => 'input_image1', 'ordre' => 1],
    ['field' => 'input_image2', 'ordre' => 2],
    ['field' => 'input_image3', 'ordre' => 3],
    ['field' => 'input_image4', 'ordre' => 4],
    ];

    foreach ($images as $img) {
        $field_name = $img['field'];
        $ordre = $img['ordre'];

        if (!empty($_FILES[$field_name]['name'])) {
            $image_name = $_FILES[$field_name]['name'];
            $image_tmp = $_FILES[$field_name]['tmp_name'];
            $image_dest = "uploadImagepr/" . time() . "_" . basename($image_name);

            // رفع الصورة إلى مجلد الرفع
            move_uploaded_file($image_tmp, $image_dest);

            // إدخال بيانات الصورة في جدول produit_images
            $insert_image = "INSERT INTO `produit_images` (`id_produit`, `image_destination`, `ordre`) 
                            VALUES ('$id_produit', '$image_dest', '$ordre')";
            mysqli_query($connect, $insert_image);
        }
    }
        header("Location: info_products.php#produit-" . $id_produit);
        exit();
}

?>







