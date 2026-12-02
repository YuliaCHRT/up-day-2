<?php
trait Formatter {
    public static $uppercase = false;
    public function format($text) {
        $time = date("d.m.Y H:i");
        $text = self::$uppercase ? mb_strtoupper($text) : $text;
        return "[{$time}] {$text}";
    }
}
interface Notifiable {
    public function send($message);
    public function getChannel();
}
abstract class Notification implements Notifiable {
    use Formatter;
    protected $recipient;
    public function __construct($recipient) {
        $this->recipient = $recipient;
    }
    public function log($message) {
        $channel = $this->getChannel();
        echo $this->format("Канал: {$channel}; Получатель: {$this->recipient}; Сообщение: {$message}") . "<br>";
    }
    abstract public function send($message);
}

// Потомки
class EmailNotification extends Notification {
    public function getChannel() {
        return "Email";
    }
    public function send($message) {
        echo "Письмо отправлено на {$this->recipient}: «{$message}»<br>";
    }
}

class SmsNotification extends Notification {
    public function getChannel() {
        return "SMS";
    }
    public function send($message) {
        echo "SMS на номер {$this->recipient}: «{$message}»<br>";
    }
}

class PushNotification extends Notification {
    public function getChannel() {
        return "Push";
    }
    public function send($message) {
        echo "Push-уведомление для {$this->recipient}: «{$message}»<br>";
    }
}

// Функция массовой рассылки
function notifyAll(array $channels, $message) {
    foreach ($channels as $ch) {
        $ch->send($message);
        $ch->log($message);
        echo "<br>";
    }
}

$subs = [
    new EmailNotification("student@university.ru"),
    new SmsNotification("+79001234567"),
    new PushNotification("user_42"),
];

notifyAll($subs, "Завтра переносится пара по информатике");

echo "Режим UPPERCASE включён:</strong><br>";
Formatter::$uppercase = true;
notifyAll($subs, "Завтра переносится пара по информатике");
?>