<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

if(isset($_SESSION['nom_utilisateur'])){
    $id= $_GET['id_commentaire'];
    suppression($id);
    echo '<script type="text/javascript">
            window.history.back();
        </script>';
} else {
    echo 'Vous devez vous connecter pour supprimer un commentaire';
}

?>