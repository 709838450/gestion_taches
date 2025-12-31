<?php
$host = "localhost";
$dbname = "gestion_taches";
$user = "root";
$pass = "";


//? try catch sa permet de gerer les erreurs 
//? try permet de se connecter
//?catch permet de selectionner
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass); //? permet de creer un object qui va se connecter a la BD
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //? il gere les rapports d'erreurs 
} 
catch (PDOException $e) {
    die("Erreur connexion : " . $e->getMessage()); //? il va afficher le message d'erreur et arrete l'execution $getmesage = il retourne exactement le message d'erreur
}
?>
