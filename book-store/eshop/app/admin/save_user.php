<?php
// Создание администратора.

$login = Cleaner::str($_POST['login'] ?? '');
$password = (string) ($_POST['password'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');

if ($login === '' || $password === '' || $email === '') {
    echo '<p>Заполните логин, пароль и email.</p>';
    echo '<p><a href="create_user">Вернуться к форме</a></p>';
    return;
}

if (Eshop::userCheck(new User($login, $password, $email))) {
    echo '<p>Пользователь с таким логином уже существует.</p>';
    echo '<p><a href="create_user">Вернуться к форме</a></p>';
    return;
}

$user = new User($login, Eshop::createHash($password), $email);

try {
    Eshop::userAdd($user);
    header('Location: /admin');
    exit;
} catch (Throwable $e) {
    errors_log('Создание пользователя: ' . $e->getMessage(), $e->getFile(), $e->getLine());
    echo '<p>Не удалось создать пользователя. Попробуйте ещё раз.</p>';
    echo '<p><a href="create_user">Вернуться к форме</a></p>';
}
