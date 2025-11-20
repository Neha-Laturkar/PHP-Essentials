<?php

function validateEmail($email, $strict = false) {
    $email = trim($email);

    // Basic regex — username@domain.tld
    $pattern = '/^[A-Za-z0-9._-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,63}$/';

    // Basic validation with regex
    if (!preg_match($pattern, $email)) {
        return "Invalid format (username, @, domain, or TLD incorrect)";
    }

    // STRICT MODE RULES
    if ($strict) {
        // No consecutive dots in username
        if (preg_match('/\.\./', $email)) {
            return "Invalid in strict mode: consecutive dots are not allowed.";
        }

        // Split into parts
        list($user, $domain) = explode('@', $email);

        // Username cannot start or end with dot/hyphen
        if (preg_match('/^[.-]|[.-]$/', $user)) {
            return "Invalid in strict mode: username cannot start or end with dot or hyphen.";
        }

        // Domain cannot start or end with hyphen
        if (preg_match('/^-|-$/' , $domain)) {
            return "Invalid in strict mode: domain cannot start or end with a hyphen.";
        }
    }

    return true; // Valid
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Email Validator</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        textarea { width: 100%; height: 150px; }
        .valid { color: green; font-weight: bold; }
        .invalid { color: red; font-weight: bold; }
    </style>
</head>
<body>

<h2>Email Validator</h2>

<form method="POST">
    <label><strong>Enter email addresses (one per line):</strong></label><br>
    <textarea name="emails"><?= $_POST['emails'] ?? '' ?></textarea><br><br>

    <label>
        <input type="checkbox" name="strict" <?= isset($_POST['strict']) ? 'checked' : '' ?>>
        Enable Strict Mode
    </label><br><br>

    <button type="submit">Validate</button>
</form>

<hr>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $strict = isset($_POST['strict']);
    $emails = explode("\n", $_POST['emails']);

    echo "<h3>Validation Results:</h3>";

    foreach ($emails as $email) {
        $email = trim($email);
        if ($email === '') continue;

        $result = validateEmail($email, $strict);

        if ($result === true) {
            echo "<p class='valid'>✔ $email — VALID</p>";
        } else {
            echo "<p class='invalid'>✖ $email — $result</p>";
        }
    }
}
?>

</body>
</html>
