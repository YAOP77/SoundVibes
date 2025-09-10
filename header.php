<?php
session_start();

if(isset($_POST['submit'])){
    $recherche= urldecode(trim($_POST['search']));
    header("location: search.php");
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN FONTAWERSON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css"
    integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>

    <style>
        * {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        /* CORPS DE LA PAGE */

        body {
            background-color: #1C1C1C;
            font-family: 'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
        }

        /* L'ENTETE */

        header {
            padding: 10px;
            background-color:#000000;
        }

        ul {
            display: flex;
            flex-direction: row;
        }

        /* LE LOGO */
        .logo {
            margin-top: 15px;
            font-size: 1.5em;
            text-decoration: none;
            color: #ff3318;
            text-wrap: nowrap;
        }

        /* TOUT LES LIENS POUR LE HEADERS */

        .nav-links {
            display: flex;
            flex-direction: row;
            gap: 25%;
        }

        /* LIENS POUR FORM ET UL */

        .menu-links{
            display: flex;
            flex-direction: row;
            gap: 310px;
            justify-content: center;
            /* border: 1px solid #000; */
        }

        /* LIEN UL */
        
        ul {
            display: flex;
            flex-direction: row;
        }
        
        /* LIEN LI DU UL */
        ul li {
            text-align: center;
            width: 120px;
        }

        /* FORMULAIRE DE RECHERCHE */

        form input[type='text']{
            background-color: #ffffff27;
            padding: 2px;
            height: 32px;
            width: 320px;
            border: 1px solid #000000;
            color: #fff;
            border-radius: 37px;
        }

        /* BUTTON DE LA RECHERCHE */

        form button[type='submit']{
            background-color: #ffd518;
            height: 36px;
            width: 50px;
            padding: 5px;
            cursor: pointer;
            /* border-radius: 7px; */
            border: 1px solid #ffd518;
            border-radius: 37px;
        }

        form button[type='submit']:hover {
            background-color: #fcd62d;
        }

        /* STYLE MENU */
        .menu {
            position: relative;
            display: inline-block;
        }

        /* STYLE BUTTON MENU */
        .menu button {
            background-color: #ff3318;
            color: #ffffff;
            height: 40px;
            width: 120px;
            font-size: 16px; border: none;
            cursor: pointer;
            transition: 0.7s;
        }

        /* STYLE DU CONTENU DU MENU DEROULANT */ 
        .menu-content {
            display: none;
            position: absolute;
            background-color: #b40000;
            min-width: 60px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }

        /* STYLE DES LIENS DU MENU DEROULANT */ 
        .menu-content a {
            color: #fff; 
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        /* CHANGER LA COULEUR DU LIEN AU SURVOLE */ 
        .menu-content a:hover {
            background-color: #ff4d35;
        }

        /* AFFICHER LE MENU DEROULANT */ 
        .menu:hover .menu-content {
            display: block; 
        }

        .i-anime {
            transition: 0.7s;
        }

        .i-anime:hover {
            /* padding: 20px; */
            rotate: 670deg;
        }
    </style>
    <title>Accueil</title>
</head>
<body>
    <header>
        <div class="nav-links">
            <div>
                <a href="accueil.php" class="logo" title="accueil">SoundVibes <i class="i-anime fa-solid fa-bolt" style="color: #FFD43B;"></i></a>
            </div>
            <div class="menu-links">
                <form method="GET" action="search.php">
                    <div class="formm">
                        <input type="text" name="search" id="#" class="search">
                        <button type="submit"><i class="fa-solid fa-magnifying-glass" style="color: #000000;"></i></button>
                    </div>
                </form>
                <ul class="menu">
                    <button>Menu</button>
                    <div class="menu-content">
                        <?php if(!isset($_SESSION['nom_utilisateur'])): ?>
                        <li>
                            <a href="inscription.php">Inscrire</a>
                        </li>
                        <li>
                            <a href="login.php">Se connecter</a>
                        </li>
                        <li>
                            <a href="publication.php">Publier une music</a>
                        </li>
                        <?php else: ?>
                        <li>
                            <a href="publication.php">Publier une music</a>
                        </li>
                        <li>
                            <a href="table_publication.php">Mes publications</a>
                        </li>
                        <li>
                            <a href="logout.php">Deconnexion</a>
                        </li>
                        <?php endif; ?>
                    </div>
                </ul>
            </div>
        </div>
    </header>
</body>
</html>