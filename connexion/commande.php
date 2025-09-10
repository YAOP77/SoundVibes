<?php

function inscription($nom, $email, $mdp){
    if(require(__DIR__.'/base.php')){
        $insertion= $pdo->prepare("INSERT INTO users (nom_utilisateur, email, mdp) VALUES (?, ?, ?)");
        $insertion->execute([$nom, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
        $insertion->closeCursor();
    }
}

function publierSon($auteur, $titre, $son, $users){
    if(require(__DIR__.'/base.php')){
        $inserer= $pdo->prepare("INSERT INTO sound (nom_auteur, titre, son, utilisateur) VALUES (?, ?, ?, ?)");
        $inserer->execute([$auteur, $titre, $son, $users]);
        $inserer->closeCursor();
    }
}

function affichageSon(){
    if(require(__DIR__.'/base.php')){
        $affiche= $pdo->prepare("SELECT * FROM sound ORDER BY id DESC");
        $affiche->execute();

        $resultat= $affiche->fetchAll(PDO:: FETCH_OBJ);
        return $resultat;
    }
}

function lireSong($id){
    if(require(__DIR__.'/base.php')){
        $lire= $pdo->prepare("SELECT * FROM sound WHERE id= ?");
        $lire->execute([$id]);

        if($lire->rowCount() > 0){
            $lireMusic= $lire->fetchAll(PDO:: FETCH_OBJ);
            return $lireMusic;
        }
        $lire->closeCursor();
    }
}

function recherche($search){
    if(require(__DIR__.'/base.php')){
        $rechercher= $pdo->prepare("SELECT * FROM sound WHERE nom_auteur LIKE ? OR titre LIKE ?");
        $theme_search= "%$search%";
        $rechercher->execute([$theme_search, $theme_search]);

        if($rechercher->rowCount() > 0){
            $resultat= $rechercher->fetchAll(PDO:: FETCH_OBJ);
            return $resultat;
        }

        $rechercher->closeCursor();
    }
}

function commenter($commentaire, $id_music, $nom_commentaire){
    if(require(__DIR__.'/base.php')){
        $comm= $pdo->prepare("INSERT INTO commentaires (commentaire, nom_commentaire ,id_music, date_insertion) VALUES (:commentaire, :nom_commentaire ,:id_music, Now())");
        $comm->bindValue(":commentaire", $commentaire);
        $comm->bindValue(":nom_commentaire", $nom_commentaire);
        $comm->bindValue(":id_music", $id_music);
        $comm->execute();
        $comm->closeCursor();
    }
}


function commentaire($id_music){
    if(require(__DIR__.'/base.php')){
        $commentaire= $pdo->prepare(
            "SELECT users.nom_utilisateur,
                    sound.id,
                    commentaires.commentaire, nom_commentaire, id_music, date_insertion, id_commentaire
            FROM commentaires
            LEFT JOIN users ON users.nom_utilisateur= commentaires.nom_commentaire
            LEFT JOIN sound ON sound.id= commentaires.id_music
            WHERE sound.id= :id_music
            ORDER BY id DESC");

        $commentaire->execute(['id_music'=> $id_music]);

        if($commentaire->rowCount() > 0){
            $resultat= $commentaire->fetchAll(PDO:: FETCH_OBJ);
            return $resultat;
        }

        $commentaire->closeCursor();
    }
}

function suppression($id_commentaire){
    if(require(__DIR__.'/base.php')){
        $supprimer= $pdo->prepare("DELETE FROM commentaires WHERE id_commentaire = ?");
        $supprimer->execute([$id_commentaire]);
        $supprimer->closeCursor();
    }
}

function music_plays($id_zik){
    if(require(__DIR__.'/base.php')){
        $plays= $pdo->prepare("INSERT INTO music_plays (music_id, user_id, plays) VALUES (?, ?, 0)");
        $plays->execute([$id_zik]);
        $plays->closeCursor();
    }
}


// function recupererSon($id){
//     if(require(__DIR__.'/base.php')){
//         $recupere= $pdo->prepare("SELECT * FROM sound WHERE id = ?");
//         $recupere->execute([$id]);
//         $donnees = $recupere->fetch();
//         $recupere->closeCursor();
//         return $donnees;
//     }
// }
?>