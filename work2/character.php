<?php
class GameCharacter {
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name) {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;
        $this->addLog("Персонаж '{$this->name}' создан. HP: {$this->hp}, Уровень: {$this->level}");
    }
    private function addLog($message) {
        $this->log[] = $message;
    }

    public function takeDamage($dmg) {
        $this->hp = max(0, $this->hp - $dmg);
        $this->addLog("Получен урон: {$dmg}. Осталось HP: {$this->hp}");
    }

    public function heal($amount) {
        $this->hp = min(self::MAX_HP, $this->hp + $amount);
        $this->addLog("Исцеление на {$amount}. Текущее HP: {$this->hp}");
    }

    public function levelUp() {
        $this->level++;
        $this->addLog("Уровень повышен! Теперь уровень {$this->level}");
    }

    public function __toString() {
        return "Герой {$this->name}: HP {$this->hp}/" . self::MAX_HP . ", уровень {$this->level}";
    }

    public function __call($name, $args) {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10); 
            $target = $args[0] ?? "неизвестный враг";
            $dmg = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            
            $this->addLog("Атака оружием {$weapon}: урон {$dmg} по цели '{$target}'");
            return "Нанесено {$dmg} урона цели '{$target}' оружием {$weapon}.<br>";
        }
        
        return "Такой способности нет.<br>";
    }

    public function printLog() {
        echo "<ol>";
        foreach ($this->log as $entry) {
            echo "<li>{$entry}</li>";
        }
        echo "</ol>";
    }
}
$hero = new GameCharacter("Артур");

echo $hero->attackWithSword("Гоблин");
echo $hero->attackWithBow("Орк");
echo $hero->attackWithMagic("Дракон");

$hero->takeDamage(35);
$hero->heal(20);
$hero->levelUp();

echo  $hero;

echo "<br>Журнал событий:";
$hero->printLog();

// Проверка несуществующей способности
echo $hero->fly();
?>