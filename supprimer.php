<?php
require_once("db.php");

if(empty($_POST["id"])){
    echo("saisir un ID valide");
}else{
    $id = $_POST["id"];
    $sql = "DELETE FROM livres WHERE id_livre = :id";
    $req = $cnx->prepare($sql);
    $req->bindValue(':id', $id);
    $req->execute();
    header('Location: lister.php');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        saisir Le ID de Etudiant pour Supprimer : <input type="text" name="id">
        <input type="submit" name="btn1" value="supprimer">
    </form>
</body>
</html>