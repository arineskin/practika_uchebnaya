<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';

require_admin();

$commentId = max(1, (int) ($_GET['id'] ?? $_POST['id'] ?? 0));
$stmt = db()->prepare(
    'SELECT comments.id, comments.content, posts.title AS post_title
     FROM comments
     INNER JOIN posts ON posts.id = comments.post_id
     WHERE comments.id = :id
     LIMIT 1'
);
$stmt->execute([':id' => $commentId]);
$comment = $stmt->fetch();

if (!$comment) {
    set_flash('error', 'Комментарий не найден.');
    redirect('admin/comments.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    delete_comment($commentId);
    set_flash('success', 'Комментарий удален.');
    redirect('admin/comments.php');
}

$pageTitle = 'Удаление комментария | Админка';

include __DIR__ . '/../header.php';
?>
<section class="panel panel--narrow">
    <p class="section-kicker">Подтверждение удаления</p>
    <h1>Удалить комментарий?</h1>
    <p>Пост: <?= e($comment['post_title']) ?></p>
    <blockquote class="delete-quote"><?= e($comment['content']) ?></blockquote>

    <form class="inline-form" method="post">
        <input type="hidden" name="id" value="<?= e((string) $comment['id']) ?>">
        <button class="button button--danger" type="submit">Удалить комментарий</button>
        <a class="button button--ghost" href="<?= e(url('admin/comments.php')) ?>">Отмена</a>
    </form>
</section>
<?php include __DIR__ . '/../footer.php'; ?>
