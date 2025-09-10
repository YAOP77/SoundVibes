<?php
ob_start();

require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

$erreur= '';

if(isset($_SESSION['nom_utilisateur'])){
    header('location: accueil.php');
}

if(isset($_POST['connexion'])){
    if(empty($_POST['email']) || empty($_POST['mdp'])){
        $erreur = "Veuillez remplir tous les champs";
    } else {
        $email= htmlspecialchars(strip_tags($_POST['email']));
        $mdp= htmlspecialchars(strip_tags($_POST['mdp']));

        $verification_email= $pdo->prepare("SELECT * FROM users WHERE email= :email");
        $verification_email->bindValue(':email', $email);
        $verification_email->execute();

        $verification= $verification_email->fetch(PDO:: FETCH_ASSOC);

        if($verification > 0){
            if(password_verify($mdp, $verification['mdp'])){
                $_SESSION['email']= $email;
                $_SESSION['nom_utilisateur']= $verification['nom_utilisateur'];
                header('location: accueil.php');
            } else {
                $erreur= "Mots de passe incorrect";
            }
        } else {
            $erreur= "Email inconnu";
        }
    }
}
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
            background-image: url("./Video/photo-1594434533760-02e0f3faaa68.avif");
            background-position: top;
            background-size: cover;
        }

        main {
            padding-top: 70px;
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
            border-radius: 10px;
            height: 35px;
            width: 110%;
            border: 1px solid;
            color: #fff;
        }
        
        form input {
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
        <form method="POST" action="login.php">
            <h1>Se connecter</h1>
            <div>
                <label for="email">Email</label><br>
                <input type="email" name="email" id="">
            </div>
            <div>
                <label for="mdp">Mots de passe</label><br>
                <input type="password" name="mdp" id="">
            </div>
            <div class="btn">
                <button type="submit" name="connexion" class="inscrire">Se connecter</button>
            </div>
            <?php if(!empty($erreur)): ?>
                <p style="text-align: center; color: red">
                    <?= $erreur ?>
                </p>
            <?php endif; ?>
        </form>
    </main>
</body>
</html>