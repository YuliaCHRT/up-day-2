<?php
interface Pet {
    public function play();
}
abstract class Animal {
    public $name;
    public function __construct($name) {
        $this->name = $name;
    }
    abstract public function makeSound();
    public function introduce() {
        echo "Меня зовут {$this->name}, и я говорю: " . $this->makeSound() . "<br>";
    }
}

class Dog extends Animal implements Pet {
    public function makeSound() {
        return "Гав!";
    }
    public function play() {
        echo "{$this->name} грызет мячик и рычит игриво<br>";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound() {
        return "Мяу!";
    }
    public function play() {
        echo "{$this->name} играет с ниточкой<br>";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Боба"),
    new Cat("Биба"),
    new Cow("Лупа"),
];

echo "Знакомство:<br>";
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<br>Игры домашних питомцев:<br>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    } else {
        echo "{$animal->name} не домашний питомец.<br>";
    }
}
?>