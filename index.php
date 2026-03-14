<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$perPage = 5;
$currentPage = max(1, (int) ($_GET['page'] ?? 1));
$totalPosts = count_posts();
$totalPages = max(1, (int) ceil($totalPosts / $perPage));

if ($currentPage > $totalPages) {
    $currentPage = $totalPages;
}

$offset = ($currentPage - 1) * $perPage;
$posts = fetch_posts($perPage, $offset);
$stats = fetch_dashboard_stats();
$latestPosts = fetch_latest_posts(4);
$pageTitle = 'Главная | ' . APP_NAME;

include __DIR__ . '/header.php';
?>
<section class="hero-panel">
    <div>
        <p class="section-kicker">Digital magazine</p>
        <h1>Публикации в карточной сетке, комментарии без перезагрузки и понятная админка.</h1>
        <p class="hero-text">
            Пространство для публикаций, заметок и обсуждений с удобной карточной подачей материалов, живыми комментариями и аккуратной панелью управления.
        </p>
    </div>
    <div class="hero-stats">
        <article class="stat-card">
            <span>Публикаций</span>
            <strong><?= e((string) $stats['posts']) ?></strong>
        </article>
        <article class="stat-card">
            <span>Пользователей</span>
            <strong><?= e((string) $stats['users']) ?></strong>
        </article>
        <article class="stat-card">
            <span>Комментариев</span>
            <strong><?= e((string) $stats['comments']) ?></strong>
        </article>
    </div>
</section>

<div class="content-layout">
    <section class="content-main">
        <div class="section-heading">
            <div>
                <p class="section-kicker">Лента материалов</p>
                <h2>Свежие статьи</h2>
            </div>
            <span class="section-caption">По 5 публикаций на страницу</span>
        </div>

        <?php if (!$posts): ?>
            <div class="panel">
                <p>Пока нет публикаций. Добавьте материалы через админ-панель.</p>
            </div>
        <?php else: ?>
            <div class="post-grid">
                <?php foreach ($posts as $post): ?>
                    <article class="post-card">
                        <div class="post-card__media">
                            <?php if ($imageUrl = uploaded_image_url($post['image'])): ?>
                                <img src="<?= e($imageUrl) ?>" alt="<?= e($post['title']) ?>">
                            <?php else: ?>
                                <div class="post-card__placeholder">Без изображения</div>
                            <?php endif; ?>
                        </div>
                        <div class="post-card__body">
                            <div class="meta-row">
                                <span><?= e($post['author_name']) ?></span>
                                <span><?= e(format_date($post['created_at'])) ?></span>
                            </div>
                            <h3><?= e($post['title']) ?></h3>
                            <p><?= e(truncate_text($post['content'], 200)) ?></p>
                        </div>
                        <div class="post-card__footer">
                            <a class="button button--ghost" href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>">Открыть статью</a>
                            <div class="post-card__actions">
                                <span class="comment-badge"><?= e((string) $post['comments_count']) ?> комм.</span>
                                <button
                                    class="like-button"
                                    type="button"
                                    data-like-button
                                    data-post-id="<?= e((string) $post['id']) ?>"
                                    data-initial-likes="<?= e((string) ((int) $post['id'] % 4 + 2)) ?>"
                                >
                                    <span>Лайк</span>
                                    <strong data-like-count><?= e((string) ((int) $post['id'] % 4 + 2)) ?></strong>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <nav class="pagination" aria-label="Пагинация">
                <a class="button button--ghost<?= $currentPage <= 1 ? ' is-disabled' : '' ?>" href="<?= e(url('?page=' . max(1, $currentPage - 1))) ?>">
                    Назад
                </a>
                <div class="pagination__numbers">
                    <?php for ($page = 1; $page <= $totalPages; $page++): ?>
                        <a class="<?= $page === $currentPage ? 'is-current' : '' ?>" href="<?= e(url('?page=' . $page)) ?>">
                            <?= e((string) $page) ?>
                        </a>
                    <?php endfor; ?>
                </div>
                <a class="button button--ghost<?= $currentPage >= $totalPages ? ' is-disabled' : '' ?>" href="<?= e(url('?page=' . min($totalPages, $currentPage + 1))) ?>">
                    Вперёд
                </a>
            </nav>
        <?php endif; ?>
    </section>

    <aside class="content-sidebar">
        <section class="panel">
            <p class="section-kicker">О платформе</p>
            <h3>Контент в удобном формате</h3>
            <p>Главная страница собрана как современная медиа-лента: карточки публикаций, отдельная информационная панель и быстрый доступ к свежим материалам.</p>
        </section>

        <section class="panel">
            <p class="section-kicker">Последние публикации</p>
            <ul class="sidebar-list">
                <?php foreach ($latestPosts as $post): ?>
                    <li>
                        <a href="<?= e(url('post.php?id=' . (int) $post['id'])) ?>"><?= e($post['title']) ?></a>
                        <span><?= e(format_date($post['created_at'])) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="panel panel--accent">
            <p class="section-kicker">Информация для пользователя</p>
            <ul class="feature-list">
                <li>Гости читают статьи и комментарии.</li>
                <li>Авторизованные пользователи комментируют без перезагрузки страницы.</li>
                <li>Администратор управляет публикациями и модерацией.</li>
            </ul>
        </section>
    </aside>
</div>
<?php include __DIR__ . '/footer.php'; ?>
