<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

function handle_uploaded_image(string $fieldName): ?string
{
    if (!isset($_FILES[$fieldName]) || ($_FILES[$fieldName]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Не удалось загрузить изображение.');
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new RuntimeException('Размер изображения не должен превышать 2 МБ.');
    }

    $tmpPath = (string) ($file['tmp_name'] ?? '');
    $originalName = (string) ($file['name'] ?? '');
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    if (!in_array($extension, $allowedExtensions, true)) {
        throw new RuntimeException('Разрешены только JPG, PNG, WEBP и GIF.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowedMime = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    if (!in_array($mime, $allowedMime, true)) {
        throw new RuntimeException('Файл не похож на корректное изображение.');
    }

    $fileName = date('YmdHis') . '_' . bin2hex(random_bytes(6)) . '.' . $extension;
    $targetDir = dirname(__DIR__) . '/uploads';
    $targetPath = $targetDir . '/' . $fileName;

    if (!is_dir($targetDir) && !mkdir($targetDir, 0775, true) && !is_dir($targetDir)) {
        throw new RuntimeException('Не удалось создать папку uploads.');
    }

    if (!move_uploaded_file($tmpPath, $targetPath)) {
        throw new RuntimeException('Не удалось сохранить файл на сервере.');
    }

    return 'uploads/' . $fileName;
}
