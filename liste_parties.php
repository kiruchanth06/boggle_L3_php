<?php
require __DIR__ . "/bd.php";
session_start();
if (!isset($_SESSION['pseudo'])) {
    header('Location: connexion.php');
    exit;
}
$pseudo = $_SESSION['pseudo'];
$pdo = connexion_bd();
$sql = "SELECT id,
               donnees->>'statut' AS statut,
               donnees->>'grille' AS grille,
               (donnees->'scores'->>:p2)::int AS score
        FROM partie
        WHERE donnees @> jsonb_build_object('joueurs', jsonb_build_array(CAST(:p1 AS text)))
        ORDER BY id";
$st = $pdo->prepare($sql);
$st->execute(['p1' => $pseudo, 'p2' => $pseudo]);
$parties = $st->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Liste des parties</title></head>
<body>
<h1>Mes parties</h1>
<p>Connecté : <?= htmlspecialchars($pseudo) ?> — <a href="deconnexion.php">Se déconnecter</a></p>
<p><a href="nouvelle_partie.php"><button type="button">Nouvelle partie</button></a></p>
<?php if (!$parties): ?>
  <p>Aucune partie pour le moment.</p>
<?php else: ?>
  <table border="1" cellpadding="6">
    <tr><th>N°</th><th>Statut</th><th>Grille</th><th>Score</th></tr>
    <?php foreach ($parties as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td>
        <td><?= htmlspecialchars((string)$p['statut']) ?></td>
        <td><?= htmlspecialchars((string)$p['grille']) ?></td>
        <td><?= htmlspecialchars((string)$p['score']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
</body></html>
