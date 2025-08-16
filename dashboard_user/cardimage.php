<form action="get_produit_info.php" method="POST" class="ps-3">
    <div class="card h-100 image-container" id="produit-<?php echo $row_pr['id_produit']; ?>">
        
        <a href="../boutiqueuser/pageproduit.php?id_produit=<?php echo $row_pr['id_produit']; ?>" target="_blank">
            <!-- Default dropend button -->
        <div class="card-header ratio ratio-1x1">
            <img src="<?php echo $row_pr['image_destination']; ?>" class="card-img-top" alt="<?php echo $row_pr['titre']; ?>">
            <p name="id_produit" class="visually-hidden"><?php echo $row_pr['id_produit'] ?></p> 
        </div>
        </a> 
        <div class="card-body">
            <h5 class="card-title font-size-very_small "><?php echo $row_pr['titre'] ?></h5>
            <p class="card-text font-size-medium line-limit"><?php echo $row_pr['description'] ?></p>
        </div>
        <div class="card-footer d-flex justify-content-between py-2 row">
            <p class="fw-bold prix font-size-very_small "><?php echo $row_pr['prix'] ?> / <?php echo $row_pr['unite']?></p>
            <p class="fst-italic col-6 d-flex justify-content-start mb-0 mt-3 font-size-very_small px-0">quantité min <?php echo $row_pr['quantite']?> <?php echo $row_pr['unite']?></p>
            <p class="fst-italic col-6 d-flex justify-content-center mb-0 mt-3 font-size-very_small px-0">Publié il y a 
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
        <div class="buttons justify-content-end d-flex mb-2">
            <button 
                type="button" 
                class="btn btn-modifier font-size-medium col-1 mx-auto " 
                data-id="<?php echo $row_pr['id_produit']; ?>" 
                data-bs-toggle="modal" 
                data-bs-target="#editProduitModal<?php echo $row_pr['id_produit']; ?>"
                title="modifiè le produit <?php echo $row_pr['id_produit']; ?>">                          
                    <i class="bi bi-pencil-square text-warning rounded"></i>
            </button> 
            <a href="delet.php?delet=<?php echo $row_pr['id_produit']?>" 
                class="btn btn-supprimer font-size-medium col-1 mx-auto"
                title="supprimer le produit <?php echo $row_pr['id_produit']; ?>"> 
                <i class="bi bi-trash-fill text-danger"></i>
            </a>  <!--svg delete--> 
        </div>
    </div>
</form>