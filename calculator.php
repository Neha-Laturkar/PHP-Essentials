<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator PHP</title>
</head>
<body>
    <?php
    echo "<h1>Welcome to the Calculator Page!</h1>";
    
    function add( $a, $b ) {
        echo "This is addition function</br>";
        echo $a + $b;
   }

   function sunstract ($a, $b) {
        echo "</br>This is subtraction function</br>";
        echo $a - $b;

   }
    add(5, 10);
    sunstract(10, 5);


    ?>
    
</body>
</html>