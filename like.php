<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'success' => true,
    'message' => 'Лайки в этом проекте сохраняются на стороне браузера через localStorage.',
], JSON_UNESCAPED_UNICODE);
