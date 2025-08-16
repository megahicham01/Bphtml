<div class="card h-100 image-container">
    <div class="card-header ratio ratio-1x1">
        <img src="admin/products_globale/<?php echo $row_pr['image'] ?>" class="card-img-top" alt="<?php echo $row['titre'] ?>">
    </div>
    <div class="card-body">
        <h5 class="card-title font-size-medium"><?php echo $row_pr['titre'] ?></h5>
        <p class="card-text font-size-medium"><?php echo $row_pr['description'] ?></p>
    </div>
    <div class="card-footer d-flex justify-content-between py-2 row">
        <p class="fw-bold col-5 prix font-size-medium"><?php echo $row_pr['prix'] ?></p>
        <input type="submit" class="btn button_contacter_v col-7 font-size-small" value="Contacter le vendeur">
        <p class="fst-italic col-6 d-flex justify-content-start mb-0 mt-3 font-size-very_small">quantité min <?php echo $row_pr['quantite']?></p>
        <p class="fst-italic col-6 d-flex justify-content-Center mb-0 mt-3 font-size-very_small">Publié il y a 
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