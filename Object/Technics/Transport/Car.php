<?php
namespace Object\Technics\Transport;

class Car {
    public $brand;
    public $fuel = 0;
    public static $maxFuel = 50;

    public function __construct($brand) {
        $this->brand = $brand;
    }

    public function refuel($liters) {
        if ($this->fuel + $liters > self::$maxFuel) {
            $this->fuel = self::$maxFuel;
            echo "Бак переполнен! Установлено максимальное значение.\n";
        } else {
            $this->fuel += $liters;
        }
    }

    public function drive() {
        if ($this->fuel > 0) {
            echo "Машина {$this->brand} поехала!\n";
            $this->fuel -= 5;
        } else {
            echo "Нет топлива, нужно заправиться!\n";
        }
    }
}
