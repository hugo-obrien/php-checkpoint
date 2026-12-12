<h1>Каталог товаров</h1>
<p class='admin'><a href='/admin'>админка</a></p>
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
	<td class="tr-buttons">
		<a class="btn" href="add_item_to_basket?id=<?= (int) $book->getId() ?>">В корзину</a>
	</td>
</tr>
<?php endforeach; ?>
</table>
<?php if (count(Basket::read()) === 0): ?>
<p>Каталог пуст. Добавьте товары из админки.</p>
<?php endif; ?>
