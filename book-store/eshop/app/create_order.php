<p><a href='/basket'>&larr; Вернуться в корзину</a></p>
<h1>Оформление заказа</h1>
<form action="save_order" method="post">
    <div>
        <label>Заказчик:</label>
        <input type="text" name="customer" size="50" required />
    </div>
    <div>
        <label>Email заказчика:</label>
        <input type="email" name="email" size="50" required />
    </div>
    <div>
        <label>Телефон для связи:</label>
        <input type="text" name="phone" size="50" required />
    </div>
    <div>
        <label>Адрес доставки:</label>
        <input type="text" name="address" size="50" required />
    </div>
    <div>
        <input type="submit" value="Заказать" />
    </div>
</form>
