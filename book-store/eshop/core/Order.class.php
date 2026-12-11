<?php
class Order
{
    private $id;
    private $orderId;
    private $customer;
    private $email;
    private $phone;
    private $address;
    private $created;
    private $items = [];

    public function __construct($customer, $email, $phone, $address)
    {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getOrderId()
    {
        return $this->orderId;
    }

    public function getCustomer()
    {
        return $this->customer;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPhone()
    {
        return $this->phone;
    }

    public function getAddress()
    {
        return $this->address;
    }

    public function getCreated()
    {
        return $this->created;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function setId($id): void
    {
        $this->id = $id;
    }

    public function setOrderId($orderId): void
    {
        $this->orderId = $orderId;
    }

    public function setCreated($created): void
    {
        $this->created = $created;
    }

    public function setItems(array $items): void
    {
        $this->items = $items;
    }
}
