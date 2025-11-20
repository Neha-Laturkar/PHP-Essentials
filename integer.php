<?php
 $num = 12;

 if (is_int($num)){
    echo"Its An Integer";
 } else{
    echo "Its not an integer";
 }

 $num2 = abs(-12.8);
 echo"</br> Absolute number is $num2";


 $num3 = "23.44";
 $floatNum = floatval($num3);
 echo "</br> $floatNum";

 $floatRound = round($num3);
 echo "</br> $floatRound </br>";

 $x = 12.45;
 if (is_finite($x)){
    echo "x is finite";
 }
 else{
    echo "x is not infinite";
 }
 echo"</br>";
 $y = 3.3e4567;
 if (is_infinite($y)){
    echo "Y is infinite";
 }
 else{
    echo " Y is finite";
 }

 $strNum = "123";
 echo "</br>The Numver is $strNum";
 echo "</br>";
 echo $strNum + 1, "Added one num in it";
  
 $a =1.9e444;
  var_dump($a);
  
  //casting
  $b= 23456.789;
  $int_cast = (int)$b;
  echo "</br> Casted number is $int_cast";


?>