<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta titre="viewport" content="width=device-width, initial-scale=1.0">
    <title>SLIDE JIHAD</title>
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

              <!--slides debut-->
  
  <div class="col-10" id="users_encours">
    <h3 class="text-white d-flex justify-content-center text-decoration-underline mb-5 ">Ajout image pour slide</h3>
    <div class=" mt-5 me-2"> 
    <div class="container col-8">
    <form action="includeslide.php" method="POST" enctype="multipart/form-data" class="p-3 container ">
      <div class="row">
        <div class="form-group col-6">
          <label for="" class="form-label fw-bold text-success" >L'ordre d'image</label>
          <input type="text" placeholder="Entrer l'ordre d'image par exemple 1 (doit être inférieur à 13) " class="form-control"  name="data_count" min="1" max="13" required>
        </div>
        <div class="form-group col-6">
          <label for="" class="form-label fw-bold text-success" >Titre d'image</label>
          <input type="text" placeholder="Taper titre d'image" class="form-control"  name="data_title">
        </div>    
        <div class="form-group col-12">
          <label for="" class="form-label fw-bold text-success" >Description d'image</label>
          <input type="text" placeholder="Taper description d'image" class="form-control"  name="data_descr">
        </div>    
      </div>
      <div class="form-group mt-3">
        <label for="" class="form-label fw-bold text-success" >L'image affiche</label>
        <input type="file" class="form-control"  name="data_src">        
      </div>

      <button type="submit" name="ajouter" class="btn btn-success d-block m-auto mt-3 w-25">Ajouter</button>
    </form>
    </div>
    
    <div class="d-flex align-items-end">
      <table class="container table table-bordered border-dark position-relative me-1 ">
        <thead class="position-sticky top-0">
            <tr class="row">
          <th class="col-1" scope="col">Ordre</th>
          <th class="col-2" scope="col">Date de modification</th>
          <th class="col-2" scope="col">Titre</th>
          <th class="col-3" scope="col">Description</th>
          <th class="col-3" scope="col">image</th>
          <th class="col-1 d-flex justify-content-center" scope="col" >Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
          include '../../config.php';
          $select = "SELECT * FROM `slide`";
          $restore = mysqli_query($connect,$select);
          while($row = mysqli_fetch_array($restore)){
        ?>
        <form action="includeslide.php" method="POST" enctype="multipart/form-data">
          <tr class="row" id="slide">
            <td class="col-1"><input type="text"  class="form-control"  name="ordre_edit" value="<?php echo $row['ordre'] ?>" min="1" max="13" disabled></td>
              <td class="col-2"><?php echo $row['date_modification'] ?></td>
              <td class="col-2"><textarea class="form-control font-size-small" name="titre_edit" disabled><?php echo $row['titre'] ?></textarea></td>
              <td class="col-3"><textarea class="form-control font-size-small" name="descr_edit" disabled><?php echo $row['description'] ?></textarea></td>
              <td class="col-3"><!--image a modifie--> 
                  <img src="<?php echo $row['image']?>" alt="" style="width: 120px;"  width = "100px" >
                  <input type="file" class="form-control"  name="image_edit" value="<?php echo $row['image'] ?>" style="font-size: 0.75rem; padding: 2px; height: 30px;"></td>
              <td class="col-1 d-flex justify-content-evenly align-items-center">
                            <a href="includeslide.php?delet=<?php echo $row['id']?>" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-trash-fill text-danger"></i></a>  <!--svg delete-->
                            <a type="button"  onclick="enableRow(this)"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" ><i class="bi bi-arrow-repeat text-primary"></i></a> <!--svg repair-->
                            <button type="submit" name="button_modif" class="rounded btn btn-link"><i class="bi bi-pencil-square text-warning"></i><!--svg edit--></button>
                            <input type="hidden" class="form-control" name="id_hidden" value="<?php echo $row['id']?>">
              </td> 
          </tr>
        </form>
        <?php
        };

        ?>
      </tbody>
    </table>
    </div>

  </div>
                  <!--slides fin-->


  <script src="../../js/Button_trigger_offcanvas.js"></script>  
  <script src="../../js/edit_encours.js"></script>
  



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>