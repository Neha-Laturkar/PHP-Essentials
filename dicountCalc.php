<?php 
$apple_price = 3;
$banana_price = 2;

$apple_quantity = 10;
$banana_quantity = 5;

$apple_totalprice = $apple_price * $apple_quantity;
$banana_totalprice = $banana_price * $banana_quantity;

$grand_total = $apple_totalprice + $banana_totalprice;

echo "Your Bill is :" . $grand_total;

echo "<br/>";

if ($grand_total > 20){
    $discount = 0.1;
    $grand_total = $grand_total - ($grand_total * $discount);
    echo "After Diccount your bill is :" . $grand_total;
}
else{
    $discount = 0;
    echo "No discount and your bill is :" . $grand_total;
}





?>