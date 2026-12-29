<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 1: Encapsulation Test

require_once 'StudentRecord.php';
$student = new StudentRecord("22438158", " Aurelia Kumadey ");

echo "STUDENT RECORD\n";
echo "Student ID: " . $student->studentId . "\n";
echo "Name: " . $student->getName() . "\n\n";

echo "ADDING SCORES\n";
var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 76));
var_dump($student->addScore("DCIT 207", 68));

echo "\nTESTING INVALID SCORES\n";
var_dump($student->addScore("DCIT 204", 105));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit 211", 70));

echo "\nACADEMIC RESULTS\n";
echo "Average: " . $student->getAverage() . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 207 Grade: " . $student->getGrade("DCIT 207") . "\n";

echo "\nTESTING EMPTY NAME\n";
try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage();
}

echo "\nTESTING PRIVATE SCORES\n";
try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Private scores cannot be accessed.\n";
}

echo "\nTESTING STUDENT ID NONCHANGEABILITY\n";
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Student ID cannot be changed.\n";
}