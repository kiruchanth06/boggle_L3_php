<?php
require __DIR__ . "/bd.php";
$message = '';
$cree = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = $_POST['mdp'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $pseudo)) {
        $message = "Pseudo invalide (3 à 30 caractères : lettres, chiffres, _).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Adresse e-mail invalide.";
    } elseif (strlen($mdp) < 8) {
        $message = "Mot de passe trop court (8 caractères minimum).";
    } else {
        try {
            $pdo = connexion_bd();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $stmt = $pdo->prepare('INSERT INTO utilisateur (pseudo, email, mot_de_passe_hash) VALUES (?, ?, ?)');
            $stmt->execute([$pseudo, $email, password_hash($mdp, PASSWORD_DEFAULT)]);
            $message = "Compte créé !";
            $cree = true;
        } catch (PDOException $e) {
            $message = ($e->getCode() === '23505') ? "Pseudo ou e-mail déjà utilisé." : "Erreur serveur.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Boggle – Inscription</title></head>
<body>
<h1>Créer un compte</h1>
<?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
<?php if ($cree): ?>
  <p><a href="connexion.php">Se connecter</a></p>
<?php else: ?>
<form method="post">
  <p><label>Pseudo <input name="pseudo" required></label></p>
  <p><label>E-mail <input type="email" name="email" required></label></p>
  <p><label>Mot de passe <input type="password" name="mdp" required></label></p>
  <p><label><input type="checkbox" id="voir"> Afficher le mot de passe</label></p>
  <p><button type="submit">S'inscrire</button></p>
</form>
<p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
<?php endif; ?>
<p><a href="index.php">Retour à l'accueil</a></p>
<script>
document.getElementById('voir')?.addEventListener('change', function () {
  document.querySelector('input[name="mdp"]').type = this.checked ? 'text' : 'password';
});
</script>
</body>
</html>
