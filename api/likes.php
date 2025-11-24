<?php

require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Método não suportado.'], 405);
}

$usuarioId = require_login();
$payload = json_decode(file_get_contents('php://input'), true);
$atividadeId = isset($payload['atividade_id']) ? (int)$payload['atividade_id'] : 0;

if ($atividadeId <= 0) {
    json_response(['errors' => ['atividade_id' => 'Campo obrigatório']], 422);
}

$pdo = get_pdo();

$atividadeStmt = $pdo->prepare('SELECT id FROM atividades WHERE id = :id');
$atividadeStmt->execute([':id' => $atividadeId]);

if (!$atividadeStmt->fetch()) {
    json_response(['error' => 'Atividade não encontrada.'], 404);
}

$likeStmt = $pdo->prepare('SELECT id FROM curtidas WHERE usuario_id = :uid AND atividade_id = :aid');
$likeStmt->execute([':uid' => $usuarioId, ':aid' => $atividadeId]);
$existing = $likeStmt->fetch();

if ($existing) {
    $delete = $pdo->prepare('DELETE FROM curtidas WHERE id = :id');
    $delete->execute([':id' => $existing['id']]);
    $liked = false;
} else {
    $insert = $pdo->prepare('INSERT INTO curtidas (usuario_id, atividade_id) VALUES (:uid, :aid)');
    $insert->execute([':uid' => $usuarioId, ':aid' => $atividadeId]);
    $liked = true;
}

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM curtidas WHERE atividade_id = :aid');
$countStmt->execute([':aid' => $atividadeId]);
$total = (int)$countStmt->fetchColumn();

json_response([
    'liked' => $liked,
    'total_likes' => $total,
]);

