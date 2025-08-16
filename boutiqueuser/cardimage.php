<form action="../pages_produits/get_produit_info.php" method="POST" class="ps-3">
    <div class="card h-100 image-container mb-3 Autres-produits">
        <a href="../boutiqueuser/pageproduit.php?id_produit=<?php echo $row['id_produit']; ?>" target="_blank">
        <div class="card-header ratio ratio-1x1 ">
            <img src="../dashboard_user/<?php echo $images[1]; ?>" class="card-img-top " alt="<?php echo $row['titre']; ?>">
            <p name="id_produit" class="visually-hidden"><?php echo $row['id_produit'] ?></p> 
        </div>
        </a> 
        <div class="card-body">
            <h5 class="card-title font-size-medium"><?php echo $row['titre'] ?></h5>
        </div>
        <div class="card-footer d-flex justify-content-between py-2 row">
            <p class="fw-bold prix font-size-medium"><?php echo $row['prix'] ?> DH / <?php echo $row['unite']?></p> 
            <p class="fst-italic col-6 d-flex justify-content-start mb-0 mt-3 font-size-very_small px-0">quantité min <?php echo $row['quantite']?> <?php echo $row['unite']?></p>            
        </div>
    </div>
</form> 