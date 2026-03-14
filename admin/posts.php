<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';

require_admin();

$posts = fetch_all_posts_for_admin();
$pageTitle = 'Посты | Админка';

include __DIR__ . '/../header.php';
?>
<section class="section-heading">
    <div>
        <p class="section-kicker">Управление публикациями</p>
        <h1>Все посты</h1>
    </div>
    <a class="button" href="<?= e(url('admin/post_create.php')) ?>">Добавить пост</a>
</section>

<section class="panel">
    <?php if (!$posts): ?>
        <p>Публикаций пока нет.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Автор</th>
                    <th>Дата</th>
                    <th>Изображение</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?= e((string) $post['id']) ?></td>
                        <td><?= e($post['title']) ?></td>
                        <td><?= e($post['author_name']) ?></td>
                        <td><?= e(format_date($post['created_at'])) ?></td>
                        <td><?= $post['image'] ? 'Есть' : 'Нет' ?></td>
                        <td class="table-actions">
                            <a href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>">Открыть</a>
                            <a href="<?= e(url('admin/post_edit.php?id=' . (int) $post['id'])) ?>">Редактировать</a>
                            <a class="danger-link" href="<?= e(url('admin/post_delete.php?id=' . (int) $post['id'])) ?>">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../footer.php'; ?>
