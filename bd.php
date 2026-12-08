<?php
function connexion_bd(): PDO {
    $hote = getenv('DB_HOST') ?: 'localhost';
    $nom  = getenv('DB_NAME') ?: 'boggle';
    $user = getenv('DB_USER') ?: 'boggle_app';
    $mdp  = getenv('DB_PASS') ?: '';
    return new PDO("pgsql:host=$hote;dbname=$nom", $user, $mdp,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
