<?php
include '../config.php';
if (isset($_GET['id_produit'])) {
    $id_produit = $_GET['id_produit'];
        // جلب بيانات المنتج + بيانات البائع
    $sql = "SELECT 
            produit.id_produit, produit.titre, produit.description, produit.prix, produit.date_modification, produit.categorie, produit.type_artisan, produit.matiere_premiere, produit.techniques_de_fabrication, produit.utilisation_finale, produit.fonction_Motifs_et_styles, produit.finitions_fonction_decorative_ou_pratique, produit.temps_prod, produit.niveau_tech, produit.savoir_faire, produit.orgn_mater, produit.poids, produit.unite_poids, produit.longueur, produit.largeur, produit.hauteur, produit.unite_dimension, produit.ville, produit.quantite, produit.unite,
            users.name AS nom_vendeur, users.tele, users.email, users.metier, users.image, users.adresse AS adresse_vendeur, users.ville AS ville_vendeur, users.maitre
        FROM produit
        INNER JOIN users ON produit.id_user = users.id_user
        WHERE produit.id_produit = '$id_produit'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_assoc($result);

    // جلب جميع صور المنتج المرتبطة به (مرتبة بحيث is_main = 1 تأتي أولاً)
    $sql_images = "SELECT image_destination FROM produit_images WHERE id_produit = '$id_produit'";
    $images_result = mysqli_query($connect, $sql_images);
    $images = [];
    while ($img_row = mysqli_fetch_assoc($images_result)) {
        $images[] = $img_row['image_destination'];
    }
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $row['titre']; ?></title>
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="logo/SoukArtisan.png" type="image/x-jpg">

</head>
<body>
<section class="position-relative section-produit">

    <?php include "nav_no_search.php"; ?>

    <div class=" ms-3 mt-5 position-fixed"> <!-- contact vendeur -->
        <ul class="list-group d-grid gap-3">
            <li class="list-group-item rounded-pill bg-light"><a href="tel:<?php echo $row['tele']; ?>"><i class="bi bi-telephone-forward rounded" style="font-size: 2rem;"></i></a></li>
            <li class="list-group-item rounded-pill bg-light"><a href="https://wa.me/<?php echo $row['tele']; ?>"><i class="bi bi-whatsapp text-success rounded" style="font-size: 2rem;"></i></a></li>
            <li class="list-group-item rounded-pill bg-light"><a href="boutique.php?id_user=<?php echo $row['id_user']; ?>"><i class="bi bi-shop text-info rounded" style="font-size: 2rem;"></i></a></li>
            <li class="list-group-item rounded-pill bg-light"><a href="mailto:<?php echo $row['email']; ?>"><i class="bi bi-envelope-at text-danger rounded" style="font-size: 2rem;"></i></a></li>
        </ul>
    </div>   
    <section class="container">  <!-- container start -->
        <section class="container produit row mt-5 mx-auto d-flex justify-content-between align-items-start">
            <div class="col-5">
                <!-- Carousel صور المنتج -->
                <div id="carouselProduit" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                            foreach ($images as $index => $img_path):
                        ?>
                        <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>  ratio ratio-1x1" >
                            <img src="../dashboard_user/<?php echo $img_path; ?>" class="d-block w-100 rounded" alt="Image produit">
                        </div>
                            <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev button-carouselProduit" type="button" data-bs-target="#carouselProduit" data-bs-slide="prev">
                        <span class="fw-bold fs-2" aria-hidden="true"><i class="bi bi-chevron-double-left"></i></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next button-carouselProduit" type="button" data-bs-target="#carouselProduit" data-bs-slide="next">
                        <span class="fw-bold fs-2" aria-hidden="true"><i class="bi bi-chevron-double-right"></i></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                </div>
            </div>      
            <div class="col-7 mx-auto d-flex justify-content-between align-items-start row">
                <div class="col-12">
                    <p class="fw-bold text-success" id="prix"><?php echo $row['prix'] . " DH/ " . $row['unite'] ."  "; ?> <var>(Commande min <?php echo $row['quantite'] . " " . $row['unite']; ?> )</var> </p>
                    <h5 id="titre"><?php echo $row['titre']; ?></h5>
                    <p  class="font-size-medium description" id="description"><?php echo $row['description']; ?></p>
                </div>
                <table class="table table-striped table-hover align-middle ">
                    <thead class="table-light">
                        <tr>
                            <th  class="font-size-medium" scope="col">Caractères</th>
                            <th  class="font-size-medium" scope="col">Détails du produit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-leaf"></i> Matière première</td>
                            <td class="font-size-very_small"><?php echo $row['matiere_premiere']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-hammer"></i> Techniques de fabrication</td>
                            <td class="font-size-very_small"><?php echo $row['techniques_de_fabrication']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-cogs"></i> Utilisation finale</td>
                            <td class="font-size-very_small"><?php echo $row['utilisation_finale']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-paintbrush"></i> Fonction, Motifs et styles</td>
                            <td class="font-size-very_small"><?php echo $row['fonction_Motifs_et_styles']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-scissors"></i> Finitions, fonction décorative ou pratique</td>
                            <td class="font-size-very_small"><?php echo $row['finitions_fonction_decorative_ou_pratique']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-clock"></i> Temps de production</td>
                            <td class="font-size-very_small"><?php echo $row['temps_prod']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-screwdriver-wrench"></i> Niveau de technicité</td>
                            <td class="font-size-very_small"><?php echo $row['niveau_tech']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-book-open"></i> Transmission du savoir-faire</td>
                            <td class="font-size-very_small"><?php echo $row['savoir_faire']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-box"></i> Origine des matériaux</td>
                            <td class="font-size-very_small"><?php echo $row['orgn_mater']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-ruler-combined"></i> Dimensions</td>
                            <td class="font-size-very_small">largeur : <?php echo $row['largeur']; ?> <?php echo $row['unite_dimension']; ?> | longueur : <?php echo $row['longueur']; ?> <?php echo $row['unite_dimension']; ?> | hauteur : <?php echo $row['hauteur']; ?> <?php echo $row['unite_dimension']; ?></td>
                        </tr>
                        <tr>
                            <td class="font-size-very_small fw-bold"><i class="fa-solid fa-weight-scale"></i> Poids / Volume</td>
                            <td class="font-size-very_small"><?php echo $row['poids']; ?> <?php echo $row['unite_poids']; ?></td>
                        </tr>
                    </tbody>
                    </table>


            </div>
        </section>
        <section class="container vendeur row mx-auto d-flex justify-content-center align-items-start">
            <div class="left col-7 w-75">
                <h3 id="nom_vendeur" class="radley-regular">El Maalame <var><?php echo $row['nom_vendeur']; ?></var></h3>
                <p id="adresse_vendeur" class="radley-regular"><?php echo $row['adresse_vendeur']; ?></p>
            </div>
        </section>
        <div class="container alerte-wrapper w-75">
            <div class="container alerte">
                <p class="">Pour votre sécurité, évitez tout paiement anticipé au vendeur, surtout par virement ou transfert d’argent<i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i><i class="bi bi-dash-circle text-danger"></i>
                ⴰⵔ ⵙⴰⵎⴰⵙⵜⵉⵏⵜ-ⵉⵏ, ⴰⴷⵔⴷⵉ ⴰⴽ ⵓⴷⴰⴷⵉⵏ ⵜⴰⴳⵏⴰⵎⵜ ⵓⵙⵙⴰⵏ ⵉⵏⵖ ⵏⴰⵎⵎⴰⴹ, ⴰⵙⵉ ⴰⵣⵣⴰⵔ ⵙ ⵜⴰⵎⴰⴳⵏⴰ ⴱⴰⵏⴽ ⴰⴷ ⴷⵔⵉⴼ ⵓⵙⴷⵉⵏ <i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i><i class="bi bi-dash-circle text-danger"></i> 
                </p>
            </div>
        </div>
        <div class="container alerte-wrapper-arabic w-75">
            <div class="container alerte-arabic">
                <p class="arabic" dir="rtl">لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i>لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i> </p>
                <p class="arabic" dir="rtl">لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i>لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i> </p>
                <p class="arabic" dir="rtl">لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i>لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i> </p>
                <p class="arabic" dir="rtl">لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i>لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i> </p>
                <p class="arabic" dir="rtl">لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i><i class="bi bi-exclamation-triangle text-danger"></i>لأجل سلامتك، تجنّب دفع أي مبلغ مسبق للبائع، خصوصًا عبر التحويل البنكي أو وكالات تحويل الأموال <i class="bi bi-dash-circle text-danger"></i> </p>
            </div>
        </div>
        <h4 class="ms-4 mt-5 radley-regular ">Autres produits dans le magasin</h4>
        <div class="d-flex align-items-center container"><img src="../logo/SoukArtisan.png" style="height: 2rem;"><hr class="w-100"> <img src="../logo/SoukArtisan.png" style="height: 2rem;"></div> <!--Logo-->            
            <section class="container mb-5">
                <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">L'élégance qui naît de l'artisanat.</h4></div>
                    <div class="section-respo g-4 ">
                        <?php
                        include '../config.php';
                        $id_produit = $_GET['id_produit'] ?? 0;
                        // أولاً: الحصول على بيانات المنتج الحالي لمعرفة الـ id_user
                        $get_produit = "SELECT * FROM produit WHERE id_produit = '$id_produit'";
                        $result_produit = mysqli_query($connect, $get_produit);
                        if ($result_produit && mysqli_num_rows($result_produit) > 0) {
                            $current_product = mysqli_fetch_assoc($result_produit);
                            $id_user = $current_product['id_user'];
                            // ثانياً: جلب جميع المنتجات التي يملكها نفس id_user
                            $select_pr = "SELECT * FROM produit WHERE id_user = '$id_user'  ORDER BY id_produit DESC";
                            $res_pr = mysqli_query($connect, $select_pr);
                            while ($row = mysqli_fetch_assoc($res_pr)) {
                                $id_produit_item = $row['id_produit'];
                                // جلب الصور الخاصة بكل منتج
                                $get_images = "SELECT * FROM produit_images WHERE id_produit = '$id_produit_item' ORDER BY is_main DESC";
                                $images_result = mysqli_query($connect, $get_images);
                                $images = [];
                                while ($img = mysqli_fetch_assoc($images_result)) {
                                    $images[] = $img['image_destination'];
                                }
                                // عرض الكارت (بطاقة المنتج)
                                include "cardimage.php";
                            }
                        } else {
                            echo "Produit non trouvé.";
                        }
                        ?>
                    </div>
                </div>
            </section>
        </div>
    </section>  <!-- container end -->
    <?php
    include 'footer.php'
    ?>
</section>  




 <!-- script scroll navbar/js  -->
<script src="../js/navbar.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
