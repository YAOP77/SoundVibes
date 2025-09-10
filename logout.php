<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(isset($_SESSION['nom_utilisateur'])){
    session_unset();
    session_destroy();
    header("location: accueil.php");
}
?>