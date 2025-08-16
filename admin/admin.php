<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin_navbar </title>
    <link rel="shortcut icon" href="../assets/images/icons/iconnavbar.png" type="image/x-png">
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  </head>
              
  <body class="bg-dark row">
              
              <!-- الشريط الجانبي (Sidebar) -->
          <div class="col-2">
            <div class="sidebar d-flex flex-column ">
                <h4 class="text-center">Parametres</h4>
                <ul class="main_menu_list unordered_list navbar-nav">
                    <li class="anav nav-item fw-bold my-3 ">
                      <a class="font-size-small nav-link navbar-text" aria-current="page" href="../index.php">page index</a>
                    </li>
                    <?php
                      include ('../config.php');
                      $jibdata = "SELECT * FROM `admin_tables`  ";
                      $dirlordre = mysqli_query($connect,$jibdata); 
                      while($starjdid = mysqli_fetch_array($dirlordre)){
                    ?>
                    <li class="anav nav-item fw-bold">
                      <a class="font-size-small nav-link navbar-text" aria-current="page" href="<?php echo $starjdid['refer']?>#<?php echo $starjdid['id_div']?>" ><?php echo $starjdid['nav']?></a>
                    <?php
                    }
                    ?>
                  </ul>
                <!-- زر السهم -->
                <button class="toggle-btn" id="toggleSidebar">←</button>
            </div>
          </div>
              
              <!--Sidebar fin-->

              <!--slides debut-->
  
  <div class="col-10" id="users_encours">
    <h3 class="text-white d-flex justify-content-center text-decoration-underline mb-5 ">Tableau des pages d'admin</h3>
    <div class=" mt-5 me-2"> 

        <form action="../admin/includetableadmin.php" method="post" class="p-3 container ">
            <div class="form-group">
                <label for="" class="form-label fw-bold text-success">Titre de Table :</label>
                <input type="text" class="form-control" name="nv" placeholder="par exemple : navbar">
            </div>
            <div class="form-group">
                <label for="" class="form-label fw-bold text-success">Nom de fichier au VSC :</label>
                <input type="text" class="form-control" name="rfr" placeholder="par exemple : phpnav">
            </div>

            <input type="submit" value="Ajouter" class="btn btn-success my-3" name="sifat">
        </form>
    </div>


      <table class="table table-bordered border-dark mt-5 position-relative bg-white">
        <thead class="position-sticky top-0 ">
                <tr class="row ps-1">
                    <th class="col-4 ps-4">Titre de table</th>
                    <th class="col-6 ps-4">Iteniraire de fichier</th>
                    <th class="d-flex justify-content-center col-2">Options</th>
                    

                </tr>
            
            </thead>
               
            <tbody> 
                <?php
                    include ('../config.php');
                    $jibdata = "SELECT * FROM `admin_tables` ";
                    $dirlordre = mysqli_query($connect,$jibdata); 
                    while($row = mysqli_fetch_array($dirlordre)){
                ?>
                <form action="../admin/includetableadmin.php" method="POST">
                  <tr class="row ps-1">
                      <td class="col-4"><input type="text"  name="nav_edit" class="form-control" value="<?php echo $row['nav'] ?>" disabled></td>
                      <td class="col-6"><input type="text"  name="refer_edit" class="form-control" value="<?php echo $row['refer'] ?>" disabled></td>
                      <td class="col-2 d-flex justify-content-evenly align-items-center">
                        <a href="../admin/includetableadmin.php?delet=<?php echo $row['id']?>" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-trash-fill text-danger"></i></a>  <!--svg delete-->
                        <a type="button"  onclick="enableRow(this)"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-arrow-repeat text-primary"></i></a> <!--svg repair-->
                        <button type="submit" name="editer" class="rounded btn btn-link"><i class="bi bi-pencil-square text-warning"></i><!--svg edit--></button>
                        <input type="hidden" class="form-control" name="id_hidden" value="<?php echo $row['id']?>">
                      </td> 
                  </tr>
                </form>
            
                <?php
                }
                ?>
            </tbody>


        </table>
      

      </div>
    </div>
              <!--Button trigger offcanvas fin-->

 
  <script src="../js/Button_trigger_offcanvas.js"></script>  
  <script src="../js/edit_encours.js"></script>
            

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>


