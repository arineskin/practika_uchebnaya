<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';

require_admin();

$postId = max(1, (int) ($_GET['id'] ?? $_POST['id'] ?? 0));
$post = fetch_post_by_id($postId);

if (!$post) {
    set_flash('error', 'Пост не найден.');
    redirect('admin/posts.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    delete_post($postId);
    set_flash('success', 'Пост и связанные комментарии удалены.');
    redirect('admin/posts.php');
}

$pageTitle = 'Удаление поста | Админка';

include __DIR__ . '/../header.php';
?>
<section class="panel panel--narrow">
    <p class="section-kicker">Подтверждение удаления</p>
    <h1><?= e($post['title']) ?></h1>
    <p>После удаления исчезнут сам пост и все связанные комментарии.</p>

    <form class="inline-form" method="post">
        <input type="hidden" name="id" value="<?= e((string) $post['id']) ?>">
        <button class="button button--danger" type="submit">Удалить пост</button>
        <a class="button button--ghost" href="<?= e(url('admin/posts.php')) ?>">Отмена</a>
    </form>
</section>
<?php include __DIR__ . '/../footer.php'; ?>
