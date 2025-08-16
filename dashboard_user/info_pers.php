<?php
session_start();
if(!isset($_SESSION['email'])){
    header("location:../register/login.php");
}  else{
?>


<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jihad</title>
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="../logo/SoukArtisan.png" type="image/x-jpg">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


</head>
<body class="bg-light bg-opacity-20">          
    <!-- الشريط الجانبي (Sidebar) -->
    <?php
        include ('sidebar.php');               
    ?>

      
        <section class="container w-75 border rounded p-5 mb-3 mx-auto bg-light bg-opacity-75">
            <div class="col-8 mx-auto">
                            <!--card d'utilisateur-->
                    
                <div class="card mb-5" style="width: 18rem; "> 
                    <div class="card-body ">
                        <p class="card-text">Salut <?php echo $_SESSION['name'] ?></p>
                    
                        <?php
                        include '../config.php';
                        $id_user = $_SESSION['id_user'];
                        $select_img = "SELECT * FROM `users` WHERE `id_user` = '$id_user'";
                        $restore_img = mysqli_query($connect, $select_img);
                        while($row_img = mysqli_fetch_array($restore_img)){
                        ?>  
                        <div class="ratio ratio-1x1">                
                            <img src="<?php echo $row_img['image'] ?>" alt="image" class=" rounded">
                        </div>
                        <?php
                        }
                        ?>
                    </div>
                </div>


                <form action="includeinfouser.php" method="POST" enctype="multipart/form-data" id="editForm" >
                
                <h3 class="card-text">Les informations personnels</h3>
                
                    <!--informations -->
                    <div class="form-group">
                        <label for="name" class="form-label identifiant fw-bold"> Nom Complet:</label>
                        <input type="text" id="nam" name="name" class="form-control p-3 font-size-small " value="<?php echo $_SESSION['name'] ?>" disabled required>
                        <input class="form-control" type="text" name="id_user"  value="<?php echo $_SESSION['id_user']?>" hidden >
                    </div>
                    <div class="form-group">
                        <label for="telephone" class="form-label identifiant fw-bold "> Numéro de téléphone:</label>
                        <div class="d-flex border rounded">
                            <p class="d-flex my-auto me-1 font-size-small ">+212</p><input type="text" id="telephone" name="tele" class="form-control p-3  font-size-small " value="<?php echo $_SESSION['tele'] ?>" disabled required>
                        </div>
                    </div>
                    <div class="form-group py-3">
                        <label for="mail" class="form-label identifiant fw-bold"> Email:</label>
                        <input type="email" id="mail" name="email" class="form-control p-3 font-size-small" value="<?php echo $_SESSION['email'] ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label for="passw" class="form-label identifiant fw-bold"> Mot de passe:</label>
                        <input type="password" id="passw" name="pass" class="form-control p-3 font-size-small " placeholder="ghandiro mn ba3d verification b sms wats" >
                    </div>
                    <div class="form-group col-6">
                        <label for="" class="form-label identifiant fw-bold">Section du métier :</label>
                        <select id="select_handicraft" class="form-select font-size-small " aria-label="Handicraft Select Options" name="metier" >
                            <option selected><?php echo $_SESSION['metier'] ?></option>
                            <?php
                                include "../admin/products_globale/selectcategorie.php";
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="description" class="form-label identifiant fw-bold"> Adresse</label>
                        <textarea class="form-control font-size-small" name="adresse" disabled><?php echo $_SESSION['adresse'] ?></textarea>
                    </div>
                    <div class="form-group col-6">
                        <label for="select_ville" class="form-label identifiant fw-bold ">Choisir votre Ville</label>
                        <select id="select_ville" class="form-select font-size-small" aria-label="choisir une ville" name="ville" >
                            <option selected><?php echo $_SESSION['ville'] ?></option>
                            <?php
                                include "../admin/products_globale/selectville.php";
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="image" class="form-label identifiant fw-bold"> Votre photo de profil</label>
                        <input type="file" id="image" name="image" accept="image/*" style="display: none;"  disabled>
                            <!-- أيقونة اختيار الصورة -->
                        <label for="image" style="cursor: pointer;">
                            <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #007bff;"></i>
                        </label>
                    </div>
                    <div class="form-group row d-flex justify-content-around">
                        <button type="button"  onclick="enableRow(this)" class="btn btn-outline-success d-flex justify-content-center fw-bold my-3 col-4"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" >Modifier les données</button>
                        <button type="submit" name="editer_pers" class="rounded btn btn-outline-primary d-flex justify-content-center fw-bold my-3 col-2"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">Executer</button>
                        <input type="hidden" class="form-control" name="id_hidden" value="<?php echo $_SESSION['id']?>">
                    </div>
                    
                </form>   
                               
            </div>
                    
        </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<!-- Bootstrap JS + Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="../js/Button_trigger_offcanvas.js"></script>  
<script src="../js/edit_dash_pers.js"></script>
<script src="../js/actualisationpage.js"></script>
<script src="../js/buttonopenclosed.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  


</body>
</html>
<?php
}
?>