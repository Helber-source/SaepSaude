<?php

require_once __DIR__ . '/bootstrap.php';

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filter = isset($_GET['tipo']) && in_array($_GET['tipo'], ['corrida', 'caminhada', 'trilha'], true)
        ? $_GET['tipo']
        : null;
    $page = max(1, (int)($_GET['page'] ?? 1));
    $perPage = 4;
    $offset = ($page - 1) * $perPage;

    $where = '';
    $params = [];

    if ($filter) {
        $where = 'WHERE a.tipo_atividade = :tipo';
        $params[':tipo'] = $filter;
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM atividades a {$where}");
    $countStmt->execute($params);
    $total = (int)$countStmt->fetchColumn();

    $query = "
        SELECT
            a.id,
            a.tipo_atividade,
            a.distancia_percorrida,
            a.duracao_atividade,
            a.quantidade_calorias,
            a.created_at,
            u.nome AS usuario_nome,
            u.nome_usuario,
            u.imagem,
            (SELECT COUNT(*) FROM curtidas c WHERE c.atividade_id = a.id) AS total_likes,
            (SELECT COUNT(*) FROM comentarios cm WHERE cm.atividade_id = a.id) AS total_comentarios
        FROM atividades a
        INNER JOIN usuarios u ON u.id = a.usuario_id
        {$where}
        ORDER BY a.created_at DESC
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $pdo->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();

    $usuarioId = $_SESSION['usuario_id'] ?? null;

    if ($usuarioId) {
        $likeStmt = $pdo->prepare('SELECT atividade_id FROM curtidas WHERE usuario_id = :uid AND atividade_id IN (%s)');
        $ids = array_column($rows, 'id');
        if ($ids) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $likeStmt = $pdo->prepare("SELECT atividade_id FROM curtidas WHERE usuario_id = ? AND atividade_id IN ({$placeholders})");
            $likeStmt->execute(array_merge([$usuarioId], $ids));
            $liked = $likeStmt->fetchAll(PDO::FETCH_COLUMN);
            $likedMap = array_flip($liked);
        } else {
            $likedMap = [];
        }
    } else {
        $likedMap = [];
    }

    $activities = array_map(static function (array $row) use ($likedMap) {
        return [
            'id' => (int)$row['id'],
            'tipo_atividade' => $row['tipo_atividade'],
            'distancia_km' => round($row['distancia_percorrida'] / 1000, 2),
            'duracao_horas' => round($row['duracao_atividade'] / 60, 2),
            'quantidade_calorias' => (int)$row['quantidade_calorias'],
            'created_at' => $row['created_at'],
            'usuario' => [
                'nome' => $row['usuario_nome'],
                'nome_usuario' => $row['nome_usuario'],
                'imagem' => $row['imagem'],
            ],
            'total_likes' => (int)$row['total_likes'],
            'total_comentarios' => (int)$row['total_comentarios'],
            'liked' => isset($likedMap[$row['id']]),
        ];
    }, $rows);

    json_response([
        'data' => $activities,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $perPage > 0 ? (int)ceil($total / $perPage) : 1,
        ],
    ]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioId = require_login();
    $payload = json_decode(file_get_contents('php://input'), true);

    $tipo = $payload['tipo_atividade'] ?? '';
    $distancia = $payload['distancia_percorrida'] ?? null;
    $duracao = $payload['duracao_atividade'] ?? null;
    $calorias = $payload['quantidade_calorias'] ?? null;

    $errors = [];

    if (!in_array($tipo, ['corrida', 'caminhada', 'trilha'], true)) {
        $errors['tipo_atividade'] = 'Campo obrigatório';
    }

    if (!is_numeric($distancia) || $distancia <= 0) {
        $errors['distancia_percorrida'] = 'Campo obrigatório';
    }

    if (!is_numeric($duracao) || $duracao <= 0) {
        $errors['duracao_atividade'] = 'Campo obrigatório';
    }

    if (!is_numeric($calorias) || $calorias <= 0) {
        $errors['quantidade_calorias'] = 'Campo obrigatório';
    }

    if ($errors) {
        json_response(['errors' => $errors], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO atividades (usuario_id, tipo_atividade, distancia_percorrida, duracao_atividade, quantidade_calorias)
         VALUES (:usuario_id, :tipo, :distancia, :duracao, :calorias)'
    );

    $stmt->execute([
        ':usuario_id' => $usuarioId,
        ':tipo' => $tipo,
        ':distancia' => (int)$distancia,
        ':duracao' => (int)$duracao,
        ':calorias' => (int)$calorias,
    ]);

    json_response(['message' => 'Atividade criada com sucesso.'], 201);
}

json_response(['error' => 'Método não suportado.'], 405);

