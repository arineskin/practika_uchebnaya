<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';

require_admin();

$stats = fetch_dashboard_stats();
$pageTitle = 'Админ-панель | ' . APP_NAME;

include __DIR__ . '/../header.php';
?>
<section class="section-heading">
    <div>
        <p class="section-kicker">Панель управления</p>
        <h1>Административный раздел</h1>
    </div>
</section>

<div class="admin-grid">
    <article class="panel admin-card">
        <p class="section-kicker">Контент</p>
        <h2>Публикации</h2>
        <p>Всего постов: <?= e((string) $stats['posts']) ?></p>
        <a class="button button--full" href="<?= e(url('admin/posts.php')) ?>">Управлять постами</a>
    </article>

    <article class="panel admin-card">
        <p class="section-kicker">Модерация</p>
        <h2>Комментарии</h2>
        <p>Всего комментариев: <?= e((string) $stats['comments']) ?></p>
        <a class="button button--full" href="<?= e(url('admin/comments.php')) ?>">Открыть комментарии</a>
    </article>

    <article class="panel admin-card">
        <p class="section-kicker">Пользователи</p>
        <h2>Участники блога</h2>
        <p>Всего пользователей: <?= e((string) $stats['users']) ?></p>
        <a class="button button--ghost button--full" href="<?= e(url()) ?>">Вернуться на сайт</a>
    </article>
</div>
<?php include __DIR__ . '/../footer.php'; ?>
