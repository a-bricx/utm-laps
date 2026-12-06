<?php
session_start();

$pdo = new PDO(
    'mysql:host=localhost;dbname=prestamo_utm;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

function yo()
{
    return $_SESSION['u'] ?? null;
}

function need()
{
    if (!yo()) {
        header('Location: login.php');
        exit;
    }
}

function h($s)
{
    return htmlspecialchars((string)$s);
}

function f($d)
{
    static $m = ['', 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    $t = strtotime($d);

    return date('j', $t) . ' ' . $m[date('n', $t)];
}

function badge($e)
{
    $n = [
        'disponible' => 'Disponible',
        'prestado' => 'En préstamo',
        'reservado' => 'Reservado',
        'mantenimiento' => 'Mantenimiento'
    ];

    return '<span class="b b-' . $e . '">' . $n[$e] . '</span>';
}

function tile($l)
{
    return '<div class=tile>💻<small>' . h($l['codigo']) . '</small></div>';
}

function head()
{
     echo '<!doctype html><html lang=es><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>UTM Laps</title><link rel=icon href=favicon.png><link rel=stylesheet href=app.css><body><main class=phone><div class=scr>';
}

function foot($tab = '')
{
    echo '</div>';

    if ($tab) {
        echo '<nav>';

        foreach ([
            'index' => ['🏠', 'Inicio'],
            'equipos' => ['💻', 'Equipos'],
            'prestamos' => ['📋', 'Préstamos'],
            'perfil' => ['👤', 'Perfil']
        ] as $k => $v) {
            echo '<a href="' . $k . '.php" class="' . ($k == $tab ? 'on' : '') . '"><i>' . $v[0] . '</i>' . $v[1] . '</a>';
        }

        echo '</nav>';
    }

    echo '</main>';
}