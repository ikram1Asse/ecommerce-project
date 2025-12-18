<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="assets/style.css">
        <title>Login</title>
    </head>
    <body>
        <?php include 'topbar.php'; ?>
        <div class="container">
            <form action="actionSeConnecter.php" class="form" method="post">
                <input type="text" name="login" placeholder="Login">
                <input type="password" name="psw" placeholder="Password">
                <button type="submit" name="seConnecter">Se connecter</button>
            </form>
            <div class="err">
                <?php
                    if(isset($_GET['err'])){
                        if($_GET['err'] == 1)
                            echo '<p>login/psw incorrect</p>';
                        else if($_GET['err'] == 2)
                            echo '<p>Merci de renseigner login et mot de passe</p>';
                        else if($_GET['err'] == 3)
                            echo '<p>Erreur serveur</p>';
                    }
                ?>
                <p><a href="signup.php">Créer un compte</a></p>
            </div>
        </div>
        <script src="assets/theme.js"></script>
    </body>
</html>
