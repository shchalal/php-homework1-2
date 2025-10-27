<?php
spl_autoload_register(function ($class) {
    $path = str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});


use Object\Human\Student;
use Object\Technics\Transport\Car;
use Object\Technics\Television;


$student = new Student("Иван", 20);
$student->sayHello();
$student->study();
Student::showCount();

echo "\n";

$car = new Car("Toyota");
$car->refuel(30);
$car->drive();
echo "Осталось топлива: {$car->fuel} л\n";

echo "\n";

$tv = new Television("Samsung");
$tv->turnOn();
Television::info();
$tv->turnOff();
