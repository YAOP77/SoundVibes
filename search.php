<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

$erreur= '';

$recupere= strtolower($_GET['search']);
$recherche= recherche($recupere);

// $music= lireSong($id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            /* padding: 300px; */
            background-image: url("./Video/fdp-music.jpg");
            background-position: top;
            background-size: cover;
            background-attachment: fixed;
        }

        main {
            padding-bottom: 170px;
        }

        h1 {
            color: #fff;
            padding: 30px;
            text-align: center;
        }

        section {
            padding-top: 30px;
            /* border: 2px solid #ff3318; */
        }
        
        section .audio {
            margin: auto;
            width: 70%;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            padding: 30px;
            margin-bottom: 30px;
            background: rgb(98,98,98);
            background: linear-gradient(0deg, rgba(98,98,98,1) 0%, rgba(0,0,0,1) 20%);
        }

        section h4 {
            /* text-wrap: nowrap; */
            color: #FFD43B;
            /* background-color: #ff3318; */
        }

        section p {
            text-wrap: nowrap;
            color: #fff;
        }

        button {
            background-color: #ff3318;
            border: 1px solid #ff3318;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            width: 70px;
            padding: 10px;
            border-radius: 10px;
        }

        button:hover {
            background-color: #ff3339;
            border: 1px solid #ff3339;
        }

    </style>
    <title>recherche</title>
</head>
<body>
    <main>
    <h1>Recherche de "<p style="color: #FFD43B;"><?= $recupere ?></p>"</h1>
        <?php if($recherche): ?>
            <?php foreach($recherche as $search): ?>
                <section>
                    <div class="audio">
                        <div>
                            <h4><?= strtoupper($search->nom_auteur) ?></h4>
                            <p><?= $search->titre ?></p>
                        </div>
                        <div>
                            <a href="lire.php?id=<?= $search->id ?>">
                                <button type="submit">Voir</button>
                            </a>
                        </div>
                    </div>
                </section>
            <?php endforeach; ?>
        <?php else:?>
            <p style="text-align: center; font-weight: bold; color: #FFD43B; font-size: 1.2em;"><?= $erreur = "Aucun resultat trouver"?></p>
        <?php endif;?>
    </main>
</body>
</html>