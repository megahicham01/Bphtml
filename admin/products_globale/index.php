<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta titre="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products JIHAD</title>
    
    <link rel="stylesheet" href="../../style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


</head>
<body class="bg-dark row">
              
              <!-- الشريط الجانبي (Sidebar) -->
                <?php
                      include ('../sidebaradmin.php');
                      
                    ?>
              
              <!--Sidebar fin-->

              <!--tableau start-->
  
  <div class="col-10" id="users_encours">
    <h3 class="text-white d-flex justify-content-center text-decoration-underline mb-2 ">Page Produits</h3>
    
  <div  class="me-3" id="products">
        

    <table class="table table-bordered border-dark mt-5 position-relative">
        <thead class="position-sticky top-0">
            <tr class="row">
                <th class="col-1">iD_vendeur</th>
                <th class="col-1">Titre</th>
                <th class="col-2">Description</th>
                <th class="col-2">
                    <form id="filter-form" action="" method="POST"> <!-- عملية البحث في الجدول-->
                      <div class="input-group mb-3">
                        <button class="btn btn-outline-secondary" type="submit" name="search"><i class="bi bi-search font-size-small"></i></button>
                        <select class="form-select font-size-small" id="inputGroupSelect01" name="search_categorie">
                          <option selected>categorie</option>
                          <?php
                            include "selectcategorie.php";
                          ?>
                        </select>
                      </div>                        
                    </form>   
                </th>
                <th class="col-1">Prix/DH</th>
                <th class="col-1">quantite</th>
                <th class="col-1">Image</th>
                <th class="col-2">
                    <form id="filter-form" action="" method="POST"> <!-- عملية البحث في الجدول-->
                      <div class="input-group mb-3">
                        <button class="btn btn-outline-secondary" type="submit" name="search"><i class="bi bi-search font-size-small"></i></button>
                        <select class="form-select font-size-small" id="inputGroupSelect02" name="search_ville">
                          <option selected>ville</option>
                          <?php
                            include "selectville.php";
                          ?>
                        </select>
                      </div>                        
                    </form>   
                </th>                
                <th class="col-1 d-flex justify-content-center" >Action</th>
            </tr>
        </thead>

        <tbody>

            <?php
            include '../../config.php';

            // تعريف الاستعلام الأساسي لعرض جميع المنتجات
            $select_pr = "SELECT * FROM `produit` ORDER BY id_produit DESC";

            // التحقق مما إذا تم إرسال البحث
            if (isset($_POST['search'])) { 
              $categorie = isset($_POST['search_categorie']) ? $_POST['search_categorie'] : "categorie";
              $ville = isset($_POST['search_ville']) ? $_POST['search_ville'] : "ville";

              // التحقق من القيم المختارة وبناء الاستعلام
              if ($categorie == "categorie" && $ville == "ville") {
                  $select_pr = "SELECT * FROM `produit` ORDER BY id_produit DESC";
              } elseif ($categorie !== "categorie" && $ville !== "ville") {
                  $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' AND `ville` LIKE '$ville' ORDER BY id_produit DESC";
              } elseif ($categorie !== "categorie" ) {
                  $select_pr = "SELECT * FROM `produit` WHERE `categorie` LIKE '$categorie' ORDER BY id_produit DESC";
              } elseif ($ville !== "ville") {
                  $select_pr = "SELECT * FROM `produit` WHERE `ville` LIKE '$ville' ORDER BY id_produit DESC";
              }
          }

            // تنفيذ الاستعلام
            $result = mysqli_query($connect, $select_pr);

            // التحقق مما إذا كان هناك نتائج
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
            ?>
        <form action="../../dashboard_user/adminincludepr.php" method="POST" enctype="multipart/form-data" >
                      <tr id="produit-<?php echo $row['id_produit']; ?>" class="row">
                        <td class="col-1 font-size-small"><?php echo $row['id_user'] ?></td>
                        <td class="col-1"><textarea class="form-control font-size-small" name="titre_edit" disabled><?php echo $row['titre'] ?></textarea></td>
                        <td class="col-2"><textarea class="form-control font-size-small" name="description_edit" disabled><?php echo $row['description'] ?></textarea></td>
                        <td class="col-2"><select id="select_handicraft" class="form-select font-size-small" aria-label="Handicraft Select Options" name="categorie_edit" disabled>
                                                                                                    <option selected> <?php echo $row['categorie'] ?> </option>
                                                                                                    <?php
                                                                                                      include "selectcategorie.php";
                                                                                                    ?>
                                          </select></td>
                        <td class="col-1"><input type="text" class="form-control font-size-small"  name="prix_edit" value="<?php echo str_replace(' DH', '', $row['prix']); ?>" disabled></td>
                        <td class="col-1"><input type="text" class="form-control font-size-small" name="quantite_edit" value="<?php echo str_replace(' unité', '', $row['quantite']); ?>" disabled></td>
                        <td class="col-1" ><!--image a modifie-->  
                          <button 
                              type="button" 
                              class="" 
                              data-id="<?php echo $row['id_produit']; ?>" 
                              data-bs-toggle="modal" 
                              data-bs-target="#modal_edit_imagepr">
                              <img src="../../dashboard_user/<?php echo $row['image']?>" alt="" style="width: 80px;"  >
                          </button> 
                          <?php
                          include "modal_edit_imagepr.php";
                          ?>
                        <!-- وضع input داخل label يجعل الضغط على الأيقونة يفتح نافذة الصور -->
                          
                          <!-- صورة قديمة مخفية -->
                          <input type="hidden" name="image_old" value="<?php echo $row['image']; ?>"> 
                        </td>
                        <td class="col-2"><select id="select_handicraft" class="form-select font-size-small" aria-label="Handicraft Select Options" name="ville_edit" disabled >
                                                                                                    <option selected> <?php echo $row['ville'] ?> </option>
                                                                                                    <?php
                                                                                                      include "selectville.php";
                                                                                                    ?>
                                          </select>
                        </td>
                        <td class="col-1 d-flex justify-content-evenly align-items-center">
                          <a href="../../dashboard_user/adminincludepr.php?delet=<?php echo $row['id_produit']?>" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-trash-fill text-danger"></i></a>  <!--svg delete-->
                          <a type="button"  onclick="enableRow(this)"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-arrow-repeat text-primary"></i></a> <!--svg repair-->
                          <button type="submit" name="button_modif" class="rounded btn btn-link" id="produit_modif"><i class="bi bi-pencil-square text-warning"></i><!--svg edit--></button>
                          <input type="hidden" class="form-control" name="id_hidden" value="<?php echo $row['id_produit']?>">
                        </td>                        
                      </tr>
        </form>
            <?php
                }
            } else {
                echo "<tr><td colspan='8' class='text-center'>لا توجد منتجات متاحة</td></tr>";
            }
            ?>
            
        </tbody>
    </table>
    </div>


  <script src="../../js/Button_trigger_offcanvas.js"></script>  
  <script src="../../js/edit_encours.js"></script>
  



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>