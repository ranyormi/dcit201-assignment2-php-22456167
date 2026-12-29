<?php
// Name: Richard Anyormi
// Student ID: 22456167
// Question 1

declare(strict_types=1);

require_once __DIR__ . "/StudentRecord.php";

$student = new StudentRecord("22456167", "  Richard Anyormi  ");
echo "Record for " . $student->getName() . " (" . $student->studentId . ")\n";
echo "Average with no scores: " . $student->getAverage() . "\n";

$tests = [["DCIT 201", 82], ["MATH 223", 74.5], ["MATH 225", 58], ["DCIT 203", 120], ["DCIT 201", 60], ["dcit201", 70]];
foreach ($tests as [$code, $score]) {
    $result = $student->addScore($code, $score) ? "added" : "rejected";
    echo "$code ($score): $result\n";
}

echo "Courses: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
foreach (["DCIT 201", "MATH 223", "MATH 225", "CBAS 210"] as $code) {
    echo "Grade for $code: " . $student->getGrade($code) . "\n";
}

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    new StudentRecord("123", "Ama");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    echo $student->scores["DCIT 201"];
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = "11111111";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
