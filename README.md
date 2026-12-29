# DCIT 201 – Assignment 2
## Question 1: Encapsulation (Student Academic Record)

**Name:** Emmanuel Kantanko

**Student ID:** 22460659

### Files
- `q1-encapsulation/StudentRecord.php` – Contains the StudentRecord class and its methods.
- `q1-encapsulation/index.php` – Contains the test cases.

### How to Run

Open the terminal in the main project folder and run:

```bash
php q1-encapsulation/index.php
```
### Output
===== STUDENT ACADEMIC RECORD =====

Student ID: 22460659
Student Name: Emmanuel Kantanko

===== ADDING VALID SCORES =====
DCIT 201: true
DCIT 203: true
DCIT 205: true

===== TESTING INVALID SCORES =====
Score above 100: false
Duplicate course: false
Badly formatted course code: false

===== ACADEMIC SUMMARY =====
Number of courses: 3
Average score: 76
DCIT 201 score: 85

===== COURSE GRADES =====
DCIT 201 Grade: A
DCIT 203 Grade: B+
DCIT 205 Grade: C+
DCIT 209 Grade: N/A

===== TESTING ENCAPSULATION =====
Empty name rejected: Student name cannot be empty.
Private scores access rejected.
Student ID modification rejected.

===== END OF TESTING =====

### Difference Between Private and Readonly

`private` is an access modifier that prevents a property from being accessed directly outside its class. It protects the property from unauthorized external access.

`readonly` prevents a property from being modified after it has been initialized. However, its value can still be read.

### Why studentId is Public Readonly While scores is Private

The `$studentId` property is public and readonly because the student ID needs to be accessible outside the class, but it must not be changed after the student record has been created.

The `$scores` property is private because students' academic scores must be protected from direct external modification. Scores can only be added through the `addScore()` method, which checks the course code, score range and duplicate courses before storing them.

This demonstrates encapsulation by protecting student information and controlling how data is accessed and modified.
