<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bd.php';
require __DIR__ . '/relais.php';
use PHPMailer\PHPMailer\PHPMailer;

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $pdo = connexion_bd();
            $st = $pdo->prepare('SELECT id FROM utilisateur WHERE email = :e');
            $st->execute(['e' => $email]);
            $u = $st->fetch(PDO::FETCH_ASSOC);
            if ($u) {
                $token = bin2hex(random_bytes(32));
                $hash = hash('sha256', $token);
                $ins = $pdo->prepare("INSERT INTO reinitialisation_mdp (utilisateur_id, token_hash, expire_le)
                                      VALUES (:u, :h, now() + interval '1 hour')");
                $ins->execute(['u' => $u['id'], 'h' => $hash]);

                $base = getenv('APP_URL') ?: 'http://localhost:8000';
                $lien = $base . '/reinitialiser.php?token=' . $token;

                if (getenv('RELAY_API_KEY')) {
                    // En ligne : API relais de l'enseignant
                    envoyer_via_relais($email, $lien);
                } else {
                    // En local : PHPMailer avec le SMTP de l'université
                    $mail = new PHPMailer(true);
                    $mail->isSMTP();
                    $mail->Host       = 'partage.univ-eiffel.fr';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = getenv('SMTP_USER');
                    $mail->Password   = getenv('SMTP_PASS');
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                    $mail->Port       = 465;
                    $mail->CharSet    = 'UTF-8';
                    $mail->setFrom(getenv('SMTP_USER'), 'Boggle');
                    $mail->addAddress($email);
                    $mail->Subject = 'Réinitialisation de votre mot de passe';
                    $mail->Body    = "Pour choisir un nouveau mot de passe, ouvrez ce lien (valable 1 heure) :\n" . $lien;
                    $mail->send();
                }
            }
        } catch (Throwable $e) {
            error_log('Mot de passe oublié : ' . $e->getMessage());
        }
    }
    $message = "Si cette adresse correspond à un compte, un courriel vient d'être envoyé.";
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><link rel="stylesheet" href="style.css"><title>Mot de passe oublié</title></head>
<body>
<h1>Mot de passe oublié</h1>
<?php if ($message): ?><p><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="post">
  <input name="email" type="email" placeholder="adresse e-mail" required>
  <button>Envoyer le lien</button>
</form>
<p><a href="connexion.php">Retour à la connexion</a></p>
</body></html>
