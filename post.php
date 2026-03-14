<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

$postId = max(1, (int) ($_GET['id'] ?? 0));
$post = fetch_post_by_id($postId);
$pageTitle = $post ? $post['title'] . ' | ' . APP_NAME : 'Пост не найден | ' . APP_NAME;

include __DIR__ . '/header.php';
?>
<?php if (!$post): ?>
    <section class="panel panel--narrow">
        <h1>Пост не найден</h1>
        <p>Возможно, материал был удален или ссылка указана неверно.</p>
        <a class="button" href="<?= e(url()) ?>">Вернуться к списку статей</a>
    </section>
<?php else: ?>
    <?php $comments = fetch_comments_for_post($postId); ?>
    <div class="article-layout">
        <article class="article-card">
            <div class="article-meta">
                <span><?= e($post['author_name']) ?></span>
                <span><?= e(format_date($post['created_at'])) ?></span>
            </div>
            <h1><?= e($post['title']) ?></h1>

            <?php if ($imageUrl = uploaded_image_url($post['image'])): ?>
                <img class="article-image" src="<?= e($imageUrl) ?>" alt="<?= e($post['title']) ?>">
            <?php endif; ?>

            <div class="article-content">
                <?= render_post_text($post['content']) ?>
            </div>

            <div class="article-actions">
                <button
                    class="like-button like-button--large"
                    type="button"
                    data-like-button
                    data-post-id="<?= e((string) $post['id']) ?>"
                    data-initial-likes="<?= e((string) ((int) $post['id'] % 4 + 2)) ?>"
                >
                    <span>Нравится статья</span>
                    <strong data-like-count><?= e((string) ((int) $post['id'] % 4 + 2)) ?></strong>
                </button>
            </div>

            <section class="comments-section">
                <div class="section-heading">
                    <div>
                        <p class="section-kicker">Обсуждение</p>
                        <h2>Комментарии</h2>
                    </div>
                </div>

                <div class="comments-list" id="comments-list">
                    <?php if (!$comments): ?>
                        <div class="comment-empty" data-comment-empty>Пока нет комментариев. Станьте первым участником обсуждения.</div>
                    <?php else: ?>
                        <?php foreach ($comments as $comment): ?>
                            <article class="comment-card">
                                <div class="comment-card__meta">
                                    <strong><?= e($comment['author_name']) ?></strong>
                                    <span><?= e(format_date($comment['created_at'])) ?></span>
                                </div>
                                <p><?= nl2br(e($comment['content'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if (is_logged_in()): ?>
                    <form class="comment-form" data-comment-form>
                        <input type="hidden" name="post_id" value="<?= e((string) $post['id']) ?>">
                        <label for="content">Ваш комментарий</label>
                        <textarea id="content" name="content" rows="5" maxlength="2000" required placeholder="Напишите, что думаете о статье"></textarea>
                        <div class="form-actions">
                            <button class="button" type="submit">Отправить комментарий</button>
                            <span class="form-status" data-comment-status></span>
                        </div>
                    </form>
                    <script src="<?= e(url('assets/js/comments.js')) ?>?v=<?= e(asset_version()) ?>" defer></script>
                <?php else: ?>
                    <div class="panel panel--soft">
                        Чтобы оставить комментарий, необходимо <a href="<?= e(url('login.php')) ?>">войти в систему</a>.
                    </div>
                <?php endif; ?>
            </section>
        </article>

        <aside class="article-sidebar">
            <section class="panel">
                <p class="section-kicker">О материале</p>
                <ul class="detail-list">
                    <li><strong>Автор:</strong> <?= e($post['author_name']) ?></li>
                    <li><strong>Дата:</strong> <?= e(format_date($post['created_at'])) ?></li>
                    <li><strong>Email автора:</strong> <?= e($post['author_email']) ?></li>
                </ul>
            </section>
            <section class="panel">
                <p class="section-kicker">Навигация</p>
                <a class="button button--ghost button--full" href="<?= e(url()) ?>">Ко всем статьям</a>
                <?php if (is_admin()): ?>
                    <a class="button button--full" href="<?= e(url('admin/post_edit.php?id=' . (int) $post['id'])) ?>">Редактировать пост</a>
                <?php endif; ?>
            </section>
        </aside>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
