<?php
// Сохранение заказа: входные данные из формы, заказ и корзина.

$customer = Cleaner::str($_POST['customer'] ?? '');
$email = Cleaner::str($_POST['email'] ?? '');
$phone = Cleaner::str($_POST['phone'] ?? '');
$address = Cleaner::str($_POST['address'] ?? '');

if ($customer === '' || $email === '' || $phone === '' || $address === '') {
    echo '<p>Заполните все поля заказа.</p>';
    echo '<p><a href="create_order">Вернуться к форме</a></p>';
    return;
}

$order = new Order($customer, $email, $phone, $address);

try {
    Eshop::saveOrder($order);
    header('Location: /catalog');
    exit;
} catch (Throwable $e) {
    errors_log('Сохранение заказа: ' . $e->getMessage(), $e->getFile(), $e->getLine());
    echo '<p>Не удалось сохранить заказ: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<p><a href="create_order">Вернуться к форме</a></p>';
}
