<?php
// Start the session (needed for $_SESSION)
session_start();

// -------------------------------
// 1. Handle GET and POST safely
// -------------------------------

$name_post = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
$name_get  = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : '';
$name_request = isset($_REQUEST['name']) ? htmlspecialchars($_REQUEST['name']) : '';

// ------------------------------------------
// 2. Handle Session (Store name in session)
// ------------------------------------------

if (!empty($_POST['session_name'])) {
    $_SESSION['username'] = htmlspecialchars($_POST['session_name']);
}

// ------------------------------------------
// 3. Handle Cookie (create cookie if posted)
// ------------------------------------------

if (!empty($_POST['cookie_value'])) {
    // Cookie lasts for 1 hour
    setcookie("myCookie", htmlspecialchars($_POST['cookie_value']), time() + 3600);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Super Globals Explorer</title>
    <style>
        body { font-family: Arial; background: #f7f7f7; padding: 20px; }
        h2 { margin-top: 40px; }
        .box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
        }
        input[type="text"] { padding: 8px; width: 300px; }
        button { padding: 8px 12px; margin-top: 10px; }
        pre { background: #eee; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>

<h1>Super Global Variables Explorer</h1>

<!-- =======================================
     $_SERVER Demonstration
======================================= -->
<div class="box">
    <h2>$_SERVER</h2>
    <p><strong>Server IP:</strong> <?= $_SERVER['SERVER_ADDR']; ?></p>
    <p><strong>Your Browser (User Agent):</strong> <?= $_SERVER['HTTP_USER_AGENT']; ?></p>
    <p><strong>Request Method:</strong> <?= $_SERVER['REQUEST_METHOD']; ?></p>
</div>

<!-- =======================================
     HTML Form for GET and POST
======================================= -->
<div class="box">
    <h2>Form Demonstration (GET and POST)</h2>

    <form method="POST">
        <label>Enter Name (POST):</label><br>
        <input type="text" name="name">
        <button type="submit">Submit via POST</button>
    </form>

    <br>

    <form method="GET">
        <label>Enter Name (GET):</label><br>
        <input type="text" name="name">
        <button type="submit">Submit via GET</button>
    </form>
</div>

<!-- =======================================
     $_POST
======================================= -->
<div class="box">
    <h2>$_POST</h2>
    <p><strong>POST Name:</strong> <?= $name_post ?: "No POST data submitted."; ?></p>
</div>

<!-- =======================================
     $_GET
======================================= -->
<div class="box">
    <h2>$_GET</h2>
    <p><strong>GET Name:</strong> <?= $name_get ?: "No GET data submitted."; ?></p>
</div>

<!-- =======================================
     $_REQUEST  (works for GET + POST)
======================================= -->
<div class="box">
    <h2>$_REQUEST</h2>
    <p><strong>REQUEST Name:</strong> <?= $name_request ?: "No GET/POST data submitted."; ?></p>
</div>

<!-- =======================================
     $_SESSION
======================================= -->
<div class="box">
    <h2>$_SESSION</h2>

    <form method="POST">
        <label>Store Name in Session:</label><br>
        <input type="text" name="session_name">
        <button type="submit">Save to Session</button>
    </form>

    <p><strong>Session Username:</strong> 
        <?= isset($_SESSION['username']) ? $_SESSION['username'] : "No session value stored."; ?>
    </p>
</div>

<!-- =======================================
     $_COOKIE
======================================= -->
<div class="box">
    <h2>$_COOKIE</h2>

    <form method="POST">
        <label>Enter Cookie Value:</label><br>
        <input type="text" name="cookie_value">
        <button type="submit">Set Cookie</button>
    </form>

    <p><strong>Stored Cookie:</strong> 
        <?= isset($_COOKIE['myCookie']) ? $_COOKIE['myCookie'] : "No cookie set."; ?>
    </p>
</div>

</body>
</html>
