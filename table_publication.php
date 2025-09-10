<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

if(isset($_SESSION['nom_utilisateur'])){
    $table_produit= [];

    $users= $_SESSION['nom_utilisateur'];
    $produits= $pdo->prepare("SELECT * FROM sound WHERE utilisateur = :utilisateur");
    $produits->bindValue(':utilisateur', $users);
    $produits->execute();
    $table_produit= $produits;

    if($table_produit->rowCount() > 0){
        $table_publications= $table_produit->fetchAll(PDO:: FETCH_ASSOC);
    }
}


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        main {
            padding: 270px;
            background-image: url("./Video/Disque-vert.avif");
            background-size: cover;
            background-attachment: fixed;
            background-position: calc(80w - 20px);
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
        }

        /* main {
            border: 1px solid #000;
        } */

        h1 {
            padding-bottom: 20px;
            margin-top: -180px;
            color: #fff;
            text-align: center;
            border-bottom: 2px solid #fff;
        }

        h3 {
            padding-bottom: 10px;
        }

        .div-audio {
            padding-top: 30px;
            margin-bottom: 20px;
            width: 110%;
            margin: auto;
            /* border: 1px solid #000; */
        }

        .div-audio .links-song {
            color: #fff;
        }

        .div-audio i {
            color: #FFD43B;
        }

        .song {
            display: flex;
            gap: 50px;
            justify-content: space-between;
            padding: 30px;
            background: rgb(98,98,98);
            background: linear-gradient(0deg, rgba(98,98,98,1) 0%, rgba(0,0,0,1) 20%);
            /* background-color: #000; */
            /* border: 1px solid #000; */
            /* border-radius: 70px; */
        }

        hr {
            width: 500px;
            margin-bottom: 10px;
        }

        .btn-update {
            padding: 10px;
            margin-right: 7px;
            background-color: blue;
            border: 1px solid blue;
            border-radius: 7px;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.7s;
            color: #fff;
        }
        
        .btn-update:hover {
            background-color: #005afe;
            border: 1px solid #005afe;
        }
        
        .btn-delete {
            padding: 10px;
            background-color: #ff3318;
            border: 1px solid #ff3318;
            border-radius: 7px;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.7s;
            color: #fff;
        }

        .btn-delete:hover {
            background-color: #c10e0e;
            border: 1px solid #c10e0e;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main>
        <h1>Vos publications</h1>
        <?php if(!empty($table_publications)): ?>
            <?php foreach($table_publications as $publications): ?>
            <div class="div-audio">
                <a href="lire.php?id=<?= $publications['id'] ?>" class="links-song">
                    <div data-aos="fade-down">
                        <div class="song">
                            <div>
                                <h3><?= $publications['nom_auteur'] ?></h3><hr>
                                <i class="titre"><?= $publications['titre'] ?></i>
                            </div>
                            <div>
                                <a href="#">
                                    <button class="btn-update">Modifier</button>
                                </a>
                                <a href="#">
                                    <button class="btn-delete">Supprimer cette music</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align:center; color:#FFD43B; font-weight: bold; padding-top: 50px;"><?= $erreur= "Vous avec fait aucune publication" ?></p>
        <?php endif; ?>
    </main>
</body>
</html>