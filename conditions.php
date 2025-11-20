
<h4>
<?php 

function conditions(){
$counter = 0;
 while($counter <=200){
   
    echo "Count is : ".$counter. "<br/>";
    $counter+=20;
    
 }
}

conditions();

function doWhileLoop() {
    $count = 11;
    do {
        echo "The Count Is $count </br>";
    }
    while ($count <= 10);

}

doWhileLoop();

//ForEach Loop
function forEachLoop(){
    $fruits = array("Apples", "Banana", "Grapes", "Pineapple", "Strawberry");
    foreach($fruits as $fruit){
        echo ("$fruit<br/>");
    }
}
forEachLoop();

//ForEach array with key valur pair 

function arrayForEachLoop(){
    $grades = array("Neha"=>"90", "Rushabh"=> "95", "Ram"=> "90");
    foreach($grades as $name => $grade ){
        echo"$name => $grade</br>";
    }
}
arrayForEachLoop();

//practical example for forEach inside if condition

$products = array ("Shoes"=>"45", "T-shirt"=> "15", "Lappi"=> "80", "Led Light"=> 90);
foreach($products as $product => $price){
if($price >="50"){
    echo "Products that are above $50: ";
    echo "$product has price $price</br>";
}
}
foreach($products as $product => $price){
    if($price <="10"){
        echo "$product has price $price</br>";
    }
}

//SElect option through loop
echo "<select>";
for($year= 1990; $year <=2025; $year++){
 echo "<option value= $year>$year</option>";
}
echo "</select>";
echo "<select>";
for($i=0; $i<=5; $i++){
echo "<option value= $i>$i</option>";
}
echo "</select>";

//password practice

$password = "abc";
$minLength = 8;
$length = strlen($password);
$p = 0;
while ($p < $length){
    $p++;
}
if ($p< $minLength){
    echo "Password is too short !!";
}
else {
    echo "Perfect";
}


?>
</h4>