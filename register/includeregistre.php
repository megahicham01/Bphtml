
// produit variables:

//1 data-count (order)
//3 data-title (title)
//4 data-descr (description)

//2 data-src (image)



// products variables:

//2 alt     (altitude)
//3 h5_title    (title)
//4 p_desc  (description)
//5 p_prix  (price)

//1 src (image) 
<?php

include '../config.php';



            /*button_register in register/index.php */
if(isset($_POST['button_register'])){
    $name = $_POST['name'];
    $tele = $_POST['tele'];
    $mail = $_POST['email'];
    $pass = $_POST['pass'];
    $metier = $_POST['metier'];

    date_default_timezone_set('UTC'); 
    $id_user = date("ymdHis");
    
    $insert = "INSERT INTO `register` (`name`,`tele`, `email`, `pass`, `metier` , `id_user`) 
            VALUES ('$name','$tele', '$mail', '$pass', '$metier', '$id_user')";

    $result_register = mysqli_query($connect, $insert);

    if ($result_register) { 
        header('location:index.php'); 
    }
    else {
        echo "error";
    }
}


?>









