<?php
require_once("db.php")
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table { border-collapse: collapse; width: 50%; margin: 20px 0; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Titre</th>
            <th>Auteur</th>
            <th>Prix</th>
            <th>Categorie</th>
        </tr>
        <?php
$sql = "SELECT * FROM livres";
$t = $cnx -> query($sql);
while($row = $t -> fetch(PDO::FETCH_BOTH)){
    echo "<tr>";
    echo "<td>" . $row['id_livre'] . "</td>";
    echo "<td>" . $row['titre'] . "</td>";
    echo "<td>" . $row['auteur'] . "</td>";
    echo "<td>" . $row['prix'] . "</td>";
    echo "<td>" . $row['categorie'] . "</td>";
    echo "</tr>";
}
?>
    </table>
<a href="ajouter.html">Add Book</a> <br>
<a href="modifier.php">modifier Book</a> <br>
<a href="supprimer.php">supprimer Book</a>

</body>
</html>

