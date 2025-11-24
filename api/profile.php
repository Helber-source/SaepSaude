<?php

require_once __DIR__ . '/bootstrap.php';

$pdo = get_pdo();

$empresaStmt = $pdo->prepare('SELECT id, nome, nome_usuario, imagem FROM usuarios WHERE id = :id LIMIT 1');
$empresaStmt->execute([':id' => 1]);
$empresa = $empresaStmt->fetch();

if (!$empresa) {
    json_response(['error' => 'Empresa não configurada.'], 500);
}

$usuarioId = $_SESSION['usuario_id'] ?? null;
$usuario = null;
$totais = [
    'atividades' => 0,
    'calorias' => 0,
];

if ($usuarioId) {
    $userStmt = $pdo->prepare('SELECT id, nome, nome_usuario, imagem FROM usuarios WHERE id = :id LIMIT 1');
    $userStmt->execute([':id' => $usuarioId]);
    $usuario = $userStmt->fetch();

    if ($usuario) {
        $totaisStmt = $pdo->prepare('SELECT COUNT(*) AS total_atividades, COALESCE(SUM(quantidade_calorias), 0) AS total_calorias FROM atividades WHERE usuario_id = :uid');
        $totaisStmt->execute([':uid' => $usuarioId]);
        $data = $totaisStmt->fetch();
        $totais = [
            'atividades' => (int)$data['total_atividades'],
            'calorias' => (int)$data['total_calorias'],
        ];
    }
}

json_response([
    'empresa' => [
        'id' => (int)$empresa['id'],
        'nome' => $empresa['nome'],
        'nome_usuario' => $empresa['nome_usuario'],
        'imagem' => $empresa['imagem'],
    ],
    'usuario' => $usuario ? [
        'id' => (int)$usuario['id'],
        'nome' => $usuario['nome'],
        'nome_usuario' => $usuario['nome_usuario'],
        'imagem' => $usuario['imagem'],
    ] : null,
    'totais' => $totais,
]);

