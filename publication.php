<?php
ob_start();

require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

$erreur= '';

if(!isset($_SESSION['nom_utilisateur'])){
    header("location: login.php");
}

if(isset($_POST['send'])){
    if(empty($_POST['nom_auteur']) || empty($_POST['titre']) || !isset($_FILES['son'])){
        $erreur = 'Veuillez remplir tous les champs !';
    } else {
        $nom_auteur = htmlspecialchars(strip_tags($_POST['nom_auteur']));
        $titre = htmlspecialchars(strip_tags($_POST['titre']));
        $music = htmlspecialchars(strip_tags($_FILES['son']['name']));
        $user= htmlspecialchars(strip_tags($_SESSION['nom_utilisateur']));

        if($_FILES['son']['error'] === 0){
            if($_FILES['son']['size'] > 20000000){
                $erreur = 'Le fichier est trop volumineux !';
            } else {
                $file_info = pathinfo($_FILES['son']['name']);
                $extension = $file_info['extension'];
                $extension_valide = ['mp3', 'wav', 'ogg', 'mp4'];
                if(!in_array($extension, $extension_valide)){
                    $erreur = "Le fichier doit être au format mp3, wav, ogg ou mp4. L'extension {$extension} n'est pas valide.";
                } else {
                    $dir = __DIR__.'/uploads/';
                    if(is_dir($dir)){
                        // $file_path = $dir . basename($_FILES['son']['name']);
                        try {
                            move_uploaded_file($_FILES['son']['tmp_name'], $dir.basename($_FILES['son']['name']));
                            publierSon($nom_auteur, $titre, $music, $user);
                            header("Location: accueil.php");
                            exit();
                        } catch (PDOException $e){
                            echo "ERREUR : " . $e->getMessage();
                        }
                    } else {
                        $erreur = 'Le dossier uploads n\'existe pas !';
                    }
                }
            }
        } else { $erreur = 'Erreur lors du chargement du fichier !'; } } }

// var_dump($_FILES['son']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>

        body {
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
            background-image: url("./Video/photo-sound.avif");
            background-position: center;
            background-size: cover;
        }

        main {
            padding-top: 50px;
            /* padding-bottom: 350px; */
        }

        h1 {
            padding-bottom: 20px;
            color: #fff;
            text-align: center;
        }


        form {
            width: 400px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            /* border: 1px solid #000; */
        }

        form label {
            color: #fff;
            font-weight: bold;
        }

        form .input-users[type='text']{
            width: 110%;
            border-radius: 10px;
            color: #fff;
            border: 1px solid #fff;
        }

        form input[type='file']{
            width: 105%;
            padding: 10px;
            background-color: #ffffff27;
            color: #fff;
            border-radius: 10px;
            border: 1px solid;
            cursor: pointer;
        }

        form .btn .inscrire {
            font-size: 1em;
            height: 42px;
            color: #fff;
            width: 112%;
            cursor: pointer;
            margin-top: 15px;
            border-radius: 10px;
            font-weight: bolder;
        }
    </style>
</head>
<body>
    <main>
        <h1>Pubblier un son</h1>
        <form method="POST" action="publication.php" enctype="multipart/form-data">
            <div>
                <input type="hidden" name="<?= $_SESSION['nom_utilisateur'] ?>" id="" class="input-users">
            </div>
            <div>
                <label for="nom_auteur">Nom de l'auteur</label><br>
                <input type="text" name="nom_auteur" id="" class="input-users">
            </div>
            <div>
                <label for="titre">Titre du son</label><br>
                <input type="text" name="titre" id="" class="input-users">
            </div>
            <div>
                <label for="son">Telecharger le son</label><br>
                <input type="file" name="son" id="">
            </div>
            <div class="btn">
                <button type="submit" name="send" class="inscrire">Je publie</button>
            </div>
            <?php if(!empty($erreur)): ?>
                <p style="text-align: center; color: red;">
                    <?= $erreur ?>
                </p>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>