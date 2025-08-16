<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta titre="viewport" content="width=device-width, initial-scale=1.0">
    <title>liste inscrits</title>
    <link rel="stylesheet" href="../../style.css?v=<?php echo time(); ?>">
    <link rel="icon" href="../../logo/SoukArtisan.png" type="image/x-jpg">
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
    <h3 class="text-white d-flex justify-content-center text-decoration-underline mb-5 ">liste des personnes encours</h3>
    <div class=" mt-5 me-2"> 
      <table class=" table table-bordered border-dark position-relative">
        <thead class="position-sticky top-0">
            <tr class="row">
                <th class="col-2 font-size-small d-flex justify-content-center align-items-center">id_user</th>
                <th class="col-2 font-size-small d-flex justify-content-center align-items-center">Nom Complet</th>
                <th class="col-2 font-size-small d-flex justify-content-center align-items-center">Numéro de téléphone</th>
                <th class="col-2 font-size-small d-flex justify-content-center align-items-center">Email</th>
                <th class="col-2">
                    <form id="filter-form" action="" method="POST"> <!-- عملية البحث في الجدول-->
                      <div class="input-group mb-3">
                        <button class="btn btn-outline-secondary" type="submit" name="search"><i class="bi bi-search font-size-small"></i></button>
                        <select class="form-select font-size-small" id="inputGroupSelect01" name="world">
                          <option selected>Metier</option>
                          
                        <?php
                          include "../products_globale/selectcategorie.php"; 
                        ?> 
                        </select>
                      </div>                        
                    </form>  
                </th>
                <th class="col-2 d-flex justify-content-center align-items-center font-size-small" >Action</th>
                
            </tr>
        </thead>
        <tbody>
        <?php
        include '../../config.php';

        // تعريف الاستعلام الأساسي لعرض جميع المنتجات
        $select = "SELECT * FROM `register`";

        // التحقق مما إذا تم إرسال البحث
        if (isset($_POST['search'])) {
            $search = $_POST['world']; // الحصول على النص المحدد في القائمة المنسدلة

            // إذا لم يتم اختيار "Categorie" (الخيار الافتراضي)، يتم تنفيذ البحث
            if ($search !== "Metier") {
                $select = "SELECT * FROM `register` WHERE `metier` LIKE '$search' ORDER BY id DESC";
            }
        }

        // تنفيذ الاستعلام
        $restore = mysqli_query($connect,$select);
        while($row = mysqli_fetch_array($restore)){
          ?>
            <form action="includeregistre.php" method="POST">
                    <tr class="row" id="encours">
                        <td class="col-2"><input type="text"  name="date_inscription" class="form-control font-size-small" value="<?php echo $row['id_user'] ?>" disabled></td>
                        <td class="col-2"><input type="text"  name="name_edit" class="form-control font-size-small" value="<?php echo $row['name'] ?>" disabled></td>
                        <td class="col-2"><input type="text"  name="tele_edit" class="form-control font-size-small" value="<?php echo $row['tele'] ?>" disabled></td>
                        <td class="col-2"><input type="text"  name="email_edit" class="form-control font-size-small" value="<?php echo $row['email'] ?>" disabled></td>
                        <td class="col-2"><select id="select_handicraft" class="form-select font-size-small" aria-label="Handicraft Select Options" name="metier_edit" >
                                                                                                    <option selected> <?php echo $row['metier'] ?> </option>
                                                                                                    <?php
                                                                                                      include "../products_globale/selectcategorie.php"; 
                                                                                                    ?> 
                                            </select>
                        </td>
                        <td class="col-2 d-flex justify-content-evenly align-items-center">
                          <a href="includeregistre.php?delet=<?php echo $row['id']?>" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-trash-fill text-danger"></i></a>  <!--svg delete-->
                          <a type="button"  onclick="enableRow(this)"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-arrow-repeat text-primary"></i></a> <!--svg repair-->
                          <button type="submit" name="editer" class="rounded btn btn-link"><i class="bi bi-pencil-square text-warning"></i><!--svg edit--></button>
                          <input type="hidden" class="form-control" name="id_hidden" value="<?php echo $row['id']?>">
                          <button type="submit" name="accept" class="rounded btn btn-link"><i class="bi bi-send-check"></i></button> <!--svg accept-->
                          </td>         
                    </tr>
                    <input type="text"  name="pass" class="form-control" value="<?php echo $row['pass'] ?>" hidden>
            </form>
                  <?php
                      }
                  ?>
        </tbody>
      </table>
    </div>
  </div>

  <script src="../../js/edit_encours.js"></script>
  <script src="../../js/buttonopenclosed.js"></script>
  <script src="../../js/tooltip.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

  



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>