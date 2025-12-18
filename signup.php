<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="assets/style.css">
        <title>Signup</title>
    </head>
    <body>
        <?php include 'topbar.php'; ?>
        <div class="container">
            <form action="actionInscriptionVendeur.php" class="form" method="post">
                <input type="text" name="nom" placeholder="Nom" value="<?php echo isset($_GET['nom'])?htmlspecialchars($_GET['nom']):''; ?>">
                <input type="text" name="prenom" placeholder="Prénom" value="<?php echo isset($_GET['prenom'])?htmlspecialchars($_GET['prenom']):''; ?>">
                <input type="text" name="login" placeholder="Login" value="<?php echo isset($_GET['login'])?htmlspecialchars($_GET['login']):''; ?>">
                <input type="password" name="psw" placeholder="Password">
                <button type="submit" name="valider">Valider</button>
            </form>
            <a href="login.php">Se connecter</a>
            <div class="err">
                <?php
                    if(isset($_GET['err'])){
                        switch ($_GET['err']) {
                            case '1':
                                echo '<p>Merci de tout remplir!!</p>';
                                break;
                            case '2':
                                echo '<p>Créer un compte!!</p>';
                                break;
                            default:
                                echo '<p>Compte créé</p>';
                                break;
                        }
                    }
                ?>
            </div>
        </div>
        <script src="assets/theme.js"></script>
    </body>
</html>
