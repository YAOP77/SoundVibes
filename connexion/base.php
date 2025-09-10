<?php

$db_name= 'base_streaming';
$username= 'root';
$password= '';
$localhost= 'localhost';

try {
    $pdo= new PDO("mysql:dbname=".$db_name.";host=".$localhost, $username, $password);
    $pdo->setAttribute(PDO:: ATTR_ERRMODE, PDO:: ERRMODE_EXCEPTION);
    // echo "Connecter";
} catch (PDOException $e) {
    echo "ERROR : ".$e->getMessage();
}
?>