
<?php
include '../config.php';

$id_delete = $_GET['delet'];

// Supprimer les images liées
mysqli_query($connect, "DELETE FROM `produit_images` WHERE `id_produit`='$id_delete'");

// Supprimer le produit
$result_delete = mysqli_query($connect, "DELETE FROM `produit` WHERE `id_produit`='$id_delete'");

if ($result_delete) {
    header("Location: info_products.php#produit-" . ($id_delete - 1));
    exit();
} else {
    echo "Erreur lors de la suppression du produit : " . mysqli_error($connect);
}
?>








