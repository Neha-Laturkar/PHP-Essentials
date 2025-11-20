<?php

// ==============================================
// Activity 10.3: Array Function Exploration
// ==============================================


// -------------------------------------------------------------
// a. findCommonElements()
// Returns elements that exist in BOTH arrays
// Uses: array_intersect()
// -------------------------------------------------------------
function findCommonElements($array1, $array2) {
    return array_intersect($array1, $array2);
}



// -------------------------------------------------------------
// b. removeDuplicates()
// Removes duplicate values and keeps only unique items
// Uses: array_unique()
// -------------------------------------------------------------
function removeDuplicates($array) {
    return array_unique($array);
}



// -------------------------------------------------------------
// c. filterByType()
// Filters array items by a specific type (string, integer, array, etc.)
// Uses: array_filter()
// -------------------------------------------------------------
function filterByType($array, $type) {
    return array_filter($array, function($item) use ($type) {
        return gettype($item) === $type;
    });
}



// -------------------------------------------------------------
// d. customSort()
// Sorts an array in ascending or descending order
// Uses: usort()
// -------------------------------------------------------------
function customSort($array, $order) {

    // Sorting rule (callback function)
    usort($array, function($a, $b) use ($order) {
        if ($order === "asc") {
            return $a <=> $b;   // ascending
        } else {
            return $b <=> $a;   // descending
        }
    });

    return $array;
}



// -------------------------------------------------------------
// e. arrayToString()
// Converts an array into a string separated by a given separator
// Uses: implode()
// -------------------------------------------------------------
function arrayToString($array, $separator) {
    return implode($separator, $array);
}



// =============================================================
// TEST DATA
// =============================================================
$arrayA = array(1, 2, 3, 4, 5, 3, 2);
$arrayB = array(3, 4, 5, 6, 7);
$mixedArray = array(10, "Hello", 3.14, "World", 20, true, array(1,2), "Hello");



// =============================================================
// DISPLAY RESULTS
// =============================================================

echo "<h2>Array Utility Function Results</h2>";

echo "<h3>1. Common Elements</h3>";
print_r(findCommonElements($arrayA, $arrayB));
echo "<br><br>";

echo "<h3>2. Remove Duplicates</h3>";
print_r(removeDuplicates($arrayA));
echo "<br><br>";

echo "<h3>3. Filter by Type (string)</h3>";
print_r(filterByType($mixedArray, "string"));
echo "<br><br>";

echo "<h3>4. Custom Sort (Descending)</h3>";
print_r(customSort($arrayA, "desc"));
echo "<br><br>";

echo "<h3>5. Array to String</h3>";
echo arrayToString(array("Apple", "Banana", "Cherry"), " - ");
echo "<br><br>";

?>
