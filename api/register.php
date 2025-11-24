<?php

require_once __DIR__ . '/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Método não suportado.'], 405);
}

$payload = json_decode(file_get_contents('php://input'), true);

$nome = isset($payload['nome']) ? trim($payload['nome']) : '';
$email = isset($payload['email']) ? trim($payload['email']) : '';
$nomeUsuario = isset($payload['nome_usuario']) ? trim($payload['nome_usuario']) : '';
$senha = isset($payload['senha']) ? trim($payload['senha']) : '';
$imagem = isset($payload['imagem']) ? trim($payload['imagem']) : '';

$errors = [];

if ($nome === '') {
    $errors['nome'] = 'Campo obrigatório';
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Campo obrigatório';
}

if ($nomeUsuario === '') {
    $errors['nome_usuario'] = 'Campo obrigatório';
}

if ($senha === '' || mb_strlen($senha) < 6) {
    $errors['senha'] = 'Campo obrigatório';
}

if ($imagem === '') {
    $errors['imagem'] = 'Campo obrigatório';
}

if ($errors) {
    json_response(['errors' => $errors], 422);
}

$pdo = get_pdo();

$uniqueStmt = $pdo->prepare('SELECT COUNT(*) FROM usuarios WHERE email = :email OR nome_usuario = :nome_usuario');
$uniqueStmt->execute([
    ':email' => $email,
    ':nome_usuario' => $nomeUsuario,
]);

if ((int)$uniqueStmt->fetchColumn() > 0) {
    json_response(['errors' => ['nome_usuario' => 'Usuário já existe ou email em uso']], 422);
}

$stmt = $pdo->prepare(
    'INSERT INTO usuarios (nome, email, nome_usuario, imagem, senha) VALUES (:nome, :email, :nome_usuario, :imagem, :senha)'
);

$stmt->execute([
    ':nome' => $nome,
    ':email' => $email,
    ':nome_usuario' => $nomeUsuario,
    ':imagem' => $imagem,
    ':senha' => password_hash($senha, PASSWORD_BCRYPT),
]);

$usuarioId = (int)$pdo->lastInsertId();
$_SESSION['usuario_id'] = $usuarioId;

json_response([
    'message' => 'Usuário cadastrado com sucesso.',
    'usuario' => [
        'id' => $usuarioId,
        'nome' => $nome,
        'nome_usuario' => $nomeUsuario,
        'imagem' => $imagem,
    ],
]);

