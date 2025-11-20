<?php
// query_handler.php
// Purpose: Handle and display query parameters safely.

// If there are no query parameters in $_GET:
if (empty($_GET)) {
    echo "No query parameters were provided in the URL.";
    exit;
}

// Process each query parameter
echo "Received Query Parameters:<br><br>";

foreach ($_GET as $key => $value) {

    // Basic sanitization
    $cleanKey = htmlspecialchars($key);
    $cleanValue = htmlspecialchars($value);

    // Error handling: check for unexpected empty names
    if ($cleanKey === "") {
        echo "Error: A parameter with an empty name was detected.<br>";
        continue;
    }

    echo "Parameter Name: $cleanKey <br>";
    echo "Parameter Value: $cleanValue <br><br>";
}
?>
