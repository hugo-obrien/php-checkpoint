<?php
class Basket
{
    private const COOKIE_NAME = 'eshop';
    private const ORDER_ID_KEY = 'order-id';
    private const LIFETIME = 60 * 60 * 24 * 30;

    private static $items = null;

    public static function init(): void
    {
        if (self::read() === []) {
            self::create();
            self::save();
        }
    }

    public static function create(): void
    {
        self::$items = [
            self::ORDER_ID_KEY => bin2hex(random_bytes(8)),
        ];
    }

    public static function read(): array
    {
        if (!isset($_COOKIE[self::COOKIE_NAME])) {
            self::$items = [];
            return self::$items;
        }

        $data = json_decode((string) $_COOKIE[self::COOKIE_NAME], true);
        if (!is_array($data)) {
            self::$items = [];
            return self::$items;
        }

        self::$items = $data;
        return self::$items;
    }

    public static function add($itemId, $quantity = 1): void
    {
        if (self::$items === null) {
            self::read();
        }

        $itemId = (int) $itemId;
        $quantity = max(1, (int) $quantity);

        if (isset(self::$items[$itemId])) {
            self::$items[$itemId] += $quantity;
        } else {
            self::$items[$itemId] = $quantity;
        }
    }

    public static function remove($itemId): void
    {
        if (self::$items === null) {
            self::read();
        }

        unset(self::$items[(int) $itemId]);
    }

    public static function save(): void
    {
        // shortcut: корзина в куке упирается в лимит 4 КБ; при росте каталога
        // переносить хранение в сессию или таблицу БД.
        setcookie(self::COOKIE_NAME, json_encode(self::$items), [
            'expires' => time() + self::LIFETIME,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function clear(): void
    {
        self::$items = [];
        self::save();
    }
}
