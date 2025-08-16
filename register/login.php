<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jihad</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="../logo/SoukArtisan.png" type="image/x-jpg">

</head>
<body class="bg-light bg-opacity-20">    
      
    <?php
        include "nav_no_search.php"; 
    ?>

            
        <section class="container w-75 border rounded p-5 mb-3 mx-auto bg-light bg-opacity-75">
    
            <div class="col-8 mx-auto">
                <h1 class="text-center text-decoration-underline pb-2 radley-regular">Connexion</h1>
                
                <form action="includelogin.php" method="POST" class="ps-3">
                    <div class="form-group">
                        <label for="" class="form-labe identifiant fw-bold radley-regular-p col-8"> Identifiant:</label>
                        <input type="text" name="email" class="form-control p-2 w-75 rounded radley-regular-p" placeholder="أدخل البريد الإلكتروني الخاص بك">
                    </div>
    
                    <div class="form-group py-4">
                        <label for="" class="form-label identifiant fw-bold radley-regular-p"> Mot de passe :</label>
                        <input type="password" name="pass" class="form-control p-2 w-75 rounded" placeholder="*************">
                    </div>
                    <button type="submit" name="sent" class="rounded-pill btn btn-lg btn-outline-warning d-flex mx-auto fw-bold">Connexion</button>

                </form>
    
                <p class="mt-4 radley-regular-p">Vous n’avez pas de compte! <a href="index.php" class="text-decoration-none  radley-regular">inscrivez-vous ici.</a></p>
    
            </div>
    
          </section>
    </section>

    

    <footer class="row d-flex justify-content-around">
        <div class="col-3 div_footer">
            <ul class="list-unstyled">
                <li class="ullistfooter">Achat sur le magasin Jihad</li>
                <li class="listfooter">Comment ça marche</li>
                <li class="listfooter">Livraison</li>
                <li class="listfooter">Retours</li>
                <li class="listfooter">contacter les vendeurs</li>
                <li class="listfooter">Qestions sur les achats</li>
            </ul>
        </div>
        <div class="col-3 div_footer">
            <ul class="list-unstyled">
                <li class="ullistfooter">Vendre sur le magasin Jihad</li>
                <li class="listfooter">Ouvrir un magasin sur Jihad</li>
                <li class="listfooter">Aide & Support</li>
                <li class="listfooter">Pourquoi vendre sur le magasin Jihad</li>
                <li class="listfooter">L’alternative marocaine à Etsy</li>
                <li class="listfooter">Abonnez-vous aux conseils du vendeur</li>
            </ul>
        </div>
        <div class="col-3 div_footer">
            <ul class="list-unstyled">
                <li class="ullistfooter">À propos du magasin Jihad</li>
                <li class="listfooter">Le magasin Jihad Store</li>
                <li class="listfooter">Contactez-nous</li>
                <li class="listfooter">Politique de confidentialité</li>
                <li class="listfooter">Condition d'utilisation</li>
                <li class="listfooter">Contact presse</li>
            </ul>
        </div>
        <p class="col-12 copyright d-flex justify-content-center mb-0 text-white">copyright hicham zghoudi 2025.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<!-- Bootstrap JS + Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

