<?php
namespace Object\Technics;

class Television {
    public $brand;
    public $isOn = false;
    public static $maxVolume = 100;

    public function __construct($brand) {
        $this->brand = $brand;
    }

    public function turnOn() {
        $this->isOn = true;
        echo "Телевизор {$this->brand} включен.\n";
    }

    public function turnOff() {
        $this->isOn = false;
        echo "Телевизор {$this->brand} выключен.\n";
    }

    public static function info() {
        echo "Максимальная громкость: " . self::$maxVolume . "\n";
    }
}
