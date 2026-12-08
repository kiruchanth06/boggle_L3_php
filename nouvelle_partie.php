<?php
session_start();
if (!isset($_SESSION['pseudo'])) {
    header('Location: connexion.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Nouvelle partie</title></head>
<body>
<h1>Nouvelle partie</h1>
<p>Grille en préparation : la partie commence bientôt.</p>
<p><a href="liste_parties.php">Retour à mes parties</a></p>
</body></html>
