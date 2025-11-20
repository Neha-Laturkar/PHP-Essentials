<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo strlen("Neha Sutar") . "<br>";//This function calulates the lenght of the string
    $str = str_word_count("My Name is Neha Sutar And I am A Software Engineer!"); // this counts the words
    echo ($str. " This is string count"). "</br>";
    echo strrev("Sponge Bob"). "  <---This is reversed string </br>";// this reverses the string
    echo strpos("Sponge bob is yellow in color","in")."</br>";
    // Here it calculates the position number of "in" world
    echo str_replace("Dave", "Bob", "SPonge Dave");
    // it replaces searches for dave and replases with bob in subject
    ?>
</body>
</html>