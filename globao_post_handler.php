<?php 

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $name = $_REQUEST["name"];
    echo "$name SUBMITTED!!";
}





?>