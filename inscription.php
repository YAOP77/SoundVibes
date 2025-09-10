<?php
ob_start();

require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

$erreur= '';
$success= '';

if(isset($_SESSION['nom_utilisateur'])){
    header("location: accueil.php");
}

if(isset($_POST['inscris'])){
    if(empty($_POST['nom_utilisateur']) || empty($_POST['email']) || empty($_POST['mdp']) || empty($_POST['cmdp'])){
        $erreur = "Veuillez remplir tous les champs";
    } else {
        $utilisateur= htmlspecialchars(strip_tags($_POST['nom_utilisateur']));
        $email= htmlspecialchars(strip_tags($_POST['email']));
        $mdp= htmlspecialchars(strip_tags($_POST['mdp']));
        $cmdp= htmlspecialchars(strip_tags($_POST['cmdp']));

        if($mdp !== $cmdp){
            $erreur = "Les mots de passe ne correspondent pas";
        } else {
            $verify_email= $pdo->prepare("SELECT * FROM users WHERE email= :email");
            $verify_email->bindValue(':email', $email);
            $verify_email->execute();

            if($verify_email->rowCount() === 0){
                inscription($utilisateur, $email, $mdp);
                $success = "Vous êtes inscrit avec succès";
            } else {
                $erreur = "L'email est déjà utilisé";
            }
        }
    }
}

// var_dump($_POST);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>

        body {
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
            background-image: url("./Video/photo-casque-noire.avif");
            background-position: center;
            background-size: cover;
        }

        main {
            padding-top: 50px;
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

        form .input-users[type="text"] {
            background-color: #ffffff27;
            padding: 3px;
            /* margin-top: 10px; */
            border-radius: 10px;
            height: 35px;
            width: 110%;
            border: 1px solid;
            color: #fff;
        }
        
        form input {
            /* margin-top: 10px; */
            background-color: #ffffff27;
            padding: 3px;
            /* margin-top: 10px; */
            border-radius: 10px;
            height: 35px;
            width: 110%;
            border: 1px solid;
            color: #fff;
            font-weight: bolder;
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
        <h1>Inscription</h1>
        <form method="POST" action="inscription.php">
            <div>
                <label for="nom_utilisateur">Nom utilisateur</label><br>
                <input type="text" name="nom_utilisateur" id="" class="input-users">
            </div>
            <div>
                <label for="email">Email</label><br>
                <input type="email" name="email" id="">
            </div>
            <div>
                <label for="mdp">Mots de passe</label><br>
                <input type="password" name="mdp" id="">
            </div>
            <div>
                <label for="cmdp">Confirmation de mots de passe</label><br>
                <input type="password" name="cmdp" id="">
            </div>
            <div class="btn">
                <button type="submit" name="inscris" class="inscrire">Je m'inscris</button>
            </div>
            <?php if(!empty($erreur)): ?>
                <p style="text-align: center; color: red;">
                    <?= $erreur ?>
                </p>
            <?php else: ?>
                    <p style="text-align: center; color: green;">
                        <?= $success ?>
                    </p>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>