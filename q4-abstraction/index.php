<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 4: Abstraction

require_once 'ReportExporter.php';

$rows = [
    [ "Student" => "Aurelia","DCIT201" => 85,"DCIT203" => 78],
    [ "Student" => "Kelsie","DCIT201" => 72, "DCIT203" => 80],
    [ "Student" => "Ayanaa","DCIT201" => 90, "DCIT203" => 88]
];

$csv = new CsvExporter("Student Scores Report", date("Y-m-d"));

$markdown = new MarkdownExporter( "Student Scores Report",date("Y-m-d"));

echo "CSV REPORT\n\n";
echo $csv->export($rows);

echo "\nMARKDOWN REPORT\n\n";
echo $markdown->export($rows);

echo "\nSAVING REPORTS\n";
echo saveReport($csv, $rows, "student-scores") . "\n";

echo saveReport($markdown, $rows, "student-scores") . "\n";

echo "TESTING ABSTRACT CLASS\n";
try {
    new ReportExporter("Test Report", date("Y-m-d"));
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter because it is abstract.\n";
}