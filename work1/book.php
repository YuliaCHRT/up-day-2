<?php
class Book {
    public $title;
    public $author;
    private $year;
    private $pages;

    // Конструктор
    public function __construct($title, $author, $year, $pages) {
        $this->title = $title;
        $this->author = $author;
        $this->setYear($year); // Используем сеттер для проверки года сразу
        $this->pages = $pages;
    }

    private function validateYear($y) {
        $currentYear = (int)date("Y");
        if ($y < 1450 || $y > $currentYear) {
            return 0;
        }
        return $y;
    }

    public function getYear() {
        return $this->year;
    }

    public function setYear($y) {
        $this->year = $this->validateYear($y);
    }

    public function getInfo() {
        $yearStr = ($this->year == 0) ? "год неизвестен" : "{$this->year} г.";
        return "\"{$this->title}\", {$this->author}, {$yearStr}, {$this->pages} стр.";
    }
    public function isThick() { // если книга толстая, то
        return $this->pages > 500;
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Гарри Поттер", "Дж. К. Роулинг", 1997, 300);
$book3 = new Book("Будущее PHP", "Неизвестный автор", 2030, 600); // Год из будущего -> станет 0

$books = [$book1, $book2, $book3];

foreach ($books as $book) {
    echo $book->getInfo();
    if ($book->isThick()) {
        echo " — объёмное издание";
    }
    echo "<br>";
}
?>
