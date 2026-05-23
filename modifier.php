<?php
require_once("db.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        saisir le Id de Livre : <input type="number" name="id"><br>
        <input type="submit" name="btn1" value="recherche">
    </form>
    <a href="lister.php">Retour a page d Acceuil</a>
</body>
</html>

<?php
if(isset($_POST["btn1"])){

        $id = $_POST["id"];

        if(!empty($id) && is_numeric($id)){

            $sql = "SELECT * FROM livres WHERE id_livre = :id";
            $t = $cnx->prepare($sql);
            $t->bindValue(':id', $id);
            $t->execute();

            if($t->rowCount() > 0){
                $row = $t->fetch(PDO::FETCH_ASSOC);
            ?>

                <form method="post" action="saveModifier.php">
                    ID du livre :
                    <input type="text" name="id"
                           value="<?php echo $row['id_livre']; ?>" disabled><br>

                    <input type="hidden" name="id" 
                           value="<?php echo $row['id_livre']; ?>">

                    Titre :
                    <input type="text" name="titre" 
                           value="<?php echo $row['titre']; ?>"><br>

                    Auteur :
                    <input type="text" name="auteur" 
                           value="<?php echo $row['auteur']; ?>"><br>

                    Prix :
                    <input type="number" name="prix" 
                           value="<?php echo $row['prix']; ?>"><br>

                    Categorie :
                    <input type="text" name="categorie" 
                           value="<?php echo $row['categorie']; ?>"><br>

                    <input type="submit" name="btn2" value="Enregistrer">
                </form>

            <?php
            } else {
                echo "Ce livre n'existe pas dans la base de données!";
            }
        } else {
            echo "ID doit être numérique!";
        }
    }
    ?>
