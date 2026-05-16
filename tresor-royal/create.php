<?php 
require "db.php"; 
include "header.php"; 

if(isset($_POST['save'])){
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $annee = !empty($_POST['annee']) ? $_POST['annee'] : NULL;
    $art = !empty($_POST['artiste']) ? $_POST['artiste'] : NULL;
    $cat = $_POST['categorie'];

    $ins = $bd->prepare("INSERT INTO Oeuvre (nom, description, annee, idartiste, idcategorie) VALUES (?,?,?,?,?)");
    $ins->execute([$nom, $desc, $annee, $art, $cat]);
    header("location:index.php");
}

$cats = $bd->query("SELECT * FROM Categorie")->fetchAll();
$arts = $bd->query("SELECT * FROM Artiste")->fetchAll();
?>

<div class="card p-4 shadow-sm">
    <h4>Enregistrer une œuvre</h4>
    <form method="POST">
        <label>Nom de l'œuvre</label>
        <input type="text" name="nom" class="form-control mb-3" required>
        
        <label>Année</label>
        <input type="number" name="annee" class="form-control mb-3">

        <label>Artiste</label>
        <select name="artiste" class="form-select mb-3">
            <option value="">-- Aucun (Trésor Royal) --</option>
            <?php foreach($arts as $a) echo "<option value='".$a['idartiste']."'>".$a['prenom']." ".$a['nom']."</option>"; ?>
        </select>

        <label>Catégorie</label>
        <select name="categorie" class="form-select mb-3" required>
            <?php foreach($cats as $c) echo "<option value='".$c['idcategorie']."'>".$c['nomcategorie']."</option>"; ?>
        </select>

        <button name="save" class="btn btn-primary w-100">Enregistrer</button>
    </form>
</div>