<h1>Поступившие заказы:</h1>
<p><a href='/admin'>&larr; Назад в админку</a></p>
<hr>
<?php foreach (Eshop::getOrders() as $order): ?>
<article class="card">
<h2>Заказ номер: <?= htmlspecialchars($order->getOrderId()) ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($order->getCustomer()) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($order->getEmail()) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($order->getPhone()) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($order->getAddress()) ?></p>
<p><b>Дата размещения заказа</b>: <?= htmlspecialchars($order->getCreated()) ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
</tr>
<?php $n = 1; $total = 0; foreach ($order->getItems() as $row): ?>
<?php
$book = $row['book'];
$sum = $book->getPrice() * $row['quantity'];
$total += $sum;
?>
<tr>
	<td><?= $n++ ?></td>
	<td><?= htmlspecialchars($book->getTitle()) ?></td>
	<td><?= htmlspecialchars($book->getAuthor()) ?></td>
	<td><?= (int) $book->getPubyear() ?></td>
	<td><?= number_format((float) $book->getPrice(), 2, '.', ' ') ?></td>
	<td><?= (int) $row['quantity'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <strong><?= number_format($total, 2, '.', ' ') ?> руб.</strong></p>
</article>
<?php endforeach; ?>
<?php if (!isset($order)): ?>
<p>Заказов пока нет.</p>
<?php endif; ?>
