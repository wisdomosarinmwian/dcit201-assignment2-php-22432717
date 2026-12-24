<?php
// Name: Wisdom Ewean Osarinmwian
// Student ID: 22432717
// Question 1: Encapsulation - Test Program

declare(strict_types=1);

require_once 'StudentRecord.php';

echo "=== STUDENT ACADEMIC RECORD TEST ===\n\n";

// Create a student record
$student = new StudentRecord("22432717", "Wisdom Ewean Osarinmwian");
echo "Created student record for: {$student->getName()}\n";
echo "Student ID: {$student->studentId}\n\n";

// Test 1: Add valid scores
echo "Test 1: Adding valid scores\n";
echo "Adding DCIT 201 with score 85: " . ($student->addScore("DCIT 201", 85.0) ? "SUCCESS" : "FAILED") . "\n";
echo "Adding DCIT 203 with score 78: " . ($student->addScore("DCIT 203", 78.0) ? "SUCCESS" : "FAILED") . "\n";
echo "Adding MATH 223 with score 92: " . ($student->addScore("MATH 223", 92.0) ? "SUCCESS" : "FAILED") . "\n";
echo "Adding STAT 221 with score 67: " . ($student->addScore("STAT 221", 67.0) ? "SUCCESS" : "FAILED") . "\n\n";

// Test 2: Invalid score (above 100)
echo "Test 2: Adding score above 100\n";
echo "Adding DCIT 205 with score 105: " . ($student->addScore("DCIT 205", 105.0) ? "SUCCESS" : "FAILED") . "\n\n";

// Test 3: Duplicate course
echo "Test 3: Adding duplicate course\n";
echo "Adding DCIT 201 again with score 90: " . ($student->addScore("DCIT 201", 90.0) ? "SUCCESS" : "FAILED") . "\n\n";

// Test 4: Badly formatted course code
echo "Test 4: Badly formatted course codes\n";
echo "Adding dcit 207 (lowercase): " . ($student->addScore("dcit 207", 75.0) ? "SUCCESS" : "FAILED") . "\n";
echo "Adding DCIT207 (no space): " . ($student->addScore("DCIT207", 80.0) ? "SUCCESS" : "FAILED") . "\n";
echo "Adding DC 201 (too few letters): " . ($student->addScore("DC 201", 70.0) ? "SUCCESS" : "FAILED") . "\n\n";

// Test 5: Show scores and average
echo "Test 5: Course information\n";
echo "Total courses: {$student->getCourseCount()}\n";
echo "Average score: {$student->getAverage()}\n\n";

// Test 6: Show grades
echo "Test 6: Grade calculation\n";
echo "DCIT 201 (85): Grade {$student->getGrade('DCIT 201')}\n";
echo "DCIT 203 (78): Grade {$student->getGrade('DCIT 203')}\n";
echo "MATH 223 (92): Grade {$student->getGrade('MATH 223')}\n";
echo "STAT 221 (67): Grade {$student->getGrade('STAT 221')}\n";
echo "DCIT 205 (not added): Grade {$student->getGrade('DCIT 205')}\n\n";

// Test 7: Try to set empty name
echo "Test 7: Attempting to set empty name\n";
try {
    $student->setName("   ");
    echo "ERROR: Empty name was accepted!\n";
} catch (InvalidArgumentException $e) {
    echo "Caught exception: {$e->getMessage()}\n";
}
echo "\n";

// Test 8: Try to access private $scores from outside
echo "Test 8: Attempting to access private \$scores property\n";
try {
    $scores = $student->scores;
    echo "ERROR: Private property was accessible!\n";
} catch (Error $e) {
    echo "Caught error: Cannot access private property\n";
}
echo "\n";

// Test 9: Try to change readonly $studentId
echo "Test 9: Attempting to modify readonly \$studentId\n";
try {
    $student->studentId = "11111111";
    echo "ERROR: Readonly property was modified!\n";
} catch (Error $e) {
    echo "Caught error: Cannot modify readonly property\n";
}
echo "\n";

// Test 10: Try to create student with invalid ID
echo "Test 10: Creating student with invalid ID\n";
try {
    $invalidStudent = new StudentRecord("123", "Invalid Student");
    echo "ERROR: Invalid ID was accepted!\n";
} catch (InvalidArgumentException $e) {
    echo "Caught exception: {$e->getMessage()}\n";
}
echo "\n";

echo "=== FINAL SUMMARY ===\n";
echo "Student: {$student->getName()} ({$student->studentId})\n";
echo "Courses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";
