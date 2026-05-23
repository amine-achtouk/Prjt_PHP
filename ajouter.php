<?php
require_once("db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST["id"];
    $titre = $_POST["titre"];
    $auteur = $_POST["auteur"];
    $prix = $_POST["prix"];
    $categorie = $_POST["categorie"];


    if(!empty($id) && !empty($titre) && !empty($auteur) && !empty($prix) && !empty($categorie)){


            if(is_numeric($id) && is_numeric($prix)){
                $sql0 = "SELECT * FROM livres WHERE id_livre = :id";
                $t = $cnx -> prepare($sql0);
                $t->bindValue(':id', $id);
                $t->execute();

            if($t -> rowCount() == 0){
                $sql = "INSERT INTO livres (`id_livre`, `titre`, `auteur`, `prix`, `categorie`) VALUES ( :id, :titre, :auteur, :prix, :categorie)";
                $requete = $cnx->prepare($sql);
                $requete->bindValue(':id', $id);
                $requete->bindValue(':titre', $titre);
                $requete->bindValue(':auteur', $auteur);
                $requete->bindValue(':prix', $prix);
                $requete->bindValue(':categorie', $categorie);
                $requete->execute();
                header('Location: lister.php');
            }
    }
    else{
            echo "Cet ID existe déjà dans la base de données!";
        }

        } else {
            echo "ID et Prix doivent être numériques!";
        }

    } else {
        echo "Tous les champs sont obligatoires!";
    }


?>