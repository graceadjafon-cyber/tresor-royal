<?php
require "db.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $del = $bd->prepare("DELETE FROM Oeuvre WHERE idoeuvre = ?");
    $del->execute([$id]);
}

header("location:index.php");
exit();
?>