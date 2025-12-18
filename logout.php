<?php  // logout.php migrated
session_start();
if(isset($_SESSION['id'])){
    session_unset();
    session_destroy();
}
header('location: login.php');
exit();
?>
