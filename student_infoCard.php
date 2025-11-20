<?php
// --------------------------------------------------------
// Full Upgraded Student Management App
// OOP + Form Input + Styling + Functions + Scope + Static
// --------------------------------------------------------

// ----------------------
// Student Class
// ----------------------
class Student {
    public $name;
    public $age;
    public $grade;

    public function __construct($name, $age, $grade) {
        $this->name  = $name;
        $this->age   = $age;
        $this->grade = $grade;
    }
}

// ---------------------------
// Student Manager Class
// ---------------------------
class StudentManager {
    private $students = [];

    public function __construct($initialStudents = []) {
        $this->students = $initialStudents;
    }

    // Add a new student
    public function addStudent($student) {
        $this->students[] = $student;
    }

    // Return all students
    public function getStudents() {
        return $this->students;
    }

    // Calculate average age
    public function getAverageAge() {
        if (count($this->students) === 0) return 0;

        $total = 0;
        foreach ($this->students as $student) {
            $total += $student->age;
        }

        return $total / count($this->students);
    }
}

// --------------------------------------------------------
// Static counter demonstration
// --------------------------------------------------------
function incrementCounter() {
    static $counter = 0;
    $counter++;
    return $counter;
}

// --------------------------------------------------------
// Create default students
// --------------------------------------------------------
$defaultStudents = [
    new Student("Alice", 20, "A"),
    new Student("Bob", 22, "B+"),
    new Student("Charlie", 19, "A-"),
    new Student("Diana", 21, "B")
];

// Initialize manager
$manager = new StudentManager($defaultStudents);

// --------------------------------------------------------
// Handle Form Submission (POST)
// --------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $age = intval($_POST["age"]);
    $grade = trim($_POST["grade"]);

    if ($name !== "" && $age > 0 && $grade !== "") {
        $newStudent = new Student($name, $age, $grade);
        $manager->addStudent($newStudent);
    }
}

// --------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Information System</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f7f7f7;
        padding: 20px;
    }
    h1, h2 {
        color: #333;
    }
    .container {
        max-width: 800px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }
    th, td {
        padding: 10px;
        border-bottom: 1px solid #ccc;
        text-align: left;
    }
    th {
        background: #eee;
    }
    .form-section {
        margin-top: 20px;
    }
    input[type="text"], input[type="number"] {
        padding: 8px;
        width: 95%;
        margin-bottom: 10px;
        border: 1px solid #aaa;
        border-radius: 5px;
    }
    button {
        background: #4CAF50;
        border: none;
        padding: 10px 18px;
        color: white;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background: #45a049;
    }
    .counter-box {
        background: #f1f8ff;
        padding: 10px;
        border-left: 4px solid #3a8ee6;
        margin-top: 20px;
    }
</style>
</head>
<body>

<div class="container">

<h1>Student Information System</h1>

<!-- -------------------------------
     Display Student Table
-------------------------------- -->
<h2>Student List</h2>

<table>
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Grade</th>
    </tr>

    <?php foreach ($manager->getStudents() as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s->name) ?></td>
            <td><?= $s->age ?></td>
            <td><?= htmlspecialchars($s->grade) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- --------------------------------
     Display Average Age
-------------------------------- -->
<h2>Average Age: <?= number_format($manager->getAverageAge(), 2) ?></h2>

<!-- ------------------------------
     Add New Student (Form)
------------------------------- -->
<div class="form-section">
    <h2>Add New Student</h2>

    <form method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" required>

        <label>Age:</label><br>
        <input type="number" name="age" required min="1">

        <label>Grade:</label><br>
        <input type="text" name="grade" required>

        <button type="submit">Add Student</button>
    </form>
</div>

<!-- --------------------------------
     Static Counter Demonstration
-------------------------------- -->
<div class="counter-box">
    <h3>Static Counter Demonstration</h3>
    Counter: <?= incrementCounter() ?><br>
    Counter: <?= incrementCounter() ?><br>
    Counter: <?= incrementCounter() ?><br>
</div>

</div>

</body>
</html>
