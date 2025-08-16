
<?php
include '../config.php'; 

// update data:
    // Vérifier si le bouton a été cliqué
if(isset($_POST['button_modifier_pr'])){
    $id_produit = $_POST['id_produit']; 

    // Récupérer l'ancienne valeur de la base de données
    $result_pr = mysqli_query($connect, "SELECT * FROM produit WHERE id_produit = '$id_produit'");
    $old_data = mysqli_fetch_assoc($result_pr);

    // Vérifier chaque champ : Si vide, conserver l'ancienne valeur
    $edit_titre = $_POST['edit_titre']?: $old_data['titre'];
    $edit_description = $_POST['edit_description'] ?: $old_data['description'];
    $edit_prix = $_POST['edit_prix'] ?: $old_data['prix'];
    $edit_quantite = $_POST['edit_quantite'] ?: $old_data['quantite'];
    $edit_unite = $_POST['edit_unite'] ?: $old_data['unite'];
    $edit_poids = $_POST['edit_poids'] ?: $old_data['poids'];
    $edit_unite_poids = $_POST['edit_unite_poids'] ?: $old_data['unite_poids'];
    $edit_longueur = $_POST['edit_longueur'] ?: $old_data['longueur'];
    $edit_largeur = $_POST['edit_largeur'] ?: $old_data['largeur'];
    $edit_hauteur = $_POST['edit_hauteur'] ?: $old_data['hauteur'];
    $edit_unite_dimension = $_POST['edit_unite_dimention'] ?: $old_data['unite_dimension'];
    $edit_ville = $_POST['edit_ville'] ?: $old_data['ville'];
    $edit_temps_prod = $_POST['edit_temps_prod'] ?: $old_data['temps_prod'];
    $edit_niveau_tech = $_POST['edit_niveau_tech'] ?: $old_data['niveau_tech'];
    $edit_savoir_faire = $_POST['edit_savoir_faire'] ?: $old_data['savoir_faire'];
    $edit_orgn_mater = $_POST['edit_orgn_mater'] ?: $old_data['orgn_mater'];

   
 // القيم الاختيارية
    $edit_categorie = $_POST['edit_categorie'] ?: $old_data['categorie'];
    $edit_type_artisan = $_POST['edit_type_artisan'] ?? '';

    $edit_matiere_premiere = isset($_POST['matiere_premiere']) ? implode(', ', $_POST['matiere_premiere']) : '';
    $edit_techniques = isset($_POST['techniques_de_fabrication']) ? implode(', ', $_POST['techniques_de_fabrication']) : '';
    $edit_utilisation = isset($_POST['utilisation_finale']) ? implode(', ', $_POST['utilisation_finale']) : '';
    $edit_motifs = isset($_POST['fonction_Motifs_et_styles']) ? implode(', ', $_POST['fonction_Motifs_et_styles']) : '';
    $edit_finitions = isset($_POST['finitions_fonction_decorative_ou_pratique']) ? implode(', ', $_POST['finitions_fonction_decorative_ou_pratique']) : '';

 
    // Vérifier si une nouvelle image a été téléchargée   _<?php echo $id_prod;
    $images = []; // مصفوفة لتخزين مسارات الصور المرفوعة أو القديمة

    for ($i = 1; $i <= 4; $i++) {
        $inputName = "image_edit" . $i ;
        $oldImage = $old_data["image_destination"]; // تأكد من أن لديك هذه القيم في $old_data

        if (!empty($_FILES[$inputName]['name'])) {
            $targetPath = "uploadImagepr/" . basename($_FILES[$inputName]['name']);
            if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $targetPath)) {
                $images[$i] = $targetPath; // صورة جديدة تم رفعها
            } else {
                $images[$i] = $oldImage; // في حالة فشل الرفع، نحتفظ بالصورة القديمة
            }
        } 
    }// تحديث بيانات المنتج
$edit = "UPDATE `produit` SET 
    `titre`='$edit_titre',
    `description`='$edit_description',
    `prix`='$edit_prix',
    `date_modification`=NOW(),
    `categorie`='$edit_categorie',
    `type_artisan`='$edit_type_artisan',
    `matiere_premiere`='$edit_matiere_premiere',
    `techniques_de_fabrication`='$edit_techniques',
    `utilisation_finale`='$edit_utilisation',
    `fonction_Motifs_et_styles`='$edit_motifs',
    `finitions_fonction_decorative_ou_pratique`='$edit_finitions',
    `poids`='$edit_poids',
    `unite_poids`='$edit_unite_poids',
    `longueur`='$edit_longueur',
    `largeur`='$edit_largeur',
    `hauteur`='$edit_hauteur',
    `unite_dimension`='$edit_unite_dimension',
    `ville`='$edit_ville',
    `quantite`='$edit_quantite',
    `unite`='$edit_unite',
    `temps_prod`='$edit_temps_prod',
    `niveau_tech`='$edit_niveau_tech',
    `savoir_faire`='$edit_savoir_faire',
    `orgn_mater`='$edit_orgn_mater'
WHERE `id_produit`='$id_produit'";

if (mysqli_query($connect, $edit)) {
    // تحديث الصور بعد نجاح تحديث المنتج
    foreach ($images as $index => $targetPath) {
        $update_image_sql = "UPDATE `produit_images` SET `image_destination`='$targetPath' 
                             WHERE `id_produit`='$id_produit' AND `ordre`=" . ($index);
        mysqli_query($connect, $update_image_sql);
    }
    header("Location: info_products.php#produit-" . $id_produit);
    exit();
} else {
    echo "Erreur : " . mysqli_error($connect);
}
} else {
    echo "Aucune donnée reçue pour la modification.";
}