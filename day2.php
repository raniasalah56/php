<?php
// 1. الكلاس الأب
class Person {
    public $name;

    // 2. Static Method: دالة تابعة للكلاس مباشرة
    public static function welcome() {
        return "Welcome to ITI Software Fundamentals Track!";
    }
}
class Student extends Person {
    public $track = "Software Fundamentals";
}

class Instructor extends Person {
    public $salary;
}

echo Person::welcome(); // استدعاء الميثود الساكنة
echo "<br>";

$student1 = new Student();
$student1->name = "Alaa Abdelrahman";
echo "Student Name: " . $student1->name . " | Track: " . $student1->track;
?>