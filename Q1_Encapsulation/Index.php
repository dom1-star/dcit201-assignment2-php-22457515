
<?php

require_once "StudentRecord.php";

try {

    // Create student record
    $student = new StudentRecord("22457515", "Dominic Afum-Asifu");

    echo "<h2>Student Academic Record</h2>";

    echo "Student ID: " . $student->studentId . "<br>";
    echo "Student Name: " . $student->getName() . "<br><br>";

    // Adding valid scores
    echo "<h3>Adding Scores</h3>";

    var_dump($student->addScore("DCIT 201", 85));
    echo "<br>";

    var_dump($student->addScore("DCIT 202", 78));
    echo "<br>";

    var_dump($student->addScore("DCIT 203", 65));
    echo "<br>";

    var_dump($student->addScore("DCIT 204", 92));
    echo "<br><br>";

    // Testing rejected scores
    echo "<h3>Testing Invalid Scores</h3>";

    echo "Score above 100: ";
    var_dump($student->addScore("DCIT 205", 120));
    echo "<br>";

    echo "Duplicate course: ";
    var_dump($student->addScore("DCIT 201", 90));
    echo "<br>";

    echo "Bad course code: ";
    var_dump($student->addScore("DCIT201", 80));
    echo "<br><br>";

    // Display average
    echo "<h3>Academic Summary</h3>";

    echo "Total Courses: " . $student->getCourseCount() . "<br>";

    echo "Average Score: " . $student->getAverage() . "<br><br>";

    // Display grades
    echo "<h3>Course Grades</h3>";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "<br>";
    echo "DCIT 202: " . $student->getGrade("DCIT 202") . "<br>";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "<br>";
    echo "DCIT 204: " . $student->getGrade("DCIT 204") . "<br>";

    echo "DCIT 205: " . $student->getGrade("DCIT 205") . "<br>";

    // Testing empty name
    echo "<h3>Testing Encapsulation</h3>";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Empty name rejected: " . $e->getMessage() . "<br>";
    }

    // Testing private scores
    try {
        $student->scores = [];
    } catch (Error $e) {
        echo "Private scores protected: " . $e->getMessage() . "<br>";
    }

    // Testing readonly student ID
    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Student ID cannot be changed: " . $e->getMessage() . "<br>";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}