<?php
function connexion_bd(): PDO
{
    $url = getenv('DATABASE_URL');
    if ($url) {
        // En ligne (Neon) : tout est dans une seule adresse secrète
        $p = parse_url($url);
        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=require',
            $p['host'],
            $p['port'] ?? 5432,
            ltrim($p['path'], '/')
        );
        $user = $p['user'];
        $pass = $p['pass'];
    } else {
        // En local : base boggle sur ton PC
        $dsn  = 'pgsql:host=' . (getenv('DB_HOST') ?: 'localhost')
              . ';dbname=' . (getenv('DB_NAME') ?: 'boggle');
        $user = getenv('DB_USER') ?: 'boggle_app';
        $pass = getenv('DB_PASS');
    }
    return new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}
