<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jihad produits</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" href="../logo/SoukArtisan.png" type="image/x-jpg">
    <!-- script ajax modal  -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-secondary bg-opacity-10">
        <?php
            include "navbar.php"; 
        ?> 
    <div class="d-flex align-items-center container"><img src="../logo/SoukArtisan.png" style="height: 2rem;"><hr class="w-100"> <img src="../logo/SoukArtisan.png" style="height: 2rem;"></div> <!--Logo-->            
    <section class="container mb-5">
        <div class="d-flex justify-content-center mb-3"><h4 class="radley-regular">L'élégance qui naît de l'artisanat.</h4></div>
        <div class="section-respo g-4">
        <?php
            include '../config.php';
            $select_pr = "SELECT * FROM `produit` ORDER BY id_produit DESC";  // الاستعلام الأساسي

            // التحقق من وجود عملية بحث
            if (isset($_POST['search'])) {
                $categorie = $_POST['search_categorie'];
                $ville = $_POST['search_ville'];
                $word = trim($_POST['word']);  // الحصول على نص البحث
                $word = trim(mb_strtolower($word));   // تحويل النص إلى حروف صغيرة
                $word = "%$word%";

                // بناء الاستعلام الأساسي
                $select_pr = "SELECT * FROM `produit` WHERE 1=1";  // الاستعلام يبدأ مع شرط ثابت

                // إضافة الشروط إلى الاستعلام إذا كانت هناك قيمة محددة
                if ($categorie !== "catégorie الصنف") {
                    $select_pr .= " AND `categorie` LIKE '$categorie'";
                }
                if ($ville !== "ville المدينة") {
                    $select_pr .= " AND `ville` LIKE '$ville'";
                }
                if ($word !== "") {
                    $select_pr .= " AND (`titre` LIKE '$word' OR `description` LIKE '$word')";
                }
                // ترتيب النتائج
                $select_pr .= " ORDER BY id_produit DESC";  // ترتيب النتائج
            }
            // تنفيذ الاستعلام
        $restore_pr = mysqli_query($connect, $select_pr);
            while ($row_pr = mysqli_fetch_array($restore_pr)) {
        $id_produit = $row_pr['id_produit'];

        // جلب الصور المرتبطة بهذا المنتج، مع إعطاء أولوية للصورة الرئيسية
        $get_images = "SELECT * FROM produit_images WHERE id_produit = '$id_produit' ORDER BY is_main DESC";
        $images_result = mysqli_query($connect, $get_images);

        // تخزين الصور في مصفوفة
        $images = [];
        while ($img = mysqli_fetch_assoc($images_result)) {
            $images[] = $img['image_destination'];
        }
        ?>
        <?php
            include "cardimage.php"; 
        ?>
                        
        <?php
        };
        ?> 
        
        
        <!-- modal -->

         <?php
            include "modalpr.php"; 
        ?>
                <!-- fin modal -->
        </div>
    </section>

    <?php
        include "footer.php"; 
    ?>

    <?php
        include "scriptjs.php"; 
    ?>
</body>
</html>