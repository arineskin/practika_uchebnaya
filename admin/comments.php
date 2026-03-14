<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';

require_admin();

$comments = fetch_all_comments_for_admin();
$pageTitle = 'Комментарии | Админка';

include __DIR__ . '/../header.php';
?>
<section class="section-heading">
    <div>
        <p class="section-kicker">Модерация</p>
        <h1>Комментарии пользователей</h1>
    </div>
</section>

<section class="panel">
    <?php if (!$comments): ?>
        <p>Комментариев пока нет.</p>
    <?php else: ?>
        <div class="comment-admin-list">
            <?php foreach ($comments as $comment): ?>
                <article class="comment-admin-card">
                    <div class="comment-card__meta">
                        <strong><?= e($comment['author_name']) ?></strong>
                        <span><?= e(format_date($comment['created_at'])) ?></span>
                    </div>
                    <p class="comment-admin-post">
                        К посту:
                        <a href="<?= e(url('post.php?id=' . (int) $comment['post_id'])) ?>"><?= e($comment['post_title']) ?></a>
                    </p>
                    <p><?= nl2br(e($comment['content'])) ?></p>
                    <a class="danger-link" href="<?= e(url('admin/comment_delete.php?id=' . (int) $comment['id'])) ?>">Удалить комментарий</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../footer.php'; ?>
