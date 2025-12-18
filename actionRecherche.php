<?php
session_start();

if (!isset($_SESSION['id'])) {
    header('location:seConnecter.php');
    exit();
}

$search = isset($_POST['search']) ? trim($_POST['search']) : '';
$categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';

// Redirection avec paramètres GET
$params = [];

if ($search !== '') {
    $params[] = 'search=' . urlencode($search);
}

if ($categorie !== '' && $categorie !== 'all') {
    $params[] = 'categorie=' . urlencode($categorie);
}

$queryString = implode('&', $params);
header('Location: accueil.php' . ($queryString ? '?' . $queryString : ''));
exit();
?>