<?php
class Eshop
{
    private static $pdo = null;

    public static function init(array $db): void
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $db['host'],
            $db['port'] ?? '3306',
            $db['name'],
            $db['charset'] ?? 'utf8mb4'
        );

        self::$pdo = new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public static function getPdo(): PDO
    {
        if (self::$pdo === null) {
            throw new RuntimeException('Eshop::init() не вызван. Сначала вызовите Eshop::init().');
        }
        return self::$pdo;
    }

    public static function addItemToCatalog(Book $book): int
    {
        $stmt = self::getPdo()->prepare('CALL spAddItemToCatalog(:title, :author, :price, :pubyear)');
        $stmt->execute([
            ':title' => $book->getTitle(),
            ':author' => $book->getAuthor(),
            ':price' => $book->getPrice(),
            ':pubyear' => $book->getPubyear(),
        ]);
        $id = (int) $stmt->fetchColumn();
        $stmt->closeCursor();
        return $id;
    }

    public static function getItemsFromCatalog(): BookIterator
    {
        $stmt = self::getPdo()->prepare('CALL spGetCatalog()');
        $stmt->execute();
        return new BookIterator($stmt);
    }

    public static function addItemToBasket($itemId, $quantity = 1): void
    {
        Basket::add($itemId, $quantity);
        Basket::save();
    }

    public static function removeItemFromBasket($itemId): void
    {
        Basket::remove($itemId);
        Basket::save();
    }

    public static function getItemsFromBasket(): array
    {
        $basket = Basket::read();
        $ids = [];
        foreach ($basket as $key => $quantity) {
            if ($key !== 'order-id' && (int) $quantity > 0) {
                $ids[] = (int) $key;
            }
        }

        if ($ids === []) {
            return [];
        }

        $stmt = self::getPdo()->prepare('CALL spGetItemsForBasket(:ids)');
        $stmt->execute([':ids' => implode(',', $ids)]);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $result = [];
        foreach ($rows as $row) {
            $result[] = [
                'book' => new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['id']),
                'quantity' => (int) $basket[$row['id']],
            ];
        }
        return $result;
    }

    public static function saveOrder(Order $order): int
    {
        $pdo = self::getPdo();
        $basket = Basket::read();
        $orderId = (string) ($basket['order-id'] ?? bin2hex(random_bytes(8)));
        $items = $basket;
        unset($items['order-id']);

        if ($items === []) {
            throw new RuntimeException('Корзина пуста. Нельзя оформить заказ.');
        }

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('CALL spSaveOrder(:order_id, :customer, :email, :phone, :address)');
            $stmt->execute([
                ':order_id' => $orderId,
                ':customer' => $order->getCustomer(),
                ':email' => $order->getEmail(),
                ':phone' => $order->getPhone(),
                ':address' => $order->getAddress(),
            ]);
            $dbOrderId = (int) $stmt->fetchColumn();
            $stmt->closeCursor();

            $stmt = $pdo->prepare('CALL spSaveOrderedItems(:db_order_id, :item_id, :quantity)');
            foreach ($items as $itemId => $quantity) {
                $stmt->execute([
                    ':db_order_id' => $dbOrderId,
                    ':item_id' => (int) $itemId,
                    ':quantity' => max(1, (int) $quantity),
                ]);
                $stmt->closeCursor();
            }

            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }

        Basket::clear();
        return $dbOrderId ?? 0;
    }

    public static function getOrders(): OrderIterator
    {
        $pdo = self::getPdo();

        $stmt = $pdo->prepare('CALL spGetOrders()');
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $orders = [];
        foreach ($rows as $row) {
            $order = new Order(
                $row['customer'],
                $row['email'],
                $row['phone'],
                $row['address']
            );
            $order->setId($row['id']);
            $order->setOrderId($row['order_id']);
            $order->setCreated($row['created']);
            $order->setItems(self::getItemsForOrder((int) $row['id']));
            $orders[] = $order;
        }

        return new OrderIterator($orders);
    }

    // shortcut: по одному запросу на заказ (N+1). При росте числа заказов
    // вынести spGetOrdersFull с JOIN и грузить позиции одним запросом.
    private static function getItemsForOrder(int $orderId): array
    {
        $stmt = self::getPdo()->prepare('CALL spGetOrderedItems(:order_id)');
        $stmt->execute([':order_id' => $orderId]);
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $items = [];
        foreach ($rows as $row) {
            $items[] = [
                'book' => new Book($row['title'], $row['author'], $row['price'], $row['pubyear'], $row['item_id']),
                'quantity' => (int) $row['quantity'],
            ];
        }
        return $items;
    }

    public static function userAdd(User $user): int
    {
        $stmt = self::getPdo()->prepare('CALL spSaveAdmin(:login, :password, :email)');
        $stmt->execute([
            ':login' => $user->getLogin(),
            ':password' => $user->getPassword(),
            ':email' => $user->getEmail(),
        ]);
        $id = (int) $stmt->fetchColumn();
        $stmt->closeCursor();
        return $id;
    }

    public static function userCheck(User $user): bool
    {
        return self::userGet($user) !== null;
    }

    public static function userGet(User $user): ?User
    {
        $stmt = self::getPdo()->prepare('CALL spGetAdmin(:login)');
        $stmt->execute([':login' => $user->getLogin()]);
        $row = $stmt->fetch();
        $stmt->closeCursor();

        if ($row === false) {
            return null;
        }

        $found = new User($row['login'], $row['password'], $row['email']);
        $found->setId($row['id']);
        $found->setCreated($row['created']);
        return $found;
    }

    public static function createHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function isAdmin(): bool
    {
        return isset($_SESSION['admin']);
    }

    public static function logIn(User $user): void
    {
        $_SESSION['admin'] = $user->getLogin();
    }

    public static function logOut(): void
    {
        unset($_SESSION['admin']);
    }
}
