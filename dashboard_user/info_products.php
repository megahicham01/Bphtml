<?php
session_start();
if(!isset($_SESSION['email'])){
  header("location:../register/login.php");
}else{
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products JIHAD</title>

    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link rel="icon" href="../logo/SoukArtisan.png" type="image/x-jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
</head>
<body class="bg-light bg-opacity-20">

<!-- الشريط الجانبي -->
<?php include('sidebar.php'); ?>

    <section class="border rounded mb-3 mx-auto bg-light bg-opacity-75">
        <div class="d-flex justify-content-center">
            <h3 class="text-decoration-underline mb-2 ">Ajouter Produits</h3>
        </div>
        <div class="d-flex justify-content-center mt-3 ms-5">   
            <div class="w-75 col-10">  
                <form id="productForm" action="includepr.php" method="POST" enctype="multipart/form-data" class="border p-4 rounded">

                    <!-- Hidden user ID -->
                    <input type="hidden" name="id_user" value="<?php echo $_SESSION['id_user']; ?>">

                    <!-- Fields générale -->
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label font-size-small fw-bold">Titre</label>
                            <textarea class="form-control font-size-small" name="input_titre"  maxlength="255"  placeholder="titre du produit"  required></textarea>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label font-size-small fw-bold">Description</label>
                            <textarea class="form-control font-size-small" name="input_description" rows="3" placeholder="Description du produit a ne depasser pas 255 caracteres" maxlength="254" required></textarea>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Prix</label>
                            <input type="text" class="form-control font-size-small" name="input_prix"  placeholder="prix par DH"  required>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Quantité</label>
                            <input type="text" class="form-control font-size-small" name="input_quantite"  placeholder="quantité minimale a vendre" required>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Unité</label>
                            <select class="form-select font-size-small" name="input_unite" required>
                                <option selected disabled>Choisir unité</option>
                                <option value="unite">unité</option>
                                <option value="piece">pièce</option>
                                <option value="lot">lot</option>
                                <option value="litre">litre</option>
                                <option value="metre">mètre</option>
                            </select>
                        </div>

                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Temps de production</label>
                            <select class="form-select font-size-small" name="input_temps_prod" required>
                                <option selected disabled>Choisir durée</option>
                                <option value="variable">variable</option>
                                <option value="court">court</option>
                                <option value="moyen">moyen</option>
                                <option value="long">long</option>
                            </select>
                        </div> 

                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">poids/volume</label>
                            <input type="text" class="form-control font-size-small" name="input_poids"  placeholder="saisir le poids ou le volume"  required>
                        </div>

                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Unité de poids/volume</label>
                            <select class="form-select font-size-small" name="input_unite_poids" required>
                                <option selected disabled>Choisir unité</option>
                                <option value="gramme">gramme</option>
                                <option value="kg">Kg</option>
                                <option value="litre">litre</option>
                                <option value="ml">ml</option>
                                <option value="m²">mètre carré</option>
                            </select>
                        </div>
                       
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Niveau de technicité</label>
                            <select class="form-select font-size-small" name="input_niveau_tech" required>
                                <option selected disabled>Choisir niveau</option>
                                <option value="basique">basique</option>
                                <option value="intermediaire">intermédiaire</option>
                                <option value="eleve">élevé</option>
                            </select>
                        </div>

                        <div class="col-3 mb-3"> 
                            <label class="form-label font-size-small fw-bold">Transmission du savoir-faire</label>
                            <select class="form-select font-size-small" name="input_savoir_faire" required>
                                <option selected disabled>Choisir mode</option>
                                <option value="heritage_familial">héritage familial</option>
                                <option value="cooperatives_artisanales">coopératives artisanales</option>
                                <option value="apprentissage_formel">apprentissage formel</option>
                            </select>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Origine des matériaux</label>
                            <select class="form-select font-size-small" name="input_orgn_mater" required>
                                <option selected disabled>Choisir origine</option>
                                <option value="naturelle">naturelle</option>
                                <option value="minerale">minérale</option>
                                <option value="locale">locale</option>
                                <option value="recyclee">recyclée</option>
                                <option value="importe">importé</option>
                            </select>
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Ville</label>
                            <select class="form-select font-size-small" name="input_ville" required>
                                <option selected >Choisir ville</option>
                                <?php include "../admin/products_globale/selectville.php"; ?>
                            </select>
                        </div>

                        <p class="font-size-small fw-bold mt-2">Dimensions:</p>

                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">longueur</label>
                            <input type="text" class="form-control font-size-small" name="input_longueur" >
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">largeur</label>
                            <input type="text" class="form-control font-size-small" name="input_largeur" >
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">hauteur</label>
                            <input type="text" class="form-control font-size-small" name="input_hauteur" >
                        </div>
                        <div class="col-3 mb-3">
                            <label class="form-label font-size-small fw-bold">Unité de dimention</label>
                            <select class="form-select font-size-small" name="input_unite_dimention">
                                <option selected disabled>Choisir unité</option>
                                <option value="cm">cm</option>
                                <option value="m">mètre</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3 row">
                            <div class="col-3 text-center ">
                                <label class="form-label font-size-small fw-bold d-block">l'image principale</label>
                                <!-- input مخفي -->
                                <input type="file" id="input_image1" name="input_image1" accept="image/*" style="display: none;" required>
                                <input type="hidden" name="ordre1" value="1">
                                <!-- أيقونة اختيار الصورة -->
                                <label for="input_image1" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #0400ffff;"></i>
                                </label>
                                <!-- مكان عرض اسم الصورة -->
                                <span id="file_name1" class="font-size-small"></span>
                            </div>

                            <div class="col-3 text-center">
                                <label class="form-label font-size-small fw-bold d-block">l'image secondaire 1</label>
                                <input type="file" id="input_image2" name="input_image2" accept="image/*" style="display: none;" required>
                                <input type="hidden" name="ordre2" value="2">
                                <label for="input_image2" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #007bffff;"></i>
                                </label>
                                <!-- مكان عرض اسم الصورة -->
                                <span id="file_name2" class="font-size-small"></span>
                            </div>

                            <div class="col-3 text-center">
                                <label class="form-label font-size-small fw-bold d-block">l'image secondaire 2</label>
                                <input type="file" id="input_image3" name="input_image3" accept="image/*" style="display: none;" required>
                                <input type="hidden" name="ordre3" value="3">
                                <label for="input_image3" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #00aaffff;"></i>
                                </label>
                                <!-- مكان عرض اسم الصورة -->
                                <span id="file_name3" class="font-size-small"></span>
                            </div>

                            <div class="col-3 text-center">
                                <label class="form-label font-size-small fw-bold d-block">l'image secondaire 3</label>
                                <input type="file" id="input_image4" name="input_image4" accept="image/*" style="display: none;" required>
                                <input type="hidden" name="ordre4" value="4">
                                <label for="input_image4" style="cursor: pointer;">
                                <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #00d9ffff;"></i>
                                </label>
                                <!-- مكان عرض اسم الصورة -->
                                <span id="file_name4" class="font-size-small"></span>
                            </div>
                        </div>

                        <div class="col-12">
                            <h2 class="font-size-small font-size-small fw-bold">Choisissez un groupe d’artisanat</h2>
                            <select id="groupeSelect1"  class="font-size-medium" name="input_categorie" required>
                                <option value="">-- Sélectionnez un catégorie --</option>
                            </select>
                            <div id="formContainer1" class="section"></div>
                        </div>

                            <script src="scriptselectpr.js"></script>
                            <script src="scriptaffichtitreimage.js"></script>

                            <!-- زر الإرسال -->
                        <div class="text-center mt-4">
                            <button type="submit" name="button_ajouter" class="btn btn-success">Ajouter</button>
                        </div>
                    </div>
                </form> 
            </div>
        </div>
    </section>
    <!-- form end------------------------------------------------------------------------------------------->
<?php
}
?>
    <!-- filter produits -------------------------------------------------------------------------------->

    <div class="container w-75 col-10 d-flex justify-content-end">
        <form id="filter-form" action="" method="POST">
            <div class="input-group mb-3 font-size-small ">
                <button class="btn btn-outline-secondary font-size-small " type="submit" name="search">
                    <i class="bi bi-search font-size-small"></i>
                </button>
            <select class="form-select font-size-small" id="inputGroupSelect01" name="search_categorie">
                <option selected>categorie</option>
                <?php
                    include "../admin/products_globale/selectcategorie.php";
                ?>
            </select>
            </div>
        </form>
                        
        <form id="filter-form" action="" method="POST">
            <div class="input-group mb-3">
                <button class="btn btn-outline-secondary font-size-small" type="submit" name="search">
                    <i class="bi bi-search font-size-small"></i>
                </button>
                <select class="form-select font-size-small" id="inputGroupSelect02" name="search_ville">
                    <option selected>ville</option>
                    <?php
                        include "../admin/products_globale/selectville.php";
                    ?>
                </select>
            </div>
        </form>
    </div>
                <!-- cards produits -------------------------------------------------------------------------------->
                    
        <section class="container mb-5 w-75 col-10 d-flex justify-content-end">
            <div class="section-respo g-4 ">
            
                <?php
                include '../config.php';

                $id_user = $_SESSION['id_user'];    
                // تعريف الاستعلام الأساسي لعرض جميع المنتجات
                $select_pr = "SELECT * FROM `produit`  WHERE `id_user` = '$id_user' ORDER BY id_produit DESC";


            // استعلام لجلب كل المنتجات الخاصة بالمستخدم مع الصورة الرئيسية لكل منتج (is_main = 1)
                $select_pr = "  SELECT p.*, pi.image_destination FROM produit p
                                LEFT JOIN produit_images pi ON p.id_produit = pi.id_produit AND pi.ordre = 1
                                WHERE p.id_user = '$id_user'
                                ORDER BY p.id_produit DESC
                ";     
                // التحقق مما إذا تم إرسال البحث
                if (isset($_POST['search'])) { 
                  $categorie = isset($_POST['search_categorie']) ? $_POST['search_categorie'] : "categorie";
                  $ville = isset($_POST['search_ville']) ? $_POST['search_ville'] : "ville";
    
                  // التحقق من القيم المختارة وبناء الاستعلام
                  if ($categorie == "categorie" && $ville == "ville") {
                      $select_pr = "SELECT * FROM `produit`  WHERE `id_user` = '$id_user' ORDER BY id_produit DESC";
                  } elseif ($categorie !== "categorie" && $ville !== "ville") {
                      $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' AND `ville` LIKE '$ville' AND id_user = '$id_user' ORDER BY id_produit DESC";
                  } elseif ($categorie !== "categorie" ) {
                      $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' AND `id_user` = '$id_user' ORDER BY id_produit DESC";
                  } elseif ($ville !== "ville") {
                      $select_pr = "SELECT * FROM `produit` WHERE `ville` LIKE '$ville' AND `id_user` = '$id_user' ORDER BY id_produit DESC";
                  }
                }

                $result = mysqli_query($connect, $select_pr);

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row_pr = mysqli_fetch_assoc($result)) {
                ?>
                    <?php
                        include "cardimage.php"; 
                    ?>
                    
                    
                    <?php
                        }
                            } else {
                                    echo "Pas de produits disponibles";
                            }
                    ?>

                    
            </div>
        </section> 
                
<!-- modal -->
                    <?php
                        include "modal_edit_pr.php"; 
                    ?> 
    <!-- fin modal ------------------------------------->  
       
    </section>

   

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<!-- Bootstrap JS + Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script src="../js/edit_dash_pers.js"></script>
<script src="../js/actualisationpage.js"></script>
<script src="../js/edit_encours.js"></script>

<script src="../js/buttonopenclosed.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  


</body>
</html>
