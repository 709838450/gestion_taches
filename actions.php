<?php
include 'db.php';
session_start();

// 1. AJOUTER
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    $stmt = $pdo->prepare("INSERT INTO taches (titre, description, status, user_id)
                           VALUES (:titre, :description, :status, :uid)");
    $stmt->execute([
        'titre'       => $_POST['titre'],
        'description' => $_POST['description'],
        'status'      => $_POST['statut'],   // valeur du <select>
        'uid'         => $_SESSION['user_id']
    ]);
    header("Location: index.php");
    exit;
}

// 2. SUPPRIMER
if (isset($_GET['supprimer'])) {
    $stmt = $pdo->prepare("DELETE FROM taches WHERE id = :id");
    $stmt->execute(['id' => $_GET['supprimer']]);
    header("Location: index.php");
    exit;
}

// 3. RÉCUPÉRER POUR MODIFIER
$tache_a_modifier = null;
if (isset($_GET['modifier'])) {
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE id = :id");
    $stmt->execute(['id' => $_GET['modifier']]);
    $tache_a_modifier = $stmt->fetch(PDO::FETCH_ASSOC);
}

// 4. MODIFIER
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'modifier') {
    $stmt = $pdo->prepare("UPDATE taches 
                           SET titre = :titre, description = :description, status = :status 
                           WHERE id = :id");
    $stmt->execute([
        'titre'       => $_POST['titre'],
        'description' => $_POST['description'],
        'status'      => $_POST['statut'],   // valeur du <select>
        'id'          => $_POST['id']
    ]);
    header("Location: index.php");
    exit;
}

// 5. RÉCUPÉRER LISTE DES TACHES
// Si admin → toutes les tâches, sinon → seulement celles de l’utilisateur connecté
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $taches = $pdo->query("SELECT * FROM taches ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare("SELECT * FROM taches WHERE user_id = :uid ORDER BY id DESC");
    $stmt->execute(['uid' => $_SESSION['user_id']]);
    $taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
}