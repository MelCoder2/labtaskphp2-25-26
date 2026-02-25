<?php

$fruits = array("Apple", "Banana", "Mango");

echo $fruits[0];
echo $fruits[1];

$student = array (
    "name" => "prince",
    "age" => 21,
    "course" => "IT"

);

echo $student[0]["name"]. "<br>";
echo $student[1]["course"]. "<br>";
echo $student[2]["age"]. "<br>";

$text = "apple,banana,orange";

$fruits1 = explode(separator: ",", string: $text);

print_r($fruits1);

