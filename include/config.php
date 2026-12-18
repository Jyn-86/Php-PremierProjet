<?php 
    $host = "localhost";
    $username = "crud_user";
    $password = "6896root";
    $dbname = "workshop";

    $con = mysqli_connect($host, $username, $password, $dbname);

    // Vérification de la connexion
    if (!$con) {
        die("Échec de la connexion : " . mysqli_connect_error());
    }

    echo "Connexion réussie !";
    // Définir l'encodage en UTF-8 (utf8mb4 gere aussi les emojis)
    mysqli_set_charset($con, "utf8mb4");
?>