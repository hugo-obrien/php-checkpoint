<?php
class BookIterator implements Iterator
{
    private $stmt;
    private $row = false;
    private $rewound = false;
    private $position = 0;

    public function __construct(PDOStatement $stmt)
    {
        $this->stmt = $stmt;
    }

    public function rewind(): void
    {
        // PDOStatement нельзя перемотать, поэтому обход возможен один раз.
        if ($this->rewound) {
            throw new RuntimeException('BookIterator: повторный обход не поддерживается.');
        }
        $this->rewound = true;
        $this->row = $this->stmt->fetch();
        $this->position = 0;
    }

    public function current(): Book
    {
        return new Book(
            $this->row['title'],
            $this->row['author'],
            $this->row['price'],
            $this->row['pubyear'],
            $this->row['id']
        );
    }

    public function key(): int
    {
        return $this->position;
    }

    public function next(): void
    {
        $this->row = $this->stmt->fetch();
        $this->position++;
    }

    public function valid(): bool
    {
        if ($this->row === false) {
            $this->stmt->closeCursor();
        }
        return $this->row !== false;
    }
}
