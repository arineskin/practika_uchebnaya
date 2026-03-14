<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

header('Content-Type: application/json; charset=utf-8');

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'message' => 'Пользователь не авторизован.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$postId = max(1, (int) ($_POST['post_id'] ?? 0));
$content = normalize_text($_POST['content'] ?? '');

if ($postId < 1 || !fetch_post_by_id($postId)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Пост не существует.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($content === '') {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Комментарий не должен быть пустым.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $commentId = create_comment($postId, (int) current_user()['id'], $content);
} catch (Throwable $exception) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Не удалось сохранить комментарий.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Комментарий добавлен.',
    'comment' => [
        'id' => $commentId,
        'author_name' => current_user()['name'],
        'created_at' => format_date(date('Y-m-d H:i:s')),
        'content' => nl2br(e($content)),
    ],
], JSON_UNESCAPED_UNICODE);
