<?php

// Parent class
class Vehicle {

    public $make;
    public $model;
    protected $speed; // Encapsulation

    // Constructor
    public function __construct($make, $model, $speed = 0) {
        $this->make = $make;   // using $this
        $this->model = $model;
        $this->speed = $speed;
    }

    // Getter
    public function getSpeed() {
        return $this->speed;
    }

    // Setter
    public function setSpeed($speed) {
        $this->speed = $speed;
    }

    // Method
    public function display() {
        echo "Vehicle: $this->make $this->model, Speed: $this->speed km/h<br>";
    }
}

// Child class
class Car extends Vehicle {

    // New method in child class
    public function drive() {
        echo "Car: $this->make $this->model is driving<br>";
    }

    // Method overriding + parent::
    public function display() {
        parent::display(); // calling parent method
        echo "This is a Car (using parent::)<br>";
    }
}

// Object creation
$car = new Car("Toyota", "Hybrid", 120);

// Encapsulation using setter
$car->setSpeed(80);

// Calling overridden method
$car->display();

echo "<br>";

// Calling child class method
$car->drive();



echo "Current speed: " . $car->getSpeed() . " km/h<br>";

?>
