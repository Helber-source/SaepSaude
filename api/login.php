<?php

require_once __DIR__ . '/bootstrap.php';

$payload = json_decode(file_get_contents('php://input'), true);

$username = isset($payload['nome_usuario']) ? trim($payload['nome_usuario']) : '';
$password = isset($payload['senha']) ? trim($payload['senha']) : '';

$errors = [];

if ($username === '') {
    $errors['nome_usuario'] = 'Campo obrigatório';
}

if ($password === '') {
    $errors['senha'] = 'Campo obrigatório';
}

if ($errors) {
    json_response(['errors' => $errors], 422);
}

$pdo = get_pdo();
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE nome_usuario = :nome_usuario LIMIT 1');
$stmt->execute([':nome_usuario' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['senha'])) {
    $message = 'nome do usuário ou senha incorreta';
    json_response([
        'errors' => [
            'nome_usuario' => $message,
            'senha' => $message,
        ],
    ], 401);
}

$_SESSION['usuario_id'] = (int)$user['id'];

json_response([
    'message' => 'Login realizado com sucesso.',
    'usuario' => [
        'id' => (int)$user['id'],
        'nome' => $user['nome'],
        'nome_usuario' => $user['nome_usuario'],
        'imagem' => $user['imagem'],
    ],
]);

