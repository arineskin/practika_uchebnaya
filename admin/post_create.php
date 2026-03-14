<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';
require_once __DIR__ . '/../includes/upload.php';

require_admin();

$errors = [];
$form = [
    'title' => '',
    'content' => '',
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

    $image = null;

    if (!$errors) {
        try {
            $image = handle_uploaded_image('image');
            create_post($form['title'], $form['content'], $image, (int) current_user()['id']);
            set_flash('success', 'Пост успешно создан.');
            redirect('admin/posts.php');
        } catch (Throwable $exception) {
            $errors[] = $exception->getMessage();
        }
    }
}

$pageTitle = 'Создание поста | Админка';

include __DIR__ . '/../header.php';
?>
<section class="panel panel--editor">
    <p class="section-kicker">Новая публикация</p>
    <h1>Создание поста</h1>

    <?php if ($errors): ?>
        <div class="form-errors">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="editor-form" method="post" enctype="multipart/form-data">
        <label for="title">Заголовок</label>
        <input id="title" type="text" name="title" value="<?= e($form['title']) ?>" required>

        <label for="content">Текст</label>
        <textarea id="content" name="content" rows="12" required><?= e($form['content']) ?></textarea>

        <label for="image">Изображение</label>
        <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp">
        <p class="input-hint">До 2 МБ. Проверяются расширение и MIME-тип.</p>

        <div class="form-actions">
            <button class="button" type="submit">Сохранить пост</button>
            <a class="button button--ghost" href="<?= e(url('admin/posts.php')) ?>">Отмена</a>
        </div>
    </form>
</section>
<?php include __DIR__ . '/../footer.php'; ?>
