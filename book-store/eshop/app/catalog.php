<h1>Каталог товаров</h1>
<p class='admin'><a href='admin'>админка</a></p>
<p>Товаров в <a href='basket'>корзине</a>: <?=
    ($b = Basket::read()) ? count(array_diff_key($b, ['order-id' => true])) : 0
?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach (Eshop::getItemsFromCatalog() as $book): ?>
<tr>
	<td><?= htmlspecialchars($book->getTitle()) ?></td>
	<td><?= htmlspecialchars($book->getAuthor()) ?></td>
	<td><?= (int) $book->getPubyear() ?></td>
	<td><?= number_format((float) $book->getPrice(), 2, '.', ' ') ?></td>
	<td>
		<a href="add_item_to_basket?id=<?= (int) $book->getId() ?>">добавить</a>
	</td>
</tr>
<?php endforeach; ?>
</table>
