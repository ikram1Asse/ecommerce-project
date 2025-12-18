<?php
// product_add.php - handles add article
session_start();
if(!isset($_SESSION['id'])) header('location: login.php');

$categorie = isset($_POST['categorie']) ? trim($_POST['categorie']) : '';
$ref = isset($_POST['ref']) ? trim($_POST['ref']) : '';
$nompro = isset($_POST['nompro']) ? trim($_POST['nompro']) : '';
$marque = isset($_POST['marque']) ? trim($_POST['marque']) : '';
$prix = isset($_POST['prix']) ? trim($_POST['prix']) : '';

if ($categorie === '' || $ref === '' || $nompro === '' || $marque === '' || $prix === '') {
    header('Location: index.php?err=2');
    exit();
}

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.php?err=3');
    exit();
}

$nomPhoto = $_FILES['photo']['name'];
$nomPhoto_tmp = $_FILES['photo']['tmp_name'];
$extension = strtolower(pathinfo($nomPhoto, PATHINFO_EXTENSION));
$allowed = ['png','jpg','jpeg','gif'];
if (!in_array($extension, $allowed)) {
    header('Location: index.php?err=4');
    exit();
}

$uploadDir = __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images';
if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);

$baseName = pathinfo($nomPhoto, PATHINFO_FILENAME);
$safeBase = preg_replace('/[^A-Za-z0-9_-]/', '_', $baseName);
$newName = $safeBase . '_' . time() . '.' . $extension;
$destPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;

if (!move_uploaded_file($nomPhoto_tmp, $destPath)) {
    header('Location: index.php?err=5');
    exit();
}

try {
    include __DIR__ . '/config/db.php';
    $req = 'INSERT INTO articles (categorie, ref, nompro, marque, prix, photo, id_vendeur) VALUES (?,?,?,?,?,?,?)';
    $stmt = $pdo->prepare($req);
    $stmt->execute([$categorie, $ref, $nompro, $marque, $prix, $newName, $_SESSION['id']]);
    header('Location: index.php?err=1');
    exit();
} catch (Exception $e) {
    if (file_exists($destPath)) @unlink($destPath);
    error_log('AddArticle error: ' . $e->getMessage());
    header('Location: index.php?err=6');
    exit();
}

?>
