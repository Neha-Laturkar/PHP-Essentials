<?php

// ========================================================
// 1. REGEX FOR PARSING THE LOG FILE
// ========================================================
// Format: [YYYY-MM-DD HH:MM:SS] [LOG_LEVEL] [SOURCE] Message
$logPattern = '/^\[(.*?) (.*?)\]\s+\[(.*?)\]\s+\[(.*?)\]\s+(.*)$/';


// ========================================================
// 2. FUNCTION: Parse the log file
// ========================================================
function parseLogFile($filePath, $pattern) {
    $logEntries = [];

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (preg_match($pattern, $line, $matches)) {
            $logEntries[] = [
                'date'      => $matches[1],
                'time'      => $matches[2],
                'level'     => $matches[3],
                'source'    => $matches[4],
                'message'   => $matches[5]
            ];
        }
    }

    return $logEntries;
}


// ========================================================
// 3. FUNCTION: Count log levels
// ========================================================
function countLogLevels($entries) {
    $levels = [];

    foreach ($entries as $entry) {
        $level = $entry['level'];
        if (!isset($levels[$level])) {
            $levels[$level] = 0;
        }
        $levels[$level]++;
    }

    return $levels;
}


// ========================================================
// 4. FUNCTION: Filter entries
// ========================================================
function filterEntries($entries, $level, $source, $startDate, $endDate) {
    return array_filter($entries, function($entry) 
            use ($level, $source, $startDate, $endDate) {

        // Filter by log level
        if ($level !== "" && $entry['level'] !== $level) return false;

        // Filter by source
        if ($source !== "" && $entry['source'] !== $source) return false;

        // Filter by date range
        $entryDate = $entry['date'];
        if ($startDate !== "" && $entryDate < $startDate) return false;
        if ($endDate !== "" && $entryDate > $endDate) return false;

        return true;
    });
}


// ========================================================
// 5. FUNCTION: Search keyword inside message
// ========================================================
function searchByKeyword($entries, $keyword) {
    if ($keyword === "") return $entries;

    return array_filter($entries, function($entry) use ($keyword) {
        return stripos($entry['message'], $keyword) !== false;
    });
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Log File Analyzer</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        .summary-table { width: 300px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>

<body>

<h2>Log File Analyzer</h2>

<!-- FILE UPLOAD FORM -->
<form method="POST" enctype="multipart/form-data">
    <label><strong>Upload Log File:</strong></label><br>
    <input type="file" name="logfile" accept=".txt,.log"><br><br>

    <button type="submit">Analyze</button>
</form>

<hr>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['logfile'])) {
    if ($_FILES['logfile']['error'] === UPLOAD_ERR_OK) {

        $tmpPath = $_FILES['logfile']['tmp_name'];
        $fileName = basename($_FILES['logfile']['name']);
        $uploadPath = "uploads/" . $fileName;

        // Create upload dir if needed
        if (!is_dir("uploads")) mkdir("uploads");

        move_uploaded_file($tmpPath, $uploadPath);

        echo "<p class='success'>File uploaded successfully: $fileName</p>";

        // Parse log file
        $entries = parseLogFile($uploadPath, $logPattern);

        if (empty($entries)) {
            echo "<p class='error'>No valid log entries found.</p>";
            return;
        }

        // Summary of log levels
        $levelSummary = countLogLevels($entries);

        echo "<h3>Log Level Summary</h3>";
        echo "<table class='summary-table'>";
        echo "<tr><th>Log Level</th><th>Count</th></tr>";
        foreach ($levelSummary as $lvl => $cnt) {
            echo "<tr><td>$lvl</td><td>$cnt</td></tr>";
        }
        echo "</table>";

        // FORM: Filter + search
        ?>
        <h3>Filter & Search</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="logfile" value="<?= $uploadPath ?>">

            <label>Log Level:</label>
            <input type="text" name="level" placeholder="INFO, ERROR, DEBUG"><br><br>

            <label>Source:</label>
            <input type="text" name="source" placeholder="SYSTEM, AUTH, APP"><br><br>

            <label>Date range:</label>
            <input type="date" name="start_date"> to 
            <input type="date" name="end_date"><br><br>

            <label>Keyword:</label>
            <input type="text" name="keyword" placeholder="Search text"><br><br>

            <button type="submit" name="filter">Apply Filter</button>
        </form>
        <?php

        // APPLY FILTERS
        if (isset($_POST['filter'])) {
            $level     = $_POST['level'] ?? "";
            $source    = $_POST['source'] ?? "";
            $startDate = $_POST['start_date'] ?? "";
            $endDate   = $_POST['end_date'] ?? "";
            $keyword   = $_POST['keyword'] ?? "";

            $filtered = filterEntries($entries, $level, $source, $startDate, $endDate);
            $filtered = searchByKeyword($filtered, $keyword);

            echo "<h3>Filtered Results</h3>";
            if (empty($filtered)) {
                echo "<p class='error'>No matching log entries.</p>";
            } else {
                echo "<table>";
                echo "<tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Level</th>
                        <th>Source</th>
                        <th>Message</th>
                      </tr>";

                foreach ($filtered as $entry) {
                    echo "<tr>
                            <td>{$entry['date']}</td>
                            <td>{$entry['time']}</td>
                            <td>{$entry['level']}</td>
                            <td>{$entry['source']}</td>
                            <td>{$entry['message']}</td>
                          </tr>";
                }

                echo "</table>";
            }
        }
    } else {
        echo "<p class='error'>Error uploading file.</p>";
    }
}
?>

</body>
</html>
