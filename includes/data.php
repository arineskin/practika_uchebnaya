<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

function fetch_posts(int $limit, int $offset): array
{
    $sql = <<<SQL
        SELECT posts.id, posts.title, posts.content, posts.image, posts.created_at, posts.user_id,
               users.name AS author_name,
               (SELECT COUNT(*) FROM comments WHERE comments.post_id = posts.id) AS comments_count
        FROM posts
        INNER JOIN users ON users.id = posts.user_id
        ORDER BY posts.created_at DESC, posts.id DESC
        LIMIT :limit OFFSET :offset
    SQL;

    $stmt = db()->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function count_posts(): int
{
    return (int) db()->query('SELECT COUNT(*) FROM posts')->fetchColumn();
}

function fetch_latest_posts(int $limit = 4): array
{
    $stmt = db()->prepare(
        'SELECT id, title, created_at FROM posts ORDER BY created_at DESC, id DESC LIMIT :limit'
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function fetch_post_by_id(int $id): ?array
{
    $sql = <<<SQL
        SELECT posts.id, posts.title, posts.content, posts.image, posts.created_at, posts.user_id,
               users.name AS author_name,
               users.email AS author_email
        FROM posts
        INNER JOIN users ON users.id = posts.user_id
        WHERE posts.id = :id
        LIMIT 1
    SQL;

    $stmt = db()->prepare($sql);
    $stmt->execute([':id' => $id]);
    $post = $stmt->fetch();

    return $post ?: null;
}

function fetch_comments_for_post(int $postId): array
{
    $sql = <<<SQL
        SELECT comments.id, comments.content, comments.created_at,
               users.name AS author_name
        FROM comments
        INNER JOIN users ON users.id = comments.user_id
        WHERE comments.post_id = :post_id
        ORDER BY comments.created_at DESC, comments.id DESC
    SQL;

    $stmt = db()->prepare($sql);
    $stmt->execute([':post_id' => $postId]);

    return $stmt->fetchAll();
}

function fetch_dashboard_stats(): array
{
    return [
        'posts' => (int) db()->query('SELECT COUNT(*) FROM posts')->fetchColumn(),
        'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        'comments' => (int) db()->query('SELECT COUNT(*) FROM comments')->fetchColumn(),
    ];
}

function fetch_recent_comments(int $limit = 10): array
{
    $sql = <<<SQL
        SELECT comments.id, comments.content, comments.created_at, comments.post_id,
               users.name AS author_name, posts.title AS post_title
        FROM comments
        INNER JOIN users ON users.id = comments.user_id
        INNER JOIN posts ON posts.id = comments.post_id
        ORDER BY comments.created_at DESC, comments.id DESC
        LIMIT :limit
    SQL;

    $stmt = db()->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function fetch_all_posts_for_admin(): array
{
    $sql = <<<SQL
        SELECT posts.id, posts.title, posts.image, posts.created_at,
               users.name AS author_name
        FROM posts
        INNER JOIN users ON users.id = posts.user_id
        ORDER BY posts.created_at DESC, posts.id DESC
    SQL;

    return db()->query($sql)->fetchAll();
}

function fetch_all_comments_for_admin(): array
{
    $sql = <<<SQL
        SELECT comments.id, comments.content, comments.created_at, comments.post_id,
               users.name AS author_name, posts.title AS post_title
        FROM comments
        INNER JOIN users ON users.id = comments.user_id
        INNER JOIN posts ON posts.id = comments.post_id
        ORDER BY comments.created_at DESC, comments.id DESC
    SQL;

    return db()->query($sql)->fetchAll();
}

function email_exists(string $email): bool
{
    $stmt = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);

    return (bool) $stmt->fetchColumn();
}

function find_user_by_email(string $email): ?array
{
    $stmt = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function find_user_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $id]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function create_user(string $name, string $email, string $passwordHash, string $role = 'user'): int
{
    $stmt = db()->prepare(
        'INSERT INTO users (name, email, password, role, created_at) VALUES (:name, :email, :password, :role, NOW())'
    );

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':password' => $passwordHash,
        ':role' => $role,
    ]);

    return (int) db()->lastInsertId();
}

function create_comment(int $postId, int $userId, string $content): int
{
    $stmt = db()->prepare(
        'INSERT INTO comments (post_id, user_id, content, created_at) VALUES (:post_id, :user_id, :content, NOW())'
    );

    $stmt->execute([
        ':post_id' => $postId,
        ':user_id' => $userId,
        ':content' => $content,
    ]);

    return (int) db()->lastInsertId();
}

function create_post(string $title, string $content, ?string $image, int $userId): int
{
    $stmt = db()->prepare(
        'INSERT INTO posts (title, content, image, user_id, created_at) VALUES (:title, :content, :image, :user_id, NOW())'
    );

    $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':image' => $image,
        ':user_id' => $userId,
    ]);

    return (int) db()->lastInsertId();
}

function update_post(int $id, string $title, string $content, ?string $image): void
{
    $stmt = db()->prepare(
        'UPDATE posts SET title = :title, content = :content, image = :image WHERE id = :id'
    );

    $stmt->execute([
        ':title' => $title,
        ':content' => $content,
        ':image' => $image,
        ':id' => $id,
    ]);
}

function delete_post(int $id): void
{
    $stmt = db()->prepare('DELETE FROM posts WHERE id = :id');
    $stmt->execute([':id' => $id]);
}

function delete_comment(int $id): void
{
    $stmt = db()->prepare('DELETE FROM comments WHERE id = :id');
    $stmt->execute([':id' => $id]);
}
