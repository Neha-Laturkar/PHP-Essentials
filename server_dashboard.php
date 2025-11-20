<?php
// -------------------------
// Server Information Dashboard
// -------------------------

// SECURITY WARNING:
// Do NOT enable phpinfo() in production environments unless protected.
$allowPhpInfo = false; // Change to true ONLY for safe testing.

// ------------------------------------------
// Function: Parse user agent into readable text
// ------------------------------------------
function parseUserAgent($ua)
{
    $ua = strtolower($ua);

    $browser = "Unknown Browser";
    $os = "Unknown OS";

    // Detect OS
    if (strpos($ua, 'windows') !== false) $os = "Windows";
    elseif (strpos($ua, 'mac') !== false) $os = "macOS";
    elseif (strpos($ua, 'linux') !== false) $os = "Linux";
    elseif (strpos($ua, 'android') !== false) $os = "Android";
    elseif (strpos($ua, 'iphone') !== false) $os = "iOS";

    // Detect Browser
    if (strpos($ua, 'chrome') !== false) $browser = "Google Chrome";
    elseif (strpos($ua, 'firefox') !== false) $browser = "Mozilla Firefox";
    elseif (strpos($ua, 'safari') !== false && strpos($ua, 'chrome') === false) $browser = "Safari";
    elseif (strpos($ua, 'edge') !== false) $browser = "Microsoft Edge";
    elseif (strpos($ua, 'msie') !== false || strpos($ua, 'trident') !== false) $browser = "Internet Explorer";

    return [
        "browser" => $browser,
        "os" => $os
    ];
}

$userAgentRaw = $_SERVER['HTTP_USER_AGENT'] ?? "Unknown";
$parsedUA     = parseUserAgent($userAgentRaw);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Server Information Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f9;
            padding: 20px;
        }
        .dashboard {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .section {
            padding: 15px;
            background: #fafafa;
            border-left: 4px solid #4a90e2;
            margin-bottom: 20px;
        }
        pre {
            background: #eee;
            padding: 10px;
            border-radius: 5px;
            overflow-x: auto;
        }
        button {
            padding: 10px 15px;
            background: #4a90e2;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            margin-top: 10px;
        }
        button:hover {
            background: #407ac9;
        }
    </style>
</head>

<body>

<div class="dashboard">
    <h1>Server Information Dashboard</h1>

    <!-- SERVER INFORMATION -->
    <div class="section">
        <h2>Server Information</h2>
        <p><strong>Server Software:</strong> <?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'); ?></p>
        <p><strong>Server IP:</strong> <?= htmlspecialchars($_SERVER['SERVER_ADDR'] ?? 'Unknown'); ?></p>
        <p><strong>Server Port:</strong> <?= htmlspecialchars($_SERVER['SERVER_PORT'] ?? 'Unknown'); ?></p>
        <p><strong>Script Name:</strong> <?= htmlspecialchars($_SERVER['SCRIPT_NAME'] ?? 'Unknown'); ?></p>
        <p><strong>Script Path:</strong> <?= htmlspecialchars($_SERVER['SCRIPT_FILENAME'] ?? 'Unknown'); ?></p>
    </div>

    <!-- CLIENT INFORMATION -->
    <div class="section">
        <h2>Client Information</h2>
        <p><strong>Client IP Address:</strong> <?= htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'Unknown'); ?></p>
        <p><strong>User Agent (Raw):</strong> <?= htmlspecialchars($userAgentRaw); ?></p>

        <h3>Parsed User Agent</h3>
        <p><strong>Browser:</strong> <?= $parsedUA["browser"]; ?></p>
        <p><strong>Operating System:</strong> <?= $parsedUA["os"]; ?></p>
    </div>

    <!-- ENVIRONMENT VARIABLES -->
    <div class="section">
        <h2>Environment Variables ($_ENV)</h2>
        <?php if (!empty($_ENV)): ?>
            <pre><?php print_r($_ENV); ?></pre>
        <?php else: ?>
            <p>No environment variables found or they are disabled.</p>
        <?php endif; ?>
    </div>

    <!-- PHP INFO (OPTIONAL) -->
    <div class="section">
        <h2>PHP Configuration Information</h2>
        
        <p>phpinfo() contains sensitive details.  
        It is disabled by default for safety.</p>

        <?php if ($allowPhpInfo): ?>
            <div style="background:white; padding:10px;">
                <?php phpinfo(); ?>
            </div>
        <?php else: ?>
            <p><strong>phpinfo() is disabled.</strong></p>
            <p>To enable, edit the PHP file and set <code>$allowPhpInfo = true;</code></p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
