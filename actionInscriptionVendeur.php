<?php
include __DIR__ . '/config/db.php';

if(isset($_POST['valider'])){
    $nom    = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $login  = trim($_POST['login'] ?? '');
    $psw    = trim($_POST['psw'] ?? '');

    if($nom !== '' && $prenom !== '' && $login !== '' && $psw !== '') {
        try {
            $req = $pdo->prepare('INSERT INTO vendeurs (nom, prenom, login, psw) VALUES (?,?,?,?)');
            $req->execute(array($nom,$prenom,$login,password_hash($psw, PASSWORD_DEFAULT)));
            header('Location: signup.php?err=3');
            exit();
        } catch(PDOException $e) {
            error_log('InscriptionVendeur error: ' . $e->getMessage());
            header('Location: signup.php?err=4');
            exit();
        }
    }
    else{
        header('Location: signup.php?err=1&nom='.$nom.'&prenom='.$prenom.'&login='.$login);
        exit();
    }
}
else
    header('Location: signup.php?err=2');
    exit();

?>
