<form action="get_produit_info.php" method="POST" class="ps-3">
    <div class="card h-100 image-container mb-3">
        <a href="../boutiqueuser/pageproduit.php?id_produit=<?php echo $row_pr['id_produit']; ?>" target="_blank">
        <div class="card-header ratio ratio-1x1">
            <img src="../dashboard_user/<?php echo $images[1]; ?>" class="card-img-top" alt="<?php echo $row_pr['titre']; ?>">
            <p name="id_produit" class="visually-hidden"><?php echo $row_pr['id_produit'] ?></p> 
        </div>
        </a> 
        <div class="card-body">
            <h5 class="card-title font-size-medium"><?php echo $row_pr['titre'] ?></h5>
            <p class="card-text font-size-medium line-limit"><?php echo $row_pr['description'] ?></p>
        </div>
        <div class="card-footer d-flex justify-content-between py-2 row">
            <p class="fw-bold prix font-size-medium"><?php echo $row_pr['prix'] ?> DH / <?php echo $row_pr['unite']?></p>
            <!-- Button to open modal -->
                <button 
                    type="button" 
                    class="btn btn-contacter font-size-small col-8 mx-auto" 
                    data-id="<?php echo $row_pr['id_produit']; ?>" 
                    data-bs-toggle="modal" 
                    data-bs-target="#exampleModal">
                    Contacter le vendeur
                </button> 
                 
            <p class="fst-italic col-6 d-flex justify-content-start mb-0 mt-3 font-size-very_small px-0">quantité min <?php echo $row_pr['quantite']?> <?php echo $row_pr['unite']?></p>
            <p class="fst-italic col-6 d-flex justify-content-center mb-0 mt-3 font-size-very_small">Publié il y a 
            <?php 
                $date_modification = strtotime($row_pr['date_modification']); // تحويل إلى Timestamp
                $current_time = time(); // الوقت الحالي
                $time_diff = $current_time - $date_modification; // الفرق بالثواني

                    if ($time_diff < 60) {
                    echo $time_diff . ' sec';
                } elseif ($time_diff < 3600) {
                    echo floor($time_diff / 60) . ' min';
                } elseif ($time_diff < 86400) {
                    echo floor($time_diff / 3600) . ' hr';
                } elseif ($time_diff < 604800) { // 7 days
                    echo floor($time_diff / 86400) . ' jr';
                } elseif ($time_diff < 2419200) { // 28 days
                    echo floor($time_diff / 604800) . ' sem';
                } elseif ($time_diff < 29030400) { // 1 year
                    echo floor($time_diff / 2419200) . ' mois';
                } else {
                    echo floor($time_diff / 29030400) . ' an';
                }
            ?>
            
        </div>
    </div>
</form> 