# dcit201-assignment2-php-22457515

Dominic Kwabena Afum-Asifu

22457515

https://github.com/dom1-star/dcit201-assignment2-php-22457515

# How to Run Q1

 Save StudentRecord.php and index.php in the same folder.
 Open the folder in your PHP environment.
 Run index.php using a local server such as XAMPP.

 
# Student Academic Record

## Description
This PHP program demonstrates encapsulation using a StudentRecord class.
It protects student information and course scores using private and readonly properties.

## Difference Between Private and Readonly

### Private
Private means a property can only be accessed directly inside the class where it is declared.

For example, $scores is private, so it cannot be accessed or modified directly outside the class.

### Readonly
Readonly means a property can only be assigned once. After it has been initialized, its value cannot be changed.

For example, studentId is readonly because a student's ID should remain the same after creating the record.

## Why studentId is Public and Readonly

The studentId is public so that it can be accessed directly outside the class.

It is readonly to prevent anyone from changing the student's ID after the object has been created.

## Why scores is Private

The scores property is private to protect students' academic results.

Scores can only be added through the addScore() method, which checks that the course code and score are valid and prevents duplicate courses.

## Methods Used

- setName(): Sets and validates the student's name.
- getName(): Returns the student's name.
- addScore(): Adds a valid course score.
- getScore(): Returns a course score.
- getCourseCount(): Returns the number of registered courses.
- getAverage(): Calculates the average score.
- getGrade(): Returns the grade for a course.

# Expected Output for Q1

Student Academic Record (Successful test)

Student ID: 22457515

Student Name: Dominic Afum-Asifu

Adding Scores

true

true

true

true

Testing Invalid Scores

Score above 100: false

Duplicate course: false

Bad course code: false

Academic Summary

Total Courses: 4

Average Score: 67.5

Course Grades

DCIT 201: A

DCIT 202: B+

DCIT 203: C+

DCIT 204: A

DCIT 205: N/A

Testing Encapsulation

Empty name rejected

Private scores protected

Student ID cannot be changed
