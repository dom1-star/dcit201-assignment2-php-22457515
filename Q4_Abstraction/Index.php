<?php

require_once "ReportExporter.php";
require_once "CsvExporter.php";
require_once "MarkdownExporter.php";


$students = [
    [
        "Student" => "Dominic",
        "Student ID" => "12345678",
        "DCIT 201" => 85,
        "DCIT 202" => 78
    ],

    [
        "Student" => "John",
        "Student ID" => "23456789",
        "DCIT 201" => 72,
        "DCIT 202" => 80
    ],

    [
        "Student" => "Mary",
        "Student ID" => "34567890",
        "DCIT 201" => 90,
        "DCIT 202" => 88
    ]
];


$csvExporter = new CsvExporter(
    "Student Lab Scores",
    date("Y-m-d")
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    date("Y-m-d")
);


$csvReport = $csvExporter->export($students);

$markdownReport = $markdownExporter->export($students);


function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = "output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . "/" . $basename
        . "." . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}


echo "<h2>CSV Report</h2>";

echo "<pre>";
echo htmlspecialchars($csvReport);
echo "</pre>";


echo "<h2>Markdown Report</h2>";

echo "<pre>";
echo htmlspecialchars($markdownReport);
echo "</pre>";


echo "<h2>Saved Files</h2>";

$csvFile = saveReport(
    $csvExporter,
    $students,
    "student_scores"
);

echo "CSV File: " . $csvFile . "<br>";

$markdownFile = saveReport(
    $markdownExporter,
    $students,
    "student_scores"
);

echo "Markdown File: " . $markdownFile . "<br>";


echo "<h2>Testing Abstraction</h2>";

try {

    $test = new ReportExporter(
        "Test Report",
        date("Y-m-d")
    );

} catch (Error $e) {

    echo "Abstract class cannot be instantiated: "
        . $e->getMessage();
}

