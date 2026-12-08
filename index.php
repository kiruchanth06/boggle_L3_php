<?php
session_start();
$connecte = isset($_SESSION['pseudo']);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Boggle en ligne</title></head>
<body>
<div class="plateau"><span>B</span><span>O</span><span>G</span><span>G</span><span>L</span><span>E</span></div><h1>Boggle en ligne</h1>
<?php if ($connecte): ?>
  <p>Bonjour <?= htmlspecialchars($_SESSION['pseudo']) ?> !</p>
  <ul>
    <li><a href="liste_parties.php">Mes parties</a></li>
    <li><a href="deconnexion.php">Se déconnecter</a></li>
  </ul>
<?php else: ?>
  <p>Bienvenue ! Connecte-toi pour jouer.</p>
  <ul>
    <li><a href="connexion.php">Se connecter</a></li>
    <li><a href="inscription.php">Créer un compte</a></li>
  </ul>
<?php endif; ?>
</body></html>
