<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<?php $items = Eshop::getItemsFromBasket(); ?>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Удалить</th>
</tr>
<?php $n = 1; $total = 0; foreach ($items as $row): ?>
<?php
$book = $row['book'];
$sum = $book->getPrice() * $row['quantity'];
$total += $sum;
$id = (int) $book->getId();
?>
<tr>
	<td><?= $n++ ?></td>
	<td><?= htmlspecialchars($book->getTitle()) ?></td>
	<td><?= htmlspecialchars($book->getAuthor()) ?></td>
	<td><?= (int) $book->getPubyear() ?></td>
	<td><?= number_format((float) $book->getPrice(), 2, '.', ' ') ?></td>
	<td><?= (int) $row['quantity'] ?></td>
	<td><a href="remove_item_from_basket?id=<?= $id ?>">удалить</a></td>
</tr>
<?php endforeach; ?>
</table>

<p>Всего товаров в корзине на сумму: <?= number_format($total, 2, '.', ' ') ?> руб.</p>

<?php if ($items === []): ?>
<p>Корзина пуста.</p>
<?php else: ?>
<div style="text-align:center">
	<input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>
<?php endif; ?>
