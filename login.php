<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

if (is_logged_in()) {
    redirect();
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $errors[] = 'Заполните email и пароль.';
    } else {
        $user = find_user_by_email($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Неверный email или пароль.';
        } else {
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'role' => $user['role'],
            ];

            set_flash('success', 'Вы успешно вошли в систему.');
            redirect();
        }
    }
}

$pageTitle = 'Вход | ' . APP_NAME;

include __DIR__ . '/header.php';
?>
<section class="panel panel--auth">
    <p class="section-kicker">Авторизация</p>
    <h1>Вход в аккаунт</h1>
    <p>После входа вы сможете оставлять комментарии и, при наличии роли admin, управлять контентом.</p>

    <?php if ($errors): ?>
        <div class="form-errors">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="auth-form" method="post">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e($email) ?>" required>

        <label for="password">Пароль</label>
        <input id="password" type="password" name="password" required>

        <button class="button button--full" type="submit">Войти</button>
    </form>
</section>
<?php include __DIR__ . '/footer.php'; ?>
