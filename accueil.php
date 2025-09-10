<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/connexion/base.php';
require_once __DIR__.'/connexion/commande.php';

$music= affichageSon();

// echo $_SESSION['nom_utilisateur']; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <style>

        h2 {
            text-align: center;
            font-size: 2.4em;
            color: #000;
        }

        .sectionOne {
            padding: 90px;
            background-image: url("./Video/fdp2.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .fond-section {
            display: flex;
            gap: 80px;
        }

        h1 {
            padding-top: 150px;
            color: #fff;
            margin: 0;
            /* text-wrap: nowrap; */
        }

        img {
            width: 400px;
            border-radius: 30% 70% 70% 30% / 55% 42% 58% 45%;
        }

        .div-audio {
            padding-top: 30px;
            margin-bottom: 20px;
            width: 90%;
            margin: auto;
            /* border: 1px solid #000; */
        }
        
        audio {
            position: relative;
            left: 17%;
            width: 65%;
            padding-bottom: 50px;
        }
        

        .sectionTwo {
            padding: 60px;
            background-image: url("./Video/noir.jpeg");
            background-size: cover;
            background-attachment: fixed;
            background-position: calc(80w - 20px);
        }
        
        .sectionTwo h3 {
            /* color: #ffd518; */
            color: #fff;
            /* color: #e2280f; */
            text-align: center;
        }
        
        .sectionTwo .titre {
            color: #ffd518;
        }

        .sectionTwo .links-song {
            color: #fff;
            text-decoration: none;
        }

        .sectionTwo p {
            color: #ffd518;
            font-size: 1.2em;
            padding: 10px;
            text-align: center;
        }

        span {
            font-style: italic;
            font-size: 1.3em;
            letter-spacing: 3px;
            font-family: Impact, 'Arial Narrow Bold', sans-serif;
            color: #ffd518;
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

        .song .send{
            color: #fff;
            background-color: #ff3318;
            border: 1px solid #ff3318;
            cursor: pointer;
            padding: 10px;
            border-radius: 20px;
            font-weight: bold;
        }

    </style>
    <title>Accueil</title>
</head>
<body>
    <section class="sectionOne">
        <div class="fond-section">
            <div data-aos="fade-up-left">
                <h1>
                    Plongez dans <span>l'univers musical</span> ultime avec notre
                    plateforme de streaming, où chaque morceau devient une expérience inoubliable.
                </h1>
            </div>
            <div data-aos="fade-up-right">
                <img src="./Video/Brown.jpg" alt="">
            </div>
        </div>
    </section>
    <section class="sectionTwo">
        <h2>Les musics recentes</h2>
        <?php foreach($music as $song): ?>
            <div class="div-audio">
                <a href="lire.php?id=<?= $song->id ?>" class="links-song">
                    <div data-aos="fade-down">
                        <div class="song">
                            <h3><?= strtoupper($song->nom_auteur) ?></h3><hr>
                            <i class="titre"><?= strtolower($song->titre) ?></i>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </section>
    <?php require_once __DIR__.'/footer.php'; ?>
</body>
</html>
<script>
  AOS.init();
</script>