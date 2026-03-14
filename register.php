<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/data.php';

if (is_logged_in()) {
    redirect();
}

$errors = [];
$form = [
    'name' => '',
    'email' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form['name'] = trim($_POST['name'] ?? '');
    $form['email'] = trim($_POST['email'] ?? '');
    $password = (string) ($_POST['password'] ?? '');
    $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

    if ($form['name'] === '') {
        $errors[] = 'Имя обязательно.';
    }

    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Укажите корректный email.';
    } elseif (email_exists($form['email'])) {
        $errors[] = 'Пользователь с таким email уже существует.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Пароль должен быть не короче 6 символов.';
    }

    if ($password !== $passwordConfirmation) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        create_user($form['name'], $form['email'], password_hash($password, PASSWORD_DEFAULT));
        set_flash('success', 'Регистрация прошла успешно. Теперь войдите в систему.');
        redirect('login.php');
    }
}

$pageTitle = 'Регистрация | ' . APP_NAME;

include __DIR__ . '/header.php';
?>
<section class="panel panel--auth">
    <p class="section-kicker">Новый аккаунт</p>
    <h1>Регистрация</h1>
    <p>Создайте аккаунт, чтобы участвовать в обсуждениях и сохранять персональный опыт взаимодействия с публикациями.</p>

    <?php if ($errors): ?>
        <div class="form-errors">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form class="auth-form" method="post">
        <label for="name">Имя</label>
        <input id="name" type="text" name="name" value="<?= e($form['name']) ?>" required>

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e($form['email']) ?>" required>

        <label for="password">Пароль</label>
        <input id="password" type="password" name="password" minlength="6" required>

        <label for="password_confirmation">Подтверждение пароля</label>
        <input id="password_confirmation" type="password" name="password_confirmation" minlength="6" required>

        <button class="button button--full" type="submit">Зарегистрироваться</button>
    </form>
</section>
<?php include __DIR__ . '/footer.php'; ?>
