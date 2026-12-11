<?php
// Добавление товара в корзину покупателя.

$itemId = Cleaner::uint($_GET['id'] ?? 0);
if ($itemId > 0) {
    Eshop::addItemToBasket($itemId);
}

header('Location: /basket');
exit;
