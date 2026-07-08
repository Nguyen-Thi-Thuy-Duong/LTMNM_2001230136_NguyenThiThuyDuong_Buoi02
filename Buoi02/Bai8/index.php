<?php

require "autoload.php";

use App\Models\Student;

$student = new Student();

$student->name = "Nguyễn Văn A";
$student->age = 20;
$student->studentID = "SV001";

$student->displayStudent();

?>