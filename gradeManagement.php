<?php

// -----------------------------------------
// 1. Multidimensional array of students
// -----------------------------------------
$studentGrades = array(
    "Alice" => array("Math" => 85, "English" => 90, "Science" => 80),
    "Bob"   => array("Math" => 78, "English" => 82, "Science" => 88),
    "Carol" => array("Math" => 92, "English" => 87, "Science" => 95),
    "David" => array("Math" => 70, "English" => 75, "Science" => 72),
    "Eve"   => array("Math" => 88, "English" => 91, "Science" => 84)
);


// ---------------------------------------------------------
// a. Calculates the average grade for a specific student
// ---------------------------------------------------------
function calculateAverage($studentGrades, $student) {
    $grades = $studentGrades[$student];
    $total = array_sum($grades);
    $count = count($grades);

    return $total / $count;
}


// ---------------------------------------------------------
// b. Finds the student with the highest grade in a subject
// ---------------------------------------------------------
function findTopStudent($studentGrades, $subject) {
    $topStudent = "";
    $highest = -1;

    foreach ($studentGrades as $student => $grades) {
        if ($grades[$subject] > $highest) {
            $highest = $grades[$subject];
            $topStudent = $student;
        }
    }

    return $topStudent;
}


// ---------------------------------------------------------
// c. Calculates the class average for a specific subject
// ---------------------------------------------------------
function classAverage($studentGrades, $subject) {
    $total = 0;

    foreach ($studentGrades as $grades) {
        $total += $grades[$subject];
    }

    return $total / count($studentGrades);
}


// ---------------------------------------------------------
// d. Sort students by overall average (highest first)
// ---------------------------------------------------------
function sortStudentsByOverallAverage($studentGrades) {
    $averages = array();

    // Calculate each student's average
    foreach ($studentGrades as $student => $grades) {
        $averages[$student] = array_sum($grades) / count($grades);
    }

    // Sort by highest average (descending)
    arsort($averages);

    return $averages;
}



// =========================================================
// Display results
// =========================================================

echo "<h2>Grade Management System Results</h2>";

// Test calculateAverage
echo "Alice's average: " . calculateAverage($studentGrades, "Alice") . "<br><br>";

// Test findTopStudent
echo "Top student in Math: " . findTopStudent($studentGrades, "Math") . "<br>";
echo "Top student in English: " . findTopStudent($studentGrades, "English") . "<br><br>";

// Test classAverage
echo "Class average in Science: " . classAverage($studentGrades, "Science") . "<br><br>";

// Test sortStudentsByOverallAverage
$sorted = sortStudentsByOverallAverage($studentGrades);

echo "Students sorted by overall average:<br>";
foreach ($sorted as $student => $avg) {
    echo $student . ": " . $avg . "<br>";
}

?>
