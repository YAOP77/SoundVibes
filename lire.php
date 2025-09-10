<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

// POUR AFFICHER LE SON SOUHAITER
if(isset($_GET['id'])){
    $id_music= $_GET['id'];
    $affiche_music= lireSong($id_music);
}

$erreur= '';
$commentaire= '';

// POUR AFFICHER LES COMMENTAIRE SELON L'ID DE LA SONG
if(isset($_GET['id'])){
    $id_song= $_GET['id'];
    $affiche_commentaire= commentaire($id_music);
}

if(isset($_POST['envoi'])){
    $commentaire= htmlspecialchars(strip_tags($_POST['commenter']));
    $id_music= htmlspecialchars($_GET['id']);
    $nom_commentaire= htmlspecialchars($_SESSION['nom_utilisateur']);

    if(empty($_POST['commenter'])){
        $erreur= "Veuillez remplir tous les champs";
    } else {
        try {
            commenter($commentaire, $id_music, $nom_commentaire);
        } catch (PDOException $e) {
            $erreur = "ERREUR : ".$e->getMessage();
        }
    }
}

// echo $_GET['id'];
// var_dump($_POST);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .sectionOne {
            padding: 100px;
            background-image: url("./Video/fdpp.jpeg");
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            /* border: 10px solid #FFD43B; */
        }

        main .container-zik {
            width: 65%;
            margin: auto;
            display: flex;
            flex-direction: column;
            /* border: 1px solid #000; */
        }

        /* main .container-zik div {
            border: 1px solid #000;
        } */

        audio {
            width: 90%;
        }

        h1 {
            font-family:Impact, 'Arial Narrow Bold', sans-serif;
            letter-spacing: 2px;
            font-size: 2.3em;
            color: #FFD43B;
            padding-bottom: 10px;
            text-align: center;
        }
        
        hr {
            margin-bottom: 20px;
        }

        .p-titre {
            font-size: 1.5em;
            font-family:monospace;
            color: #fff;
            font-weight: bold;
            padding-bottom: 15px;
            text-align: center;
        }

        h2 {
            padding-bottom: 30px;
            color: #fff;
            text-align: center;
        }

        .sectionTwo {
            padding: 100px;
            background: rgb(235,0,0);
            background: linear-gradient(107deg, rgba(235,0,0,1) 0%, rgba(71,22,22,1) 37%, rgba(0,0,0,0.989233193277311) 88%);
            /* background: rgb(235,0,0);
            background: linear-gradient(107deg, rgba(235,0,0,1) 0%, rgba(71,22,22,1) 37%, rgba(0,0,0,0.989233193277311) 88%); */
            /* background-image: url("./Video/noir.jpeg"); */
            /* background-attachment: fixed;
            background-size: cover;
            background-position: bottom; */
        }

        .sectionTwo h4 {
            color: #FFD43B;
        }

        .sectionTwo p {
            color: #fff;
        }

        .sectionTwo .commentaire {
            padding: 20px;
            margin: auto;
            width: 80%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background-color: #000;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .sectionTwo form {
            margin: auto;
            width: 80%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            border-radius: 20px;
            gap: 7px;
            background: rgb(235,0,0);
            background: linear-gradient(107deg, rgba(235,0,0,1) 0%, rgba(71,22,22,1) 37%, rgba(0,0,0,0.989233193277311) 88%);
            opacity: 1;
            margin-bottom: 100px;
            /* border: 1px solid #ffda55; */
        }
        
        /* .sectionTwo form {
            margin: auto;
        } */

        .sectionTwo textarea {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 1em;
            height: 80px;
            width: 97%;
            padding: 17px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-weight: bold;
            background-color: #FFFFFFD9;
        }
        
        .sectionTwo .btn-commente {
            height: 40px;
            width: 101%;
            border-radius: 10px;
            font-weight: bolder;
            font-size: 1em;
        }

        .sectionTwo .parametre {
            display: flex;
            flex-direction: row;
            justify-content: space-between;
        }

        .sectionTwo .parametre a {
            text-decoration: none;
        }

        .sectionTwo .parametre .btn-uploads {
            padding: 5px;
            background-color: blue;
            border: 1px solid blue;
            border-radius: 7px;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.7s;
        }
        
        .sectionTwo .parametre .btn-uploads:hover {
            background-color: #005afe;
            border: 1px solid #005afe;
        }
        
        .sectionTwo .parametre .btn-delete {
            padding: 5px;
            background-color: #ff3318;
            border: 1px solid #ff3318;
            border-radius: 7px;
            margin-top: 20px;
            cursor: pointer;
            transition: 0.7s;
        }

        .sectionTwo .parametre .btn-delete:hover {
            background-color: #c10e0e;
            border: 1px solid #c10e0e;
        }

    </style>
    <title>lire</title>
</head>
<body>
    <main>
        <section class="sectionOne">
            <div class="container-zik">
                <?php foreach($affiche_music as $song): ?>
                    <div data-aos="flip-left">
                        <div>
                            <h1><?= strtoupper($song->nom_auteur) ?></h1><hr>
                            <p class="p-titre"><?= $song->titre ?></p>
                            <a href="ecoute.php?id=<?= $song->id ?>">
                                <audio controls>
                                    <source src="uploads/<?= $song->son ?>" type="audio/mpeg">
                                    Votre navigateur ne supporte pas la balise audio.
                                </audio>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>        
        <section class="sectionTwo">
        <h2>Commenter</h2>
        <?php if(isset($_SESSION['nom_utilisateur'])): ?>
            <form method="POST" action="">
                <input type="hidden" name="id">
                <input type="hidden" name="<?= $_SESSION['nom_utilisateur']?>">
                <textarea name="commenter" id="" placeholder="Entrer quelque chose"></textarea>
                <button type="submit" name="envoi" class="btn-commente">commenter</button>
                <?php if(!empty($erreur)): ?>
                    <p style="color: red; text-align:center; padding-top: 20px;"><?= $erreur ?></p>
                <?php endif; ?>
            </form>
        <?php else: ?>
            <form method="POST" action="">
                <p style="font-weight: bold; color:#FFD43B; text-align:center"><?= $erreur= "Vous devez vous commenter pour commenter" ?></p>
            </form>
        <?php endif ?>
            <h2>Voir les commentaires</h2>
            <?php if($affiche_commentaire): ?>
                <?php foreach($affiche_commentaire as $commentaire): ?>
                    <div class="commentaire">
                        <h4 style="color: #ff3318;"><?= $commentaire->nom_commentaire ?></h4>
                        <p><?= $commentaire->commentaire ?></p>
                        <div class="parametre">
                            <div>
                                <?php if(isset($_SESSION['nom_utilisateur']) && $commentaire->nom_commentaire === $_SESSION['nom_utilisateur']): ?>
                                    <a href="">
                                        <button type="submit" name="modif" class="btn-uploads">Modifier</button>
                                    </a>
                                    <a href="suppression.php?id_commentaire=<?= $commentaire->id_commentaire ?>">
                                        <button type="submit" name="modif" class="btn-delete">Supprimer</button>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <i style="color:#FFD43B; padding-top: 20px;"><?= $commentaire->date_insertion ?></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-weight: bold; color:#FFD43B; text-align:center;">Aucun commentaire sur cette chanson</p>
            <?php endif; ?>
        </section>
        <a href="ecoute.php">Voir le nombre d'écoute</a>
    </main>
    <?php require_once __DIR__.'/footer.php'; ?>
</body>
</html>
<!-- CND AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
  AOS.init();
</script>