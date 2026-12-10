<?php
require __DIR__ . '/bd.php';

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$pdo = connexion_bd();
$ligne = null;
if (preg_match('/^[0-9a-f]{64}$/', $token)) {
    $st = $pdo->prepare('SELECT id, utilisateur_id FROM reinitialisation_mdp
                         WHERE token_hash = :h AND NOT utilise AND expire_le > now()');
    $st->execute(['h' => hash('sha256', $token)]);
    $ligne = $st->fetch(PDO::FETCH_ASSOC);
}

$message = '';
$fini = false;
if ($ligne && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $mdp = $_POST['mdp'] ?? '';
    $conf = $_POST['confirmation'] ?? '';
    if (strlen($mdp) < 8) {
        $message = 'Le mot de passe doit contenir au moins 8 caractères.';
    } elseif ($mdp !== $conf) {
        $message = 'Les deux mots de passe ne correspondent pas.';
    } else {
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE utilisateur SET mot_de_passe_hash = :m WHERE id = :u')
            ->execute(['m' => password_hash($mdp, PASSWORD_DEFAULT), 'u' => $ligne['utilisateur_id']]);
        $pdo->prepare('UPDATE reinitialisation_mdp SET utilise = true WHERE id = :i')
            ->execute(['i' => $ligne['id']]);
        $pdo->commit();
        $fini = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Nouveau mot de passe</title></head>
<body>
<h1>Nouveau mot de passe</h1>
<?php if ($fini): ?>
  <p>Mot de passe modifié. <a href="connexion.php">Se connecter</a></p>
<?php elseif (!$ligne): ?>
  <p>Ce lien est invalide ou a expiré. <a href="mot_de_passe_oublie.php">Refaire une demande</a></p>
<?php else: ?>
  <?php if ($message): ?><p style="color:red"><?= htmlspecialchars($message) ?></p><?php endif; ?>
  <form method="post">
    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
    <p><input name="mdp" type="password" placeholder="nouveau mot de passe" required></p>
    <p><input name="confirmation" type="password" placeholder="confirmation" required></p>
    <p><label><input type="checkbox" id="voir"> Afficher les mots de passe</label></p>
    <p><button>Changer le mot de passe</button></p>
  </form>
  <script>
  document.getElementById('voir').addEventListener('change', function () {
    var type = this.checked ? 'text' : 'password';
    document.querySelectorAll('input[name="mdp"], input[name="confirmation"]').forEach(function (champ) {
      champ.type = type;
    });
  });
  </script>
<?php endif; ?>
<p><a href="connexion.php">Retour à la connexion</a> · <a href="index.php">Retour à l'accueil</a></p>
</body></html>
