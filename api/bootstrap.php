<?php

require_once __DIR__ . '/../config/config.php';

ensure_session_started();

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

function require_login(): int
{
    if (empty($_SESSION['usuario_id'])) {
        json_response(['error' => 'Usuário não autenticado.'], 401);
    }

    return (int)$_SESSION['usuario_id'];
}

