<?php
class student{
    private $name;
    private $age;
    public function __construct($name, $age){
        $this->name = $name;
        $this->age = $age;
    }


    public function display(){
        
             echo"Name: {$this->name}, Age: {$this->age}<br> ";
        
    }

    public function __destruct()
    {
        echo"đối tượng student đã bị hủy .<br>";
    }
}
//tạo đối tượng
$student1 = new Student("Nguyen Van A", 20);
$student1->display();



?>