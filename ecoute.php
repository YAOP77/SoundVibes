<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

$music_id= $_GET['id'];

if ($music_id > 0) {
    // Vérifier si l'utilisateur a déjà écouté cette musique
    if (!isset($_SESSION['music_played'][$music_id])) {
        $_SESSION['music_played'][$music_id] = true;

        // Incrémenter le compteur de lectures dans la base de données
        $stmt = $pdo->prepare("UPDATE music_plays SET plays = plays + 1 WHERE music_id = ?");
        $stmt->execute([$music_id]);
    }

    // Récupérer le nombre de lectures
    $stmt = $pdo->prepare("SELECT plays FROM music_plays WHERE music_id = ?");
    $stmt->execute([$music_id]);
    $plays = $stmt->fetchColumn();

    // Vérifier si l'utilisateur connecté est l'auteur de la musique
    $stmt = $pdo->prepare("SELECT user_id FROM music_plays WHERE music_id = ?");
    $stmt->execute([$music_id]);
    $user_id = $stmt->fetchColumn();
    
    if ($user_id == $_SESSION['nom_utilisateur']) {
        echo "Cette musique a été écoutée $plays fois.";
    } else {
        echo "Vous n'êtes pas autorisé à voir le nombre de lectures de cette musique.";
    }
} else {
    echo "ID de musique invalide.";
}

// // Connexion à la base de données
// $pdo = new PDO('mysql:host=localhost;dbname=nom_de_la_base', 'nom_utilisateur', 'mot_de_passe');

// // ID de la musique que vous souhaitez suivre
// $music_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // Assurez-vous que l'ID de la musique est passé en paramètre GET
?>
