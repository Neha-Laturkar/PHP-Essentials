<?php
// Handle form submission
$sampleText = $_POST['sample_text'] ?? '';
$regexInput = $_POST['regex'] ?? '';
$modifier = $_POST['modifier'] ?? '';
$matches = [];
$error = '';
$resultOutput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Build the final regex: /pattern/modifiers
    $finalRegex = '/' . $regexInput . '/' . $modifier;

    try {
        // Validate regex by attempting matching
        if (@preg_match_all($finalRegex, $sampleText, $matches, PREG_OFFSET_CAPTURE) === false) {
            throw new Exception("Invalid regular expression.");
        }

        // Build output
        $resultOutput .= "<h3>Results</h3>";

        $matchCount = count($matches[0]);
        $resultOutput .= "<p><strong>Number of matches:</strong> $matchCount</p>";

        if ($matchCount > 0) {
            $resultOutput .= "<ul>";
            foreach ($matches[0] as $m) {
                $value = htmlspecialchars($m[0]);
                $position = $m[1];
                $resultOutput .= "<li><strong>Match:</strong> '$value' at position $position</li>";
            }
            $resultOutput .= "</ul>";
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Regex Matcher</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        textarea { width: 100%; height: 120px; }
        input[type="text"] { width: 100%; }
        .error { color: red; font-weight: bold; }
        .info-box {
            background: #eef;
            padding: 10px;
            margin-top: 20px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<h2>Regular Expression Tester</h2>

<form method="POST">
    <label><strong>Sample Text:</strong></label><br>
    <textarea name="sample_text"><?= htmlspecialchars($sampleText) ?></textarea><br><br>

    <label><strong>Regular Expression (without slashes):</strong></label><br>
    <input type="text" name="regex" value="<?= htmlspecialchars($regexInput) ?>"><br><br>

    <label><strong>Modifier:</strong></label><br>
    <select name="modifier">
        <option value="">None</option>
        <option value="i" <?= $modifier === 'i' ? 'selected' : '' ?>>i (case-insensitive)</option>
        <option value="m" <?= $modifier === 'm' ? 'selected' : '' ?>>m (multi-line)</option>
        <option value="s" <?= $modifier === 's' ? 'selected' : '' ?>>s (dot matches newlines)</option>
        <option value="u" <?= $modifier === 'u' ? 'selected' : '' ?>>u (UTF-8 mode)</option>
    </select><br><br>

    <button type="submit">Test Regex</button>
</form>

<?php if ($error): ?>
    <p class="error"><?= $error ?></p>
<?php endif; ?>

<?= $resultOutput ?>

<div class="info-box">
    <h3>Common Regex Patterns & Modifiers</h3>

    <strong>Patterns:</strong>
    <ul>
        <li><code>.</code> → any character</li>
        <li><code>\d</code> → digits (0-9)</li>
        <li><code>\w</code> → word characters (letters, digits, _)</li>
        <li><code>\s</code> → whitespace</li>
        <li><code>+</code> → one or more</li>
        <li><code>*</code> → zero or more</li>
        <li><code>?</code> → zero or one</li>
        <li><code>^</code> → start of string</li>
        <li><code>$</code> → end of string</li>
        <li><code>[abc]</code> → any of a, b, or c</li>
        <li><code>(...)</code> → capture group</li>
    </ul>

    <strong>Modifiers:</strong>
    <ul>
        <li><code>i</code> → case-insensitive matching</li>
        <li><code>m</code> → ^ and $ match line starts/ends (multi-line)</li>
        <li><code>s</code> → dot <code>.</code> matches newlines</li>
        <li><code>u</code> → treat pattern as UTF-8</li>
    </ul>
</div>

</body>
</html>
