<?php
$host="localhost";
$user="root";
$pass="";
$db="jihad";

$connect=mysqli_connect($host,$user,$pass,$db);
if(!$connect){
    echo ("erreur de connexion");
}
?>


