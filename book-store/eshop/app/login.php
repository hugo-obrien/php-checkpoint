<?php
// Входит администратор.

$login = Cleaner::str($_POST['login'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($login === '' || $password === '') {
    echo '<p>Введите логин и пароль.</p>';
    echo '<p><a href="enter">Вернуться ко входу</a></p>';
    return;
}

$user = Eshop::userGet(new User($login, $password, ''));

if ($user !== null && password_verify($password, $user->getPassword())) {
    Eshop::logIn($user);
    header('Location: /admin');
    exit;
}

echo '<p>Неверный логин или пароль.</p>';
echo '<p><a href="enter">Вернуться ко входу</a></p>';
