<?php 
require "db.php"; 
include "header.php"; 
?>

<h3>Liste des Œuvres</h3>
<table class="table table-striped table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <th>Œuvre</th>
            <th>Auteur</th>
            <th>Année</th>
            <th>Catégorie</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        
        <?php
        /*
        On peut le faire aussi comme ceci:
        SELECT 
    Oeuvre.*, 
    Categorie.nomcategorie, 
    Artiste.nom AS nomA, 
    Artiste.prenom 
FROM Oeuvre 
JOIN Categorie ON Oeuvre.idcategorie = Categorie.idcategorie
LEFT JOIN Artiste ON Oeuvre.idartiste = Artiste.idartiste;

        */
        $sql = "SELECT o.*, c.nomcategorie, a.nom as nomA, a.prenom 
                FROM Oeuvre o 
                JOIN Categorie c ON o.idcategorie = c.idcategorie
                LEFT JOIN Artiste a ON o.idartiste = a.idartiste";
        $q = $bd->query($sql);
        while($d = $q->fetch()){
        ?>
        <tr>
            <td><?php echo $d['nom']; ?></td>
            <td><?php echo $d['nomA'] ? $d['prenom']." ".$d['nomA'] : "---"; ?></td>
            <td><?php echo $d['annee'] ?? "---"; ?></td>
            <td><?php echo $d['nomcategorie']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $d['idoeuvre']; ?>" class="btn btn-warning btn-sm">Modifier</a>
                <a href="delete.php?id=<?php echo $d['idoeuvre']; ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Voulez-vous vraiment supprimer cette œuvre ?')">Supprimer</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>