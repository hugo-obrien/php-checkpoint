<?php
class OrderIterator implements Iterator
{
    private $orders;
    private $position = 0;

    public function __construct(array $orders)
    {
        $this->orders = array_values($orders);
    }

    public function rewind(): void
    {
        $this->position = 0;
    }

    public function current(): Order
    {
        return $this->orders[$this->position];
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->position++;
    }

    public function valid(): bool
    {
        return isset($this->orders[$this->position]);
    }
}
