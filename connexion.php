<?php
require __DIR__ . "/bd.php";
session_start();
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    $pdo = connexion_bd();
    $st = $pdo->prepare('SELECT id, mot_de_passe_hash FROM utilisateur WHERE pseudo = :p');
    $st->execute(['p' => $pseudo]);
    $u = $st->fetch(PDO::FETCH_ASSOC);
    if ($u && password_verify($mdp, $u['mot_de_passe_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['pseudo'] = $pseudo;
        header('Location: liste_parties.php?pseudo=' . urlencode($pseudo));
        exit;
    }
    $erreur = 'Pseudo ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Connexion</title></head>
<body>
<h1>Connexion</h1>
<?php if ($erreur): ?><p style="color:red"><?= htmlspecialchars($erreur) ?></p><?php endif; ?>
<form method="post">
  <input name="pseudo" placeholder="pseudo" required>
  <input name="mdp" type="password" placeholder="mot de passe" required>
  <button>Se connecter</button>
</form>
<p><a href="inscription.php">Créer un compte</a></p>
</body></html>
