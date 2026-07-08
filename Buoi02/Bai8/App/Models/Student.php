<?php

namespace App\Models;

class Person
{
    public $name;
    public $age;

    public function display()
    {
        echo "Họ tên: " . $this->name . "<br>";
        echo "Tuổi: " . $this->age . "<br>";
    }
}

class Student extends Person
{
    public $studentID;

    public function displayStudent()
    {
        echo "Mã sinh viên: " . $this->studentID . "<br>";
        echo "Họ tên: " . $this->name . "<br>";
        echo "Tuổi: " . $this->age . "<br>";
    }
}
?>