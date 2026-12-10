<?php
// Envoi du courriel de réinitialisation via l'API relais (version en ligne)
function envoyer_via_relais(string $destinataire, string $lien): bool
{
    $cle = getenv('RELAY_API_KEY');
    if ($cle === false || $cle === '') {
        error_log('Relais : variable RELAY_API_KEY absente');
        return false;
    }
    $corps = json_encode([
        'type' => 'password_reset',
        'to'   => $destinataire,
        'link' => $lien,
    ], JSON_UNESCAPED_SLASHES);

    $ch = curl_init('https://tfressin.fr/elearning/api/v1/send');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $corps,
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . $cle,
            'Content-Type: application/json',
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
    ]);
    $reponse = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);

    if ($reponse === false || $code !== 202) {
        error_log('Relais : code ' . $code);   // jamais le lien ni l'adresse
        return false;
    }
    return true;
}
