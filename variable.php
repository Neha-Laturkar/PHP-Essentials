<?php
$name = "Neha";
echo "Hello, my name is $name. </br>";
$age = 22;
$isEmployed = true;
echo "\nI am $age years old.</br>";
if ($isEmployed) {
    echo "\nI am employed." ;
} else {
    echo "\nI am not employed.";
}   
$greeting = "Welcome to PHP programming!";

echo "<h1>$greeting</h1>";
$x=30;
$y=20;
echo "$x"+"$y";
$dogs = array("pug", "bulldog", "beagle");
echo "<h2>$dogs[0]</h2>";
echo "<h2>$dogs[1]</h2>";
echo "<h2>$dogs[2]</h2>";

$number = 10;
function displayNumber(){
    $number = 10;
    echo "$number";
}
displayNumber();


?>