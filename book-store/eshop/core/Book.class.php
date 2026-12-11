<?php
class Book
{
    private $id;
    private $title;
    private $author;
    private $price;
    private $pubyear;

    public function __construct($title, $author, $price, $pubyear, $id = null)
    {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
        $this->pubyear = $pubyear;
        $this->id = $id;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getAuthor()
    {
        return $this->author;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function getPubyear()
    {
        return $this->pubyear;
    }
}
