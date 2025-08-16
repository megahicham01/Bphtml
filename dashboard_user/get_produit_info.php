<?php
include '../config.php';

if (isset($_POST['id_produit'])) {
    $id_produit = mysqli_real_escape_string($connect, $_POST['id_produit']);

    $sql = "SELECT produit.*, users.name AS nom_vendeur, users.tele 
            FROM produit 
            INNER JOIN users ON produit.id_user = users.id_user 
            WHERE produit.id_produit = '$id_produit'";

    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // جلب الصور المرتبطة بالمنتج
        $sql_images = "SELECT id_image, image_destination FROM produit_images WHERE id_produit = '$id_produit' ORDER BY id_image ASC";
        $result_images = mysqli_query($connect, $sql_images);

        $old_images = [];
        while ($row = mysqli_fetch_assoc($result_images)) {
            $old_images[] = [
                'id_image' => $row['id_image'],
                'image_destination' => $row['image_destination']
            ];
        }


        echo json_encode([
            'success' => true,
            'id_produit' => $row['id_produit'],
            'titre' => $row['titre'],
            'description' => $row['description'],
            'prix' => $row['prix'],
            'date_modification' => $row['date_modification'],
            'categorie' => $row['categorie'],
            'type_artisan' => $row['type_artisan'],
            'matiere_premiere' => $row['matiere_premiere'],
            'techniques_de_fabrication' => $row['techniques_de_fabrication'],
            'utilisation_finale' => $row['utilisation_finale'],
            'fonction_Motifs_et_styles' => $row['fonction_Motifs_et_styles'],
            'finitions_fonction_decorative_ou_pratique' => $row['finitions_fonction_decorative_ou_pratique'],
            'temps_prod' => $row['temps_prod'],
            'niveau_tech' => $row['niveau_tech'],
            'savoir_faire' => $row['savoir_faire'],
            'orgn_mater' => $row['orgn_mater'],
            'poids' => $row['poids'],
            'unite_poids' => $row['unite_poids'],
            'longueur' => $row['longueur'],
            'largeur' => $row['largeur'],
            'hauteur' => $row['hauteur'],
            'unite_dimension' => $row['unite_dimension'],
            'ville' => $row['ville'],
            'quantite' => $row['quantite'],
            'unite' => $row['unite'],
            'nom_vendeur' => $row['nom_vendeur'],
            'tele' => $row['tele'],
            'image' => $old_images

        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Produit introuvable']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
}
?>
