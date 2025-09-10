<?php require_once __DIR__.'/header.php' ?>

<!-- POUR RECUPERER LES DONNEES D'UN FORMULAIRE VIDEO -->

<!-- if (isset($_POST['submit'])) {
    // Vérification des champs vides
    if (empty($_POST['nom_produit']) || empty($_POST['prix']) || empty($_POST['description']) || !isset($_FILES['video'])) {
        $erreur = "Veuillez remplir tous les champs";
    } else {
        // Vérification des erreurs d'upload
        if ($_FILES['video']['error'] === 0) {
            if ($_FILES['video']['size'] > 50000000) { // Limite de taille de 50Mo pour la vidéo
                $erreur = "La taille de la vidéo est trop grande, elle doit faire moins de 50Mo";
            } else {
                $files_info = pathinfo($_FILES['video']['name']);
                $extension = strtolower($files_info['extension']);
                $extension_valide = ['mp4', 'avi', 'mov'];
                
                if (!in_array($extension, $extension_valide)) {
                    $erreur = "L'extension {$extension} de la vidéo n'est pas autorisée. Les extensions autorisées sont : " . implode(', ', $extension_valide);
                } else {
                    // Récupération des données du formulaire
                    $nom_produit = htmlspecialchars(strip_tags($_POST['nom_produit']));
                    $video_produit = htmlspecialchars(strip_tags($_FILES['video']['name']));
                    $prix_produit = htmlspecialchars(strip_tags($_POST['prix']));
                    $email_vendeur = htmlspecialchars(strip_tags($_POST['email']));
                    $description_produit = htmlspecialchars(strip_tags($_POST['description']));

                    // Chemin de destination de la vidéo
                    $dir = __DIR__. '/uploads/';
                    if (!is_dir($dir)) {
                        $erreur = "Le dossier d'upload n'existe pas";
                    } else {
                        try {
                            // Déplacement du fichier téléchargé
                            move_uploaded_file($_FILES['video']['tmp_name'], $dir.basename($_FILES['video']['name']));
                            // Appel de la fonction pour insérer les données dans la base de données
                            publication($nom_produit, $video_produit, $prix_produit, $email_vendeur, $description_produit);
                            // Redirection après succès (décommenter si besoin)
                            header("Location: accueil.php");
                        } catch (PDOException $e) {
                            $erreur = "Erreur lors de l'insertion : ".$e->getMessage();
                        }
                    }
                }
            }
        } else {
            $erreur = "Erreur lors du chargement de la vidéo";
        }
    }
} -->

<!-- POUR RECUPERER LES DONNEES D'UN FORMULAIRE AUDIO -->

<!-- if (isset($_POST['submit'])) {
    // Vérification des champs vides
    if (empty($_POST['nom_produit']) || empty($_POST['prix']) || empty($_POST['description']) || !isset($_FILES['audio'])) {
        $erreur = "Veuillez remplir tous les champs";
    } else {
        // Vérification des erreurs d'upload
        if ($_FILES['audio']['error'] === 0) {
            if ($_FILES['audio']['size'] > 5000000) { // Limite de taille de 5Mo pour l'audio
                $erreur = "La taille de l'audio est trop grande, elle doit faire moins de 5Mo";
            } else {
                $files_info = pathinfo($_FILES['audio']['name']);
                $extension = strtolower($files_info['extension']);
                $extension_valide = ['mp3', 'wav', 'ogg'];
                
                if (!in_array($extension, $extension_valide)) {
                    $erreur = "L'extension {$extension} de l'audio n'est pas autorisée. Les extensions autorisées sont : " . implode(', ', $extension_valide);
                } else {
                    // Récupération des données du formulaire
                    $nom_produit = htmlspecialchars(strip_tags($_POST['nom_produit']));
                    $audio_produit = htmlspecialchars(strip_tags($_FILES['audio']['name']));
                    $prix_produit = htmlspecialchars(strip_tags($_POST['prix']));
                    $email_vendeur = htmlspecialchars(strip_tags($_POST['email']));
                    $description_produit = htmlspecialchars(strip_tags($_POST['description']));

                    // Chemin de destination de l'audio
                    $dir = __DIR__. '/uploads/';
                    if (!is_dir($dir)) {
                        $erreur = "Le dossier d'upload n'existe pas";
                    } else {
                        try {
                            // Déplacement du fichier téléchargé
                            move_uploaded_file($_FILES['audio']['tmp_name'], $dir.basename($_FILES['audio']['name']));
                            // Appel de la fonction pour insérer les données dans la base de données
                            publication($nom_produit, $audio_produit, $prix_produit, $email_vendeur, $description_produit);
                            // Redirection après succès (décommenter si besoin)
                            header("Location: accueil.php");
                        } catch (PDOException $e) {
                            $erreur = "Erreur lors de l'insertion : ".$e->getMessage();
                        }
                    }
                }
            }
        } else {
            $erreur = "Erreur lors du chargement de l'audio";
        }
    }
} -->


<!-- <!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Css/style.css">
    <title>voir</title>
</head>
<body>

<body>
    <main>
        <section>
            <div class="div-principal">
                <h1>Regardez cette vidéo</h1>
                <video width="640" height="360" controls>
                    <source src="./Video/01.Présentation de la formation.mp4.mp4" type="video/mp4">
                    Votre navigateur ne supporte pas la balise vidéo.
                </video>
                <div class="descirption">
                    <h3 class="h3-desc">Description</h3><hr>
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        Ratione eum vitae sint, dolores deleniti id assumenda temporibus iure doloribus
                        ab minus quo ducimus ut porro, molestiae rerum fuga nemo harum.
                    </p>
                </div>
                <div class="div-commenter">
                    <h2 class="h2-commente">Commenter</h2>                    
                    <form method="" action="">
                        <textarea name="" id=""></textarea>
                    </form>
                </div>
            </div>
        </section>

        <section class="section2">
            <h2>Autres videos</h2>
            <div class="class-video">
                <video width="190" height="160" controls>
                    <source src="./Video/01.Présentation de la formation.mp4.mp4" type="video/mp4">
                    Votre navigateur ne supporte pas la balise vidéo.
                </video>
                <div>
                    <h3>bonjour famille</h3>
                    <i>Jean de lafouinter</i>
                </div>
            </div><hr>
        </section>
    </main>
    <?php require_once __DIR__.'/commentaire.php'?>
</body>
</html> -->