<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jihad</title>
    <link rel="stylesheet" href="../style.css?v=<?php echo time(); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="icon" href="../logo/SoukArtisan.png" type="image/x-jpg">

</head>
<body class="bg-light bg-opacity-20">    


    <?php
        include "nav_no_search.php"; 
    ?>
        <section class="container w-75 border rounded p-5 mb-3 mx-auto bg-light bg-opacity-75">
    
            <div class="col-8 mx-auto">
                <h1 class="text-decoration-underline text-center d-block">S'inscrire</h1>
                <form action="includeregistre.php" method="POST">
                    <div class="form-group">
                        <label for="name" class="form-label identifiant fw-bold"> Nom Complet:</label>
                        <input type="text" id="nam" name="name" class="form-control p-3" placeholder="أدخل اسمك الكامل" required>
                    </div>
                    <div class="form-group">
                        <label for="telephone" class="form-label identifiant fw-bold"> Numéro de téléphone:</label>
                        <input type="text" id="telephone" name="tele" class="form-control p-3" placeholder="إدخال رقم هاتفك" required>
                    </div>
                    <div class="form-group py-3">
                        <label for="mail" class="form-label identifiant fw-bold"> Email:</label>
                        <input type="email" id="mail" name="email" class="form-control p-3" placeholder="email@gmail.com إدخال عنوانك البريدي">
                    </div>
                    <div class="form-group">
                        <label for="passw" class="form-label identifiant fw-bold"> Mot de passe:</label>
                        <input type="password" id="passw" name="pass" class="form-control p-3" placeholder="***********" required>
                    </div>
                    <div class="form-group col-6">
                        <label for="" class="form-label identifiant fw-bold">Section du métier :</label>
                        <select id="select_handicraft" class="form-select" aria-label="Handicraft Select Options" name="metier" required>
                            <option selected>Choix du métier    اختيار الحرفة</option>
                            <option value="carrelage">Carrelage    الزليج </option>
                            <option value="textile">textile    نسيج</option>
                            <option value="cuir"> Cuir    جلد</option>
                            <option value="ferronnerie">Ferronnerie    صناعة المعادن</option>
                            <option value="céramique">Céramique    الفخار</option>
                            <option value="boiseries">Boiseries    الخشب</option>
                            <option value="or et argent">Or et Argent    ذهب وفضة</option>
                            <option value="laine">Laine    صوف</option>
                            <option value="broderie">Broderie    حياكة</option>
                            <option value="verrerie">Verrerie    صناعة الزجاج</option>
                            <option value="maçonnerie">Maçonnerie    العمل بالحجر</option>
                            <option value="canne">Canne    قصب السكر</option>
                            <option value="artisanat en papier">Artisanat en papier    فن الورق</option>
                            <option value="produits naturels">Produits naturels    منتجات طبيعية</option>
                        </select>
                    </div>
                    <!-- زر فتح النافذة المنبثقة -->
            <button type="button" class="btn btn-success d-flex mx-auto fw-bold mt-3" data-bs-toggle="modal" data-bs-target="#ModalInscription">
                Inscription
            </button>

            <!-- النافذة المنبثقة -->
            <div class="modal fade" id="ModalInscription" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Inscription</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h5 class="d-flex justify-content-end">المرجو التأكد من صحة معلوماتك قبل التأكيد</h5>
                        </div>
                        <p class="mt-5 d-flex justify-content-end">سيتم معالجة طلبكم وإرسال رسالة الموافقة على تسجيلكم إلى رقم هاتفكم أو بريدكم الإلكتروني في غضون 7 أيام كحد أقصى. نشكركم على تسجيلكم.</p>
                        <div class="modal-footer">
                            <!-- زر التأكيد الذي يرسل البيانات ويغلق النافذة تلقائيًا -->
                            <button type="submit" name="button_register" class="rounded-pill btn btn-success btn-lg btn-outline-warning" onclick="closeModal()">Confirmer l'inscription</button>
                            <!-- زر العودة -->
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Retour</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- سكربت لغلق النافذة تلقائيًا بعد الضغط على زر التأكيد -->
            
            <!-- ربط ملف JavaScript الخارجي -->
            <script src="../js/modaljs.js"></script>


                </form>                     
            </div>
            <div class="mt-1">
                    <p class="my-4 radley-regular-p">j'ai un compte! <a href="login.php" class="text-decoration-none  radley-regular">connectez-vous ici.</a></p>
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

