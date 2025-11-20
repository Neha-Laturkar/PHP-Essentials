<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Welcome to server name : <?php echo $_SERVER["SERVER_NAME"]; ?></h1>
<p >Request scheme:<?php $_SERVER["REQUEST_SCHEME"]; ?></p>


    <?php 
echo "<h1> Cuurent file".$_SERVER["PHP_SELF"]."</h1>";//cuurent filename
echo $_SERVER ["SERVER_NAME"];
echo $_SERVER ["SERVER_ADDR"];
echo "<h2>Server Port :".$_SERVER ["SERVER_PORT"]."</h2>";
echo "<br/>";
echo $_SERVER ["REQUEST_URI"]."<-----------Request URI";
echo "<br/>";
echo $_SERVER ["HTTP_USER_AGENT"];
echo "<br/>";
?>
<form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
<label for="name">Enter Your Name : </label>
<input type="text" name="name" id="name">
<button value="submit">Submit</button>
</form>


<p></p>



</body>
</html>