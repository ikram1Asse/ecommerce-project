<?php
session_start();
if(isset($_SESSION['id'])){
    include __DIR__ . '/config/db.php';
    $code = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($code > 0) {
        // delete file if exists
        $stmt = $pdo->prepare('SELECT photo FROM articles WHERE id = ? LIMIT 1');
        $stmt->execute([$code]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row && !empty($row['photo'])){
            $path = __DIR__ . '/assets/images/' . $row['photo'];
            if(file_exists($path)) @unlink($path);
        }
        $req = 'DELETE FROM articles WHERE id = ? AND id_vendeur = ?';
        $pdo->prepare($req)->execute([$code, $_SESSION['id']]);
    }
    header('location: index.php');
}
else
    header('location: login.php');

?>
