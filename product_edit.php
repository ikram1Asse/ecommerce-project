<?php
// product_edit.php - shows edit form on GET and handles update on POST
session_start();
if(!isset($_SESSION['id'])){ header('location: login.php'); exit(); }
include __DIR__ . '/config/db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // handle update
    $code_article = intval($_POST['id']);
    $categorie = $_POST['categorie'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $ref = $_POST['ref'] ?? '';
    $nompro = $_POST['nompro'] ?? '';
    $marque = $_POST['marque'] ?? '';

    if(!empty($categorie) && !empty($prix) && !empty($ref) && !empty($nompro) && !empty($marque)){
        // handle optional photo
        $photoName = null;
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK){
            $photo = $_FILES['photo'];
            $baseName = pathinfo($photo['name'], PATHINFO_FILENAME);
            $ext = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
            $safeBase = preg_replace('/[^A-Za-z0-9_-]/', '_', $baseName);
            $photoName = $safeBase . '_' . time() . '.' . $ext;
            $uploadDir = __DIR__ . '/assets/images';
            if(!is_dir($uploadDir)) @mkdir($uploadDir,0755,true);
            move_uploaded_file($photo['tmp_name'], $uploadDir . DIRECTORY_SEPARATOR . $photoName);
        }

        if($photoName){
            $req = "UPDATE articles SET categorie=?, ref=?, nompro=?, marque=?, prix=?, photo=? WHERE id=? AND id_vendeur=?";
            $pdo->prepare($req)->execute([$categorie, $ref, $nompro, $marque, $prix, $photoName, $code_article, $_SESSION['id']]);
        } else {
            $req = "UPDATE articles SET categorie=?, ref=?, nompro=?, marque=?, prix=? WHERE id=? AND id_vendeur=?";
            $pdo->prepare($req)->execute([$categorie, $ref, $nompro, $marque, $prix, $code_article, $_SESSION['id']]);
        }
        header('location: index.php?msg=updated');
        exit();
    } else {
        header('location: product_edit.php?id='.$code_article.'&err=1');
        exit();
    }
}

$article = null;
if(isset($_GET['id'])){
    $code = intval($_GET['id']);
    $stmt = $pdo->prepare('SELECT * FROM articles WHERE id = ? AND id_vendeur = ? LIMIT 1');
    $stmt->execute([$code, $_SESSION['id']]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);
    if(!$article){ echo "Article introuvable !"; exit(); }
} else {
    echo "Pas d'article spécifié !"; exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
    <title>Modifier</title>
</head>
<body>
    <?php include 'topbar.php'; ?>
    <div class="container">
        <form action="product_edit.php" class="form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($article['id']); ?>">
            <select name="categorie">
                <option value="Ordinateur" <?php if($article['categorie']=='Ordinateur') echo 'selected'; ?>>Ordinateur</option>
                <option value="Téléphone" <?php if($article['categorie']=='Téléphone') echo 'selected'; ?>>Téléphone</option>
                <option value="Tablette" <?php if($article['categorie']=='Tablette') echo 'selected'; ?>>Tablette</option>
                <option value="Accessoire" <?php if($article['categorie']=='Accessoire') echo 'selected'; ?>>Accessoire</option>
            </select>
            <input type="text" name="ref" placeholder="Reference" value="<?php echo htmlspecialchars($article['ref']); ?>">
            <input type="text" name="nompro" placeholder="Nom produit" value="<?php echo htmlspecialchars($article['nompro']); ?>">
            <input type="text" name="marque" placeholder="Marque" value="<?php echo htmlspecialchars($article['marque']); ?>">
            <input type="text" name="prix" placeholder="Prix" value="<?php echo htmlspecialchars($article['prix']); ?>">
            <input type="file" name="photo">
            <button type="submit" name="modifier">Modifier</button>
        </form>
        <a href="index.php" class="btn">Retour</a>
    </div>
    <script src="assets/theme.js"></script>
</body>
</html>
