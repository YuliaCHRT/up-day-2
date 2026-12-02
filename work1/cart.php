<?php
// Класс товара
class Product {
    public $title;
    public $price;

    public function __construct($title, $price) {
        $this->title = $title;
        $this->price = $price;
    }

    public function printInfo() {
        return "{$this->title} - {$this->price} руб.";
    }
}

// Класс корзины
class Cart {
    private $items = [];// Массив товаров
    public static $totalCarts = 0; // Статический счетчик корзин

    public function __construct() {
        self::$totalCarts++;
    }

    public function addProduct(Product $p) {
        $this->items[] = $p;
    }

    // Общая сумма
    public function getTotal() {
        $sum = 0;
        foreach ($this->items as $item) {
            $sum += $item->price;
        }
        return $sum;
    }

    public function getCount() {
        return count($this->items); // count считает сколько предметов в массиве
    }

    // Печать чека
    public function printReceipt() {
        echo "ЧЕК<br>";
        foreach ($this->items as $item) {
            echo $item->printInfo() . "<br>";
        }
        
        $total = $this->getTotal();
        $discount = 0;

        // Скидка 5% если сумма > 10000
        if ($total > 10000) {
            $discount = $total * 0.05;
            echo "Скидка (5%): -" . number_format($discount, 2) . " руб.<br>";
            $total -= $discount; // вычитание скидки из общей суммы
        }

        echo "Итого: " . number_format($total, 2) . " руб.<br>";
        echo "Товаров в корзине: " . $this->getCount() . "<br>";
    }
}

// Создаем товары
$p1 = new Product("Ноутбук", 45000);
$p2 = new Product("Мышь", 1500);
$p3 = new Product("Клавиатура", 3000);
$p4 = new Product("Чехол", 500);

$myCart = new Cart();
$myCart->addProduct($p1);
$myCart->addProduct($p2);
$myCart->addProduct($p3);
$myCart->addProduct($p4);

$myCart->printReceipt();

// Создаем еще одну пустую корзину, чтобы проверить статический счетчик
$emptyCart = new Cart();

echo "Всего создано корзин: " . Cart::$totalCarts;
?>