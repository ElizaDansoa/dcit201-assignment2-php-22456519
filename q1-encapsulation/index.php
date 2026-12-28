<?php
declare(strict_types=1);

// Name: Eliza Maame Yaa Dansoa Appiah
// Student ID: 22456519
// Question 1: Encapsulation

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create a student record
$student = new StudentRecord("22456519", "Eliza Maame Yaa Dansoa Appiah");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid scores
echo "Adding valid scores:\n";
var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("DCIT 203", 76.0));
var_dump($student->addScore("DCIT 205", 68.0));

// Test invalid score
echo "\nTesting score above 100:\n";
var_dump($student->addScore("DCIT 207", 110.0));

// Test duplicate course
echo "\nTesting duplicate course:\n";
var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "\nTesting badly formatted course code:\n";
var_dump($student->addScore("dcit201", 80.0));

// Display average and course count
echo "\nCourse Count: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Display grades
echo "\nGrades:\n";
echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";
echo "DCIT 207: " . $student->getGrade("DCIT 207") . "\n";

// Test empty name
echo "\nTesting empty name:\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test private scores
echo "\nTesting private scores:\n";
try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Scores cannot be accessed outside the class.\n";
}

// Test readonly student ID
echo "\nTesting readonly student ID:\n";
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Student ID cannot be changed.\n";
}
