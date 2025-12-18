<?php
try{
    $pdo = new PDO('mysql:host=localhost;dbname=electro_products','root','');
}catch(Exception $e){
    die('erreur de cnx à la bdd : '.$e->getMessage());
}
$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
?>
