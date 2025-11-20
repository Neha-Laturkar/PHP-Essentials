<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<h1>Server PHP_SELF : <?php echo $_SERVER["PHP_SELF"]; ?></h1>
<h1>Server PORT : <?php echo $_SERVER["SERVER_PORT"]; ?></h1>
<h1>Server Name : <?php echo $_SERVER["SERVER_NAME"]; ?></h1>
<h1>Request URI : <?php echo $_SERVER["HTTP_USER_AGENT"]; ?></h1>

    <form action = "./globao_post_handler.php" method="post">

    <label for="name" >Enter Your Name</label>
    <input type="text" name="name" id="name">
    <button type="submit">Submit</button>
    </form>



</body>
</html>