<?php 
$file = fopen("testFile.txt", "r");
while(!feof($file)){
    $line = fgets($file);
    echo $line;
}
fclose($file);

?>