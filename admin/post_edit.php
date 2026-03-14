<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/upload.php';

require_admin();

$postId = max(1, (int) ($_GET['id'] ?? $_POST['id'] ?? 0));
$post = fetch_post_by_id($postId);

if (!$post) {
    set_flash('error', 'Пост не найден.');
    redirect('admin/posts.php');
}

$errors = [];
$form = [
    'title' => $post['title'],
    'content' => $post['content'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['title'] = trim($_POST['title'] ?? '');
    $form['content'] = normalize_text($_POST['content'] ?? '');

    if ($form['title'] === '') {
        $errors[] = 'Заголовок обязателен.';
    }

    if ($form['content'] === '') {
        $errors[] = 'Текст поста обязателен.';
    }

    if (!$errors) {
        try {
            $newImage = handle_uploaded_image('image');
            $imageToSave = $newImage ?? $post['image'];
            update_post($postId, $form['title'], $form['content'], $imageToSave);
            set_flash('success', 'Пост обновлен.');
            redirect('admin/posts.php');
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$pageTitle = 'Редактирование поста | Админка';

include __DIR__ . '/../header.php';
?>
<section class="panel panel--editor">
    <p class="section-kicker">Редактирование</p>
    <h1>Пост #<?= e((string) $post['id']) ?></h1>

    <?php if ($errors): ?>
        <div class="form-errors">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="editor-form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= e((string) $post['id']) ?>">

        <label for="title">Заголовок</label>
        <input id="title" type="text" name="title" value="<?= e($form['title']) ?>" required>

        <label for="content">Текст</label>
        <textarea id="content" name="content" rows="12" required><?= e($form['content']) ?></textarea>

        <label for="image">Новое изображение</label>
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
        <p class="input-hint">Если файл не выбран, сохранится текущее изображение.</p>

        <?php if ($imageUrl = uploaded_image_url($post['image'])): ?>
            <img class="editor-preview" src="<?= e($imageUrl) ?>" alt="<?= e($post['title']) ?>">
        <?php endif; ?>

        <div class="form-actions">
            <button class="button" type="submit">Сохранить изменения</button>
            <a class="button button--ghost" href="<?= e(url('admin/posts.php')) ?>">Отмена</a>
        </div>
    </form>
</section>
<?php include __DIR__ . '/../footer.php'; ?>
