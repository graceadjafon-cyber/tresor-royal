=
+
<?php 
require "db.php"; 
include "header.php"; 

// 1. Récupérer l'œuvre à modifier
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $bd->prepare("SELECT * FROM Oeuvre WHERE idoeuvre = ?");
    $stmt->execute([$id]);
    $o = $stmt->fetch();
}

// 2. Traiter la mise à jour
if (isset($_POST['update'])) {
    $nom = $_POST['nom'];
    $desc = $_POST['description'];
    $annee = !empty($_POST['annee']) ? $_POST['annee'] : NULL;
    $art = !empty($_POST['artiste']) ? $_POST['artiste'] : NULL;
    $cat = $_POST['categorie'];
    $id = $_POST['id'];

    $upd = $bd->prepare("UPDATE Oeuvre SET nom=?, description=?, annee=?, idartiste=?, idcategorie=? WHERE idoeuvre=?");
    $upd->execute([$nom, $desc, $annee, $art, $cat, $id]);
    
    header("location:index.php");
}

$cats = $bd->query("SELECT * FROM Categorie")->fetchAll();
$arts = $bd->query("SELECT * FROM Artiste")->fetchAll();
?>

<div class="card p-4 shadow-sm">
    <h4>Modifier l'œuvre : <?php echo htmlspecialchars($o['nom']); ?></h4>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $o['idoeuvre']; ?>">
        
        <label>Nom de l'œuvre</label>
        <input type="text" name="nom" class="form-control mb-3" value="<?php echo $o['nom']; ?>" required>
        
        <label>Année</label>
        <input type="number" name="annee" class="form-control mb-3" value="<?php echo $o['annee']; ?>">

        <label>Artiste</label>
        <select name="artiste" class="form-select mb-3">
            <option value="">-- Aucun (Trésor Royal) --</option>
            <?php foreach($arts as $a): ?>
                <option value="<?php echo $a['idartiste']; ?>" <?php if($a['idartiste'] == $o['idartiste']) echo 'selected'; ?>>
                    <?php echo $a['prenom']." ".$a['nom']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Catégorie</label>
        <select name="categorie" class="form-select mb-3" required>
            <?php foreach($cats as $c): ?>
                <option value="<?php echo $c['idcategorie']; ?>" <?php if($c['idcategorie'] == $o['idcategorie']) echo 'selected'; ?>>
                    <?php echo $c['nomcategorie']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button name="update" class="btn btn-warning w-100">Mettre à jour</button>
        <a href="index.php" class="btn btn-secondary w-100 mt-2">Annuler</a>
    </form>
</div>