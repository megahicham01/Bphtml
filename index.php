<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jihad</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">	
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" href="logo/SoukArtisan.png" type="image/x-jpg">

</head>
<body class=""> 
    <?php
        include "divs_index_principale/nav_no_search.php"; 
    ?>

                <!--SLIDE PHP debut -->

    <div class="position-relative"> 
        <div class="page-template page-template-page-fullscreen-slider page-template-page-fullscreen-slider-php page page_with_abs_header dark_color_scheme">
            <div class="gt3_preloader">
                <div class="gt3_preloader_content">
                    <div class="arc1"></div>
                    <div class="arc2"></div>
                    <div class="arc3"></div>
                </div>
            </div>
            <div class="header_holder"></div>
            <div class="mobile_menu_wrapper"></div>
            <div class="sticky_menu_enabled"></div>
            <div class="wrapper">
               <!-- FS Slider Start -->
            <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <?php
                        include 'config.php';
                        $select = "SELECT * FROM `slide`";
                        $restore = mysqli_query($connect, $select);
                        $index = 1; // يبدأ من 1 لأن أول عنصر ثابت
                        while ($row = mysqli_fetch_array($restore)) {
                    ?>
                    <button type="button" data-bs-target="#carouselExampleDark" data-bs-slide-to="<?php echo $index; ?>" aria-label="Slide <?php echo ($index + 1); ?>"></button>
                    <?php
                            $index++; 
                        }
                    ?>
                </div>

                <div class="carousel-inner">
                    <?php
                        $restore = mysqli_query($connect, $select);
                        $first = true; // لتحديد العنصر الأول فقط
                        while ($row = mysqli_fetch_array($restore)) {
                    ?>
                    <div class="carousel-item <?php echo $first ? 'active' : ''; ?>" data-bs-interval="5000">
                        <img src="admin/slide/<?php echo $row['image']; ?>" class="d-block w-100 rounded" alt="<?php echo $row['titre']; ?>" style="width: 500px;">
                        <div class="carousel-caption d-none d-md-block">
                            <h3 class="col-4 bg-white bg-opacity-50 rounded mx-auto"><?php echo $row['titre']; ?></h3>
                            <p class="col-6 bg-white bg-opacity-50 rounded mx-auto"><?php echo $row['description']; ?></p>
                        </div>
                    </div>
                    <?php
                            $first = false; // بعد أول عنصر، الباقي لن يكون `active`
                        }
                    ?>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Précédent</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Suivant</span>
                </button>
            </div>
            <!--SLIDE fin -->

            </div>
        </div>
    </div>

    <div class="container d-flex align-items-center"><img src="logo/SoukArtisan.png" style="height: 4rem;"><hr class="w-100"><img src="logo/SoukArtisan.png" style="height: 4rem;"> </div> <!--Logo-->

    <section class="show-bg">  
            <div  class="container col-7">
                <h3 class=" itim-regular p-space radley-regular d-flex mx-auto">La plus grande foire artisanale en ligne du Maroc</h3>
                <p class=" ibm-plex-serif-regular2 p-space radley-regular-p">Notre site est le foyer de la fabrication artisanale marocaine. 
                Le lieu pour acheter des cadeaux d’artisanat et des œuvres originales, 
                Vendus directement par les artistes et designers qui les ont créés. 
                Fait avec amour, chaque achat de <span class="fw-bold">Jihad</span> soutient un véritable artisan.</p>
            </div>  
        <div class="container mt-3 ">     
            <ul class="list-unstyled d-flex justify-content-evenly rounded-pill fw-bold py-3 bg-light z-index-1">
                <?php
                        include 'config.php';
                        $select_icons = "SELECT * FROM `icons`";
                        $restore_icons = mysqli_query($connect,$select_icons);
                        while($row_pr = mysqli_fetch_array($restore_icons)){
                        ?>
                        <ul class="list-unstyled ">
                            <li class="d-flex justify-content-center "><img class="rounded" src="admin/icons/<?php echo $row_pr['image'] ?>" style="height: 5rem;"> </a></li>
                            <li class="d-flex justify-content-center "><a href="<?php echo $row_pr['href'] ?>" class="list-show text-decoration-none fw-bolder"><?php echo $row_pr['secteur'] ?> </li>
                        </ul>
                        <?php
                            };
                        ?>                   
            </div>
                
            </ul>
        </div>
    </section>

    <section class="container ">        <!--Hadi section li jam3a lina list of products-->
        
<!--1 list of products -->

    <section class="Our-favourite-finds-on-Bbcraft mt-5 ">
            <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">Des créations qui racontent une histoire.</h4></div>
            <div class="section-respo g-4">
            <?php
                        include 'config.php';
                        $select_pr = "SELECT * FROM `produit` WHERE categorie = 'bijoux' ORDER BY id_produit DESC LIMIT 5";
                        $restore_pr = mysqli_query($connect,$select_pr);
                        while($row_pr = mysqli_fetch_array($restore_pr)){
                        ?>
            
                        <?php
                            include "divs_index_principale/cardimage_index.php"; 
                        ?>
                        <?php
                            };
                        ?>                   
            </div>
    </section>
    <div class="d-flex align-items-center"><img src="logo/SoukArtisan.png" style="height: 2rem;"><hr class="w-100"> <a href="pages_produits/beaute.php" type="submit" class="btn button_plus_annonces mt-2 col-2">Plus d’annonces</a></div> <!--Logo-->


 <!--2 list of products -->

    <section class="Our-favourite-finds-on-Bbcraft mt-5 ">
            <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">Sublimez votre beauté naturelle.</h4></div>
            <div class="section-respo g-4">
            <?php
                        include 'config.php';
                        $select_pr = "SELECT * FROM `produit` WHERE categorie = 'beaute' ORDER BY id_produit DESC LIMIT 4";
                        if (isset($_POST['search'])) { 
                            $categorie = $_POST['categorie']; // الحصول على الفئة المحددة
                            $metier = $_POST['metier']; // الحصول على نوع المنتج المحدد
                        
                            // بناء الاستعلام بناءً على القيم المختارة
                            if ($categorie !== "produit_non_selectioner" && $metier !== "categorie") {
                                $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' AND `metier` LIKE '$metier' ORDER BY id_produit DESC";
                            } elseif ($categorie !== "produit_non_selectioner") {
                                $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' ORDER BY id_produit DESC";
                            } elseif ($metier !== "categorie") {
                                $select_pr = "SELECT * FROM `produit` WHERE `metier` LIKE '$metier' ORDER BY id_produit DESC";
                            }
                        }
                        $restore_pr = mysqli_query($connect,$select_pr);
                        while($row_pr = mysqli_fetch_array($restore_pr)){
                            ?>
            
                            <?php
                                include "divs_index_principale/cardimage_index.php"; 
                            ?>
                            <?php
                                };
                            ?>                   
                </div>
        </section>
        <div class="d-flex align-items-center"><img src="logo/SoukArtisan.png" style="height: 2rem;"><hr class="w-100"> <a href="pages_produits/beaute.php" type="submit" class="btn button_plus_annonces mt-2 col-2">Plus d’annonces</a></div> <!--Logo-->

<!--3 list of products -->


<section class="Our-favourite-finds-on-Bbcraft mt-5 ">
            <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">L'élégance qui naît de l'artisanat.</h4></div>
            <div class="section-respo g-4">
            <?php
                        include 'config.php';
                        $select_pr = "SELECT * FROM `produit` WHERE categorie = 'vetements' ORDER BY id_produit DESC LIMIT 4";
                        $restore_pr = mysqli_query($connect,$select_pr);
                        while($row_pr = mysqli_fetch_array($restore_pr)){
                            ?>
            
                            <?php
                                include "divs_index_principale/cardimage_index.php"; 
                            ?>
                            <?php
                                };
                            ?>                   
                </div>
        </section>
<div class="d-flex align-items-center"><img src="logo/SoukArtisan.png" style="height: 2rem;"><hr class="w-100"> <a href="pages_produits/vetements.php" type="submit" class="btn button_plus_annonces mt-2 col-2">Plus d’annonces</a></div> <!--Logo-->



        <!--4 list of products -->

        <section class="Our-favourite-finds-on-Bbcraft mt-5 ">
            <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">L'authenticité dans chaque plat.</h4></div>
            <div class="section-respo g-4">
            <?php
                        include 'config.php';
                        $select_pr = "SELECT * FROM `produit` WHERE categorie = 'cuisine' ORDER BY id_product DESC LIMIT 4";
                        $restore_pr = mysqli_query($connect,$select_pr);
                        while($row_pr = mysqli_fetch_array($restore_pr)){
                            ?>
            
                            <?php
                                include "divs_index_principale/cardimage_index.php"; 
                            ?>
                            <?php
                                };
                            ?>                   
                </div>
        </section>
    <div class="d-flex align-items-center"><img src="logo/SoukArtisan.png" style="height: 2rem;"><hr class="w-100"> <a href="pages_produits/cuisine.php" type="submit" class="btn button_plus_annonces mt-2 col-2">Plus d’annonces</a></div> <!--Logo-->




        <!--About Us-->

        <section class="Shop-Early-on-Bbcraft my-5 ">
            <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">Vous cherchez des créations artisanales uniques ? Découvrez le magasin Jihad !</h4></div>
            <div class="d-flex justify-content-center grid-div-avantages">
                <div class="border border-success rounded p-2"><p class="The-Home-of-Bp-Craft-paragraph p-space radley-regular-p">Moroccan Craft se trouve au magasin Jihad. Des centaines de pièces créées par des artistes, des designers et des fabricants peuvent être trouvées sur nos pages, y compris le tricot, la couture, la peinture, l’impression, la soudure, le crochetage, le découpage, la sculpture et le crochet.</p></div>
                <div class="border border-success rounded p-2"><p class="The-Home-of-Bp-Craft-paragraph p-space radley-regular-p">À la recherche du cadeau parfait ou de petites courses ? Installez-vous avec un thé et découvrez les créations artisanales du magasin Jihad, toutes fabriquées à la main au Maroc.</p></div>
                <div class="border border-success rounded p-2"><p class="The-Home-of-Bp-Craft-paragraph p-space radley-regular-p">Découvrez des œuvres d'art originales, des foulards et gants tricotés, des bijoux, poteries, céramiques, oreillers, couvertures et plus encore au magasin Jihad. Quelles sont les nouveautés aujourd'hui ?</p></div>
            </div>
        </section>
    </section>

    

    <footer class="row d-flex justify-content-around ">
        <div class="col-3 div_footer">
            <ul class="list-unstyled">
                <li class="linav">Achat sur le magasin Jihad</li>
                <li class="linav">Comment ça marche</li>
                <li class="linav">Livraison</li>
                <li class="linav">Retours</li>
                <li class="linav">contacter les vendeurs</li>
                <li class="linav">Qestions sur les achats</li>
            </ul>
        </div>
        <div class="col-3 div_footer">
            <ul class="list-unstyled">
                <li class="linav">Vendre sur le magasin Jihad</li>
                <li class="linav">Ouvrir un magasin sur Jihad</li>
                <li class="linav">Aide & Support</li>
                <li class="linav">Pourquoi vendre sur le magasin Jihad</li>
                <li class="linav">L’alternative marocaine à Etsy</li>
                <li class="linav">Abonnez-vous aux conseils du vendeur</li>
            </ul>
        </div>
        <div class="col-3 div_footer">
            <ul class="list-unstyled">
                <li class="linav">À propos du magasin Jihad</li>
                <li class="linav">Le magasin Jihad Store</li>
                <li class="linav">Contactez-nous</li>
                <li class="linav">Politique de confidentialité</li>
                <li class="linav">Condition d'utilisation</li>
                <li class="linav">Contact presse</li>
            </ul>
        </div>
        <p class="col-12 copyright d-flex justify-content-center mb-0 text-white">copyright hicham zghoudi 2025.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        <!-- Bootstrap JS + Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



        <!-- zoom image -->
    <script> src="js/zoomimage.js"</script>

        <!-- script scroll navbar/js  -->
    <script src="js/navbar.js"></script>

</body>
</html>