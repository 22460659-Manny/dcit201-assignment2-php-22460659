declare(strict_types=1);

<?php


// Name: Emmanuel Kantanko | Student ID: 22460659 | Question 1: Encapsulation

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create student record
$student = new StudentRecord("22460659", "Emmanuel Kantanko");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "===== ADDING VALID SCORES =====\n";

echo "DCIT 201: ";
var_export($student->addScore("DCIT 201", 85.0));
echo "\n";

echo "DCIT 203: ";
var_export($student->addScore("DCIT 203", 78.0));
echo "\n";

echo "DCIT 205: ";
var_export($student->addScore("DCIT 205", 65.0));
echo "\n\n";

// Test invalid scores
echo "===== TESTING INVALID SCORES =====\n";

echo "Score above 100: ";
var_export($student->addScore("DCIT 207", 105.0));
echo "\n";

echo "Duplicate course: ";
var_export($student->addScore("DCIT 201", 90.0));
echo "\n";

echo "Badly formatted course code: ";
var_export($student->addScore("dcit 209", 70.0));
echo "\n\n";

// Display academic summary
echo "===== ACADEMIC SUMMARY =====\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";
echo "DCIT 201 score: " . $student->getScore("DCIT 201") . "\n\n";

// Display grades
echo "===== COURSE GRADES =====\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . "\n";
echo "DCIT 209 Grade: " . $student->getGrade("DCIT 209") . "\n\n";

// Test empty name rejection
echo "===== TESTING ENCAPSULATION =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Test private scores property
try {
    $student->scores;
} catch (Error $e) {
    echo "Private scores access rejected.\n";
}

// Test readonly student ID
try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo "Student ID modification rejected.\n";
}

echo "\n===== END OF TESTING =====\n";
