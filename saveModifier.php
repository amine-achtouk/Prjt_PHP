<?php
require_once("db.php");

    $id = $_POST["id"];
    $titre = $_POST["titre"];
    $auteur = $_POST["auteur"];
    $prix = $_POST["prix"];
    $categorie = $_POST["categorie"];

    $sql = "UPDATE livres SET titre = :titre, auteur = :auteur, prix = :prix, categorie = :categorie WHERE id_livre = :id";
    $requete = $cnx->prepare($sql);
    $requete->bindValue(':id', $id);
    $requete->bindValue(':titre', $titre);
    $requete->bindValue(':auteur', $auteur);
    $requete->bindValue(':prix', $prix);
    $requete->bindValue(':categorie', $categorie);

    $response = $requete->execute();

    if($response==true)
    {echo("la modification a réussi");
    } else
    {echo("ALERT!!! la modification a échoué");}

    echo("<a href='Lister.php'>Retour à l page de lite</a>");
?>