<?php
$text = "Honesty is the best policy, happy birthday!!";

$searchWord = "/\bbest\b/";

if(preg_match($searchWord, $text)){
    echo "<h1>Best</h1> word found";
}else {
    echo "$searchWord not found";
}

$text2 = "Happy Birthday. Happy new year. Be happy";

$pattern = "/\bHappy\b/";

if(preg_match_all($pattern, $text2, $matches)){
    echo "\n </br>The Word Happy found ".count($matches[0])." times in the text";
    echo " </br> Occurances ".implode(" ", $matches[0])."";
}else{
    echo "Not in the text";
}

$text3 = "My lovely fox is a cute baby. My fox is getting bigger and cute";

$findWord = "/\bfox\b/";

$replaceWord = "cat";

$result = preg_replace($findWord, $replaceWord, $text3);



echo"</br></br>";
echo "The original text is : $text3";
echo"</br></br>";
echo "The replaced word text is : $result";

$text4 = "Hello world !!!🌍. You have the potential to make a difference 🌍.";

$findEmoji = "/🌍/u";

echo"</br></br>";

if(preg_match_all($findEmoji, $text4, $matchCount)){
    echo "This emoji 🌍 found in this senetece : " .count($matchCount[0])." times";
}else{
    echo "Not found";
}

$str = "Apples And Bananas";

$findStr = "/ba(na){2}/i";
echo"</br></br>";
echo preg_match($findStr, $str);

?>