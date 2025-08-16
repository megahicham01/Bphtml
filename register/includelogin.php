<?php
include '../config.php';
$email_login = $_POST['email'];
$pass_login = $_POST['pass'];
session_start();
if (isset($_POST['sent'])) {
    // تصحيح الاستعلام مع استخدام `id_user` للربط بين users و produit
    $sql = "SELECT 
                `users`.`id` AS `user_id`, `users`.`id_user`, `users`.`name`, `users`.`tele`, `users`.`email`, `users`.`pass`, 
                `users`.`metier`, `users`.`image` AS `user_image`, `users`.`adresse`, `users`.`ville`, 
                `users`.`maitre`, `users`.`description` AS `user_desc`, `users`.`video`, `users`.`date_login`, 
                `produit`.`id_produit` AS `produit_id`, `produit`.`id_user` AS `produit_user_id`, 
                `produit`.`titre`, `produit`.`description`, `produit`.`prix`, 
                `produit`.`date_modification`, `produit`.`categorie` 
            FROM `users` 
            LEFT JOIN `produit` ON `users`.`id_user` = `produit`.`id_user` 
            WHERE `users`.`email` = '$email_login' AND `users`.`pass` = '$pass_login'";

    $resultat = mysqli_query($connect, $sql);

    // التحقق من نجاح الاستعلام
    if (!$resultat) {
        die("خطأ في الاستعلام: " . mysqli_error($connect)); // يعرض الخطأ إذا وجد
    }

    if (mysqli_num_rows($resultat) > 0) {
        $row = mysqli_fetch_array($resultat);

        // تخزين بيانات المستخدم في الجلسة
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['id_user'] = $row['id_user']; 
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['pass'] = $row['pass'];
        $_SESSION['tele'] = $row['tele'];
        $_SESSION['profil'] = $row['user_image']; 
        $_SESSION['adresse'] = $row['adresse'];
        $_SESSION['ville'] = $row['ville'];
        $_SESSION['metier'] = $row['metier'];
        $_SESSION['maitre'] = $row['maitre'];
        $_SESSION['description'] = $row['user_desc']; 
        $_SESSION['video'] = $row['video'];
        $_SESSION['date_login'] = $row['date_login'];

       
            $_SESSION['produit_id'] = $row['produit_id'];
            $_SESSION['produit_user_id'] = $row['produit_user_id']; 
            $_SESSION['titre'] = $row['titre'];
            $_SESSION['produit_desc'] = $row['description'];
            $_SESSION['prix'] = $row['prix'];
            $_SESSION['categorie'] = $row['categorie'];
            $_SESSION['date_modification'] = $row['date_modification'];
        }

        // التوجيه إلى الصفحة المطلوبة
        header('Location: ../dashboard_user/info_pers.php');
        exit;
    } else {
        // إذا لم يتم العثور على المستخدم
        header('Location: login.php');
        exit;
    }

