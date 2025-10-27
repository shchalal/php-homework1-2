<?php
namespace Object\Human;

class Student {
    public $name;
    public $age;
    public static $count = 0;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
        self::$count++;
    }

    public function study() {
        echo "$this->name сейчас учится.\n";
    }

    public function sayHello() {
        echo "Привет! Я студент $this->name, мне $this->age лет.\n";
    }

    public static function showCount() {
        echo "Создано студентов: " . self::$count . "\n";
    }
}
