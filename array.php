<?php

$arrayList = array("Blue", "White", "Red", "Yellow", "Black", "Green");

foreach($arrayList as $value){
    echo $value."<br>";
}echo count($arrayList)."<--Count of this array";


$mltiArray = array("Name", 11, 11.22, true);
foreach($mltiArray as $arr){
    echo $arr."<br>";
}

$arrayInArray = array(array(1,2.3), array(1.1, 2.2, 3.3), array(true, false, true), array("ABC", "DEF", "GHI"));

$flattened = array_merge(...$arrayInArray);
print_r($flattened);

foreach ($arrayInArray as $subArray) {
    echo "<br>".json_encode($subArray) . "\n";
}

foreach ($arrayInArray as $subArray) {
    foreach ($subArray as $value) {
        echo "<br>".$value . " ";
    }
    echo PHP_EOL;
}

$matrix = array(
    array(1,2,3),
    array(3,4,5),
    array(6,7,8),
);
foreach($matrix as $subNumArr) {
    foreach($subNumArr as $nums){
        echo "<br>".$nums;
    }
}

$trees = array("Oak", "Baniyan", "Rose", "Palm", "Coconut");
sort($trees);
echo "</br>".print_r($trees);

$numbersArray = array(5, 8, 3, 55, 89, 11, 0, 33, 56);
echo sort($numbersArray);
echo "</br>".print_r($numbersArray);

$studentNames = array("Neha", "Russhabh", "ram", "Chanda");
if ( in_array("ramm", $studentNames)){
    echo "<br> Ram is here";
} else {
    echo "Ram is not here";
}
?>