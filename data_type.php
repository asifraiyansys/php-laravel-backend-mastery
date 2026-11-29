<?php

// Data Types in PHP

echo "Data Types in PHP\n===================";
echo "\n\n";

// 1. Integer
$age = 10;
echo "Age = " . $age . "\n";

// 2. Float
$height = 6.3;
echo "Height = " . $height . "\n";

// 3. String
$user_name = "Md Tamim";
echo "Username = " . $user_name . "\n";

// 4. Boolean
$is_admin = true;
echo "Is Admin = " . $is_admin . "\n";

// 5. Null
$id = null;
echo "ID = " . $id . "\n";

// 6. Array
$numbers = [1,2,3,4,5];
print_r($numbers);

// 7. Object
class Student {
    public $student_name = "Asif Raiyan";

    public function showName() {
        echo $this->student_name;
    }
}

$student = new Student();

$student->showName();

echo "\n\n\n\n";

echo "Type check in PHP\n===================\n";
echo "\n";
var_dump(213);
echo "\n";
gettype(213);
echo "\n";
is_int(213);