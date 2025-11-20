<?php
function divideNumbers(float $a, float $b) : float{
    if($a!=0){
        return $a/$b;
    }
    else{
        return 0.0;
    }
}

echo divideNumbers(10.6, 5.1);

?>