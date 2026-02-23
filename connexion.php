<?php
// connexion.php – Connexion à la base de données epp2024

$hostname = "localhost";
$username = "root";
$password = "";  // Modifie si tu as un mot de passe
$database = "rapido";

 

$connexion = mysqli_connect(hostname: $hostname, username: $username, password: $password, database: $database);


// Vérifier la connexion
if(!$connexion) {
    die("Connexion échouée: " . mysqli_connect_error());
}

?>