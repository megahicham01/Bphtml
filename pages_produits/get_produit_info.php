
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

        echo json_encode([
            'success' => true,
            'titre' => $row['titre'],
            'prix' => $row['prix'],
            'image' => $row['image'],
            'nom_vendeur' => $row['nom_vendeur'],
            'tele' => $row['tele']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Produit introuvable']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
}
?>
