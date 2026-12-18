<?php 
    $host = "localhost";
    $username = "crud_user";
    $password = "6896root";
    $dbname = "workshop";

    $conn = mysqli_connect($host, $username, $password, $dbname);

    // Vérification de la connexion
    if (!$conn) {
        die("Échec de la connexion : " . mysqli_connect_error());
    }
    // Définir l'encodage en UTF-8 (utf8mb4 gere aussi les emojis)
    mysqli_set_charset($conn, "utf8mb4");
?>