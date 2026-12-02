<?php

Class Fraction{
    private $numerator;
    private $denominator;
    const DEFAULT_DENOMINATOR = 1;

    public function __construct($num, $den) {
        $this->numerator = $num;
        if ($den == 0) {
            echo "Предупреждение: знаменатель не может быть 0. Установлено значение по умолчанию.<br>";
            $this->denominator = self::DEFAULT_DENOMINATOR;
        } else {
            $this->denominator = $den;
        }
    }
    public function __toString()
    {
        return "{$this->numerator}/{$this->denominator}";
    }
    public function toDecimal(){
        return round($this->numerator/$this->denominator,2);
    }
    public function __get($name){
        switch ($name) {
            case 'decimal':
                return $this ->toDecimal();
            case 'numerator':
                return $this ->numerator;
            case 'denominator':
                return $this ->denomirator;
            default:
                return "нет такого свойства";
        }
    }
}

$f1 = new Fraction(3, 4);
echo "Обычная дробь: " . $f1 . "<br>";
echo "Десятичное значение: " . $f1->decimal . "<br>";

$f2 = new Fraction(10, 0); // Сработает проверка на 0
echo "Дробь с нулем: " . $f2 . "<br>";
echo "Десятичное значение: " . $f2->decimal . "<br>";
echo $f2->color . "<br>";
?>