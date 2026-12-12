<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Буквожор — книжный магазин</title>
	<link rel='stylesheet' href='/css/style.css'>
</head>
<body>
<header class="site-header">
	<div class="container header-inner">
		<a class="logo" href="/catalog">
			<span class="logo-mark">Б</span>
			<span class="logo-text">уквожор</span>
		</a>
		<nav class="nav">
			<a href="/catalog">Каталог</a>
			<a href="/basket">Корзина (<?=
				($b = Basket::read()) ? count(array_diff_key($b, ['order-id' => true])) : 0
			?>)</a>
			<?php if (Eshop::isAdmin()): ?>
				<a href="/admin">Админка</a>
			<?php endif; ?>
		</nav>
	</div>
</header>
<main class="container">