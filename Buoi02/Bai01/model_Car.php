<?php
class car
{
    public $brand;
    public $color;
    public function ShowInfo(){
        echo"brand: {$this->brand}, color: {$this->color}<br>";
    }

}
    // tao doi tuong
    $car1= new Car();
    $car1->brand="Toyota";
    $car1->color= "red";
    $car1->ShowInfo();

    // tao doi tuong
    $car2= new Car();
    $car2->brand="Honda";
    $car2->color= "blue";
    $car2->ShowInfo();


?>