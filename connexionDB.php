<?php 
        // Rédirection des data vers la base de donnée "ecommerce".
        //Ce fichier gère la Connexion à la base de donnée MySQL 

    $userserver = "localhost";
    $username = "root";
    $password = "";
    $dbname ="ecommerce";


    $conn = mysqli_connect($userserver, $username , $password,$dbname);




?>