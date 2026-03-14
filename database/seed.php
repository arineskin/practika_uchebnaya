<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/data.php';

$pdo = db();
$hasUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0;
$hasPosts = (int) $pdo->query('SELECT COUNT(*) FROM posts')->fetchColumn() > 0;

if ($hasUsers || $hasPosts) {
    echo "Seed skipped: data already exists.\n";
    exit;
}

$users = [
    ['name' => 'Администратор', 'email' => 'admin@practice.local', 'password' => 'admin123', 'role' => 'admin'],
    ['name' => 'Анна Смирнова', 'email' => 'anna@example.com', 'password' => 'password123', 'role' => 'user'],
    ['name' => 'Илья Новиков', 'email' => 'ilya@example.com', 'password' => 'password123', 'role' => 'user'],
    ['name' => 'Мария Волкова', 'email' => 'maria@example.com', 'password' => 'password123', 'role' => 'user'],
    ['name' => 'Денис Орлов', 'email' => 'denis@example.com', 'password' => 'password123', 'role' => 'user'],
];

$userIds = [];

foreach ($users as $user) {
    $userIds[$user['email']] = create_user(
        $user['name'],
        $user['email'],
        password_hash($user['password'], PASSWORD_DEFAULT),
        $user['role']
    );
}

$posts = [
    [
        'title' => 'Как устроена компактная блог-платформа на PHP',
        'content' => "Этот материал показывает структуру небольшой контентной платформы без тяжелых фреймворков.\n\nЗдесь используются PHP, MySQL, подготовленные запросы, сессии и небольшое количество JavaScript для комментариев и лайков.",
        'author' => 'admin@practice.local',
    ],
    [
        'title' => 'Карточный интерфейс вместо обычной ленты',
        'content' => "Во второй версии проекта главный акцент сделан на карточную подачу материалов.\n\nТак пользователь быстрее считывает заголовок, изображение, дату и автора публикации.",
        'author' => 'anna@example.com',
    ],
    [
        'title' => 'AJAX-комментарии для живого интерфейса',
        'content' => "Комментарий отправляется через fetch без перезагрузки страницы.\n\nСервер возвращает JSON с данными нового сообщения, а клиент сразу добавляет его в начало списка.",
        'author' => 'ilya@example.com',
    ],
    [
        'title' => 'Почему подготовленные запросы обязательны',
        'content' => "SQL-инъекции остаются одной из самых частых проблем небольших веб-проектов.\n\nPDO с подготовленными выражениями делает код безопаснее и чище.",
        'author' => 'maria@example.com',
    ],
    [
        'title' => 'Админка как панель управления',
        'content' => "Даже компактная административная часть может выглядеть аккуратно.\n\nВместо сухого списка ссылок лучше использовать разделы, карточки и понятные сценарии действий.",
        'author' => 'denis@example.com',
    ],
    [
        'title' => 'Мобильная адаптация без лишней сложности',
        'content' => "Сетка карточек на широком экране может работать в две колонки.\n\nНа телефоне блоки перестраиваются в одну колонку, а боковая панель уходит вниз.",
        'author' => 'admin@practice.local',
    ],
    [
        'title' => 'Как организовать загрузку изображений',
        'content' => "Для файлов нужно проверять расширение, MIME-тип и размер.\n\nДаже в небольшом рабочем проекте это базовое требование безопасности.",
        'author' => 'anna@example.com',
    ],
    [
        'title' => 'Роль администратора и контроль доступа',
        'content' => "Проверка роли обязательно выполняется на сервере в начале каждого файла административной части.\n\nЭто защищает проект даже в том случае, если пользователь попытается открыть URL напрямую.",
        'author' => 'ilya@example.com',
    ],
];

$postIds = [];

foreach ($posts as $post) {
    $postIds[] = create_post($post['title'], $post['content'], null, $userIds[$post['author']]);
}

$comments = [
    [$postIds[0], $userIds['anna@example.com'], 'Отличное введение, хорошо показывает общую структуру проекта.'],
    [$postIds[0], $userIds['ilya@example.com'], 'Нравится, что код остается компактным и без лишней архитектурной перегрузки.'],
    [$postIds[2], $userIds['maria@example.com'], 'AJAX-комментарии действительно делают страницу более живой.'],
    [$postIds[2], $userIds['denis@example.com'], 'Полезно, что новый комментарий появляется сверху без обновления страницы.'],
    [$postIds[4], $userIds['admin@practice.local'], 'Такую админку удобно показывать на защите как отдельный модуль.'],
    [$postIds[6], $userIds['anna@example.com'], 'Проверка MIME-типа часто забывается, а здесь это важный акцент.'],
];

foreach ($comments as [$postId, $userId, $content]) {
    create_comment($postId, $userId, $content);
}

echo "Seed completed.\n";
