<?php

require_once __DIR__ . '/bootstrap.php';

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $atividadeId = isset($_GET['atividade_id']) ? (int)$_GET['atividade_id'] : 0;

    if ($atividadeId <= 0) {
        json_response(['errors' => ['atividade_id' => 'Campo obrigatório']], 422);
    }

    $stmt = $pdo->prepare(
        'SELECT c.id, c.texto, c.created_at, u.nome, u.nome_usuario, u.imagem
         FROM comentarios c
         INNER JOIN usuarios u ON u.id = c.usuario_id
         WHERE c.atividade_id = :aid
         ORDER BY c.created_at DESC'
    );
    $stmt->execute([':aid' => $atividadeId]);
    $comments = $stmt->fetchAll();

    json_response(['data' => $comments]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioId = require_login();
    $payload = json_decode(file_get_contents('php://input'), true);
    $atividadeId = isset($payload['atividade_id']) ? (int)$payload['atividade_id'] : 0;
    $texto = isset($payload['texto']) ? trim($payload['texto']) : '';

    $errors = [];

    if ($atividadeId <= 0) {
        $errors['atividade_id'] = 'Campo obrigatório';
    }

    if (mb_strlen($texto) <= 2) {
        $errors['texto'] = 'não é possível enviar um comentário vazio';
    }

    if ($errors) {
        json_response(['errors' => $errors], 422);
    }

    $atividadeStmt = $pdo->prepare('SELECT id FROM atividades WHERE id = :id');
    $atividadeStmt->execute([':id' => $atividadeId]);
    if (!$atividadeStmt->fetch()) {
        json_response(['error' => 'Atividade não encontrada.'], 404);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO comentarios (usuario_id, atividade_id, texto) VALUES (:uid, :aid, :texto)'
    );
    $stmt->execute([
        ':uid' => $usuarioId,
        ':aid' => $atividadeId,
        ':texto' => $texto,
    ]);

    json_response(['message' => 'Comentário enviado com sucesso.'], 201);
}

json_response(['error' => 'Método não suportado.'], 405);

