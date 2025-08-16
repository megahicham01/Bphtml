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
                          
               
                <form action="includeinfouser.php" method="POST" enctype="multipart/form-data" id="editForm" >

                    <!--informations supplimentaires-->

                        <h3>informations supplimentaires</h3>

                    <div class="form-group">
                        <label for="maitre" class="form-label identifiant fw-bold">votre maitre: Qui t'a appris le métier?</label>
                        <input type="text" id="maitre" name="maitre" class="form-control p-3" value="<?php echo $_SESSION['maitre'] ?>" disabled  >
                        <input class="form-control" type="text" name="id_user"  value="<?php echo $_SESSION['id_user']?>" hidden >
                    </div>  
                    <div class="form-group">
                        <label for="description" class="form-label identifiant fw-bold"> Description</label>
                        <textarea class="form-control font-size-small" name="description" disabled><?php echo $_SESSION['description'] ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="video" class="form-label identifiant fw-bold"> Ajoutez un video que ne depasse pas 30 seconds lors de l'exécution de votre métier</label>
                        <div class="card ratio ratio-1x1" style="width: 12rem;"> 
                            <video class="card-img"  autoplay loop muted ;>
                                <source src="<?php echo $_SESSION['video'] ?>" type="video/mp4">
                            </video>
                        </div>
                        <input type="file" id="video" name="video" accept="image/*" style="display: none;" value="<?php echo $_SESSION['video'] ?>" required disabled>
                            <!-- أيقونة اختيار الصورة -->
                        <label for="video" style="cursor: pointer;">
                            <i class="bi bi-plus-square-dotted" style="font-size: 2rem; color: #ff8800ff;"></i>
                        </label>
                    </div>
                    <div class="form-group row d-flex justify-content-around">
                        <button type="button"  onclick="enableRow(this)" class="btn btn-outline-success d-flex justify-content-center fw-bold my-3 col-4"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;" >Modifier les données</button>
                        <button type="submit" name="editer_supp" class="rounded btn btn-outline-primary d-flex justify-content-center fw-bold my-3 col-2"  style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">Executer</button>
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

<script src="../js/bloquevideo.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  


</body>
</html>
<?php
}
?>