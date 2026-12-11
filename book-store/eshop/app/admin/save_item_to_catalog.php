<?php
// Приём данных из формы, очистка и добавление товара в каталог.

$title = Cleaner::str($_POST['title'] ?? '');
$author = Cleaner::str($_POST['author'] ?? '');
$price = (float) str_replace(',', '.', Cleaner::str($_POST['price'] ?? '0'));
$pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);

if ($title === '' || $author === '' || $price <= 0 || $pubyear < 1000 || $pubyear > 2100) {
    // Простое сообщение об ошибке, форма не отправляется на сервер дальше.
    echo '<p>Неверные данные. Название, автор, цена и год издания обязательны.</p>';
    echo '<p><a href="add_item_to_catalog">Вернуться к форме</a></p>';
    return;
}

$book = new Book($title, $author, $price, $pubyear);

try {
    Eshop::addItemToCatalog($book);
    header('Location: add_item_to_catalog');
    exit;
} catch (Throwable $e) {
    errors_log('Добавление товара: ' . $e->getMessage(), $e->getFile(), $e->getLine());
    echo '<p>Не удалось добавить товар в каталог. Попробуйте ещё раз.</p>';
    echo '<p><a href="add_item_to_catalog">Вернуться к форме</a></p>';
}
