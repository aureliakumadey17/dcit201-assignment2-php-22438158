# dcit201-assignment2-php-22438158
Object-Oriented Programming Principles in PHP


# DCIT 201 – Programming Assignment 2

**Full Name:** Aurelia Esenam Kumadey  
**Student ID:** 22438158  
**GitHub Repository:** https://github.com/aureliakumadey17/dcit201-assignment2-php-22438158

---

## Question 1 – Encapsulation

### How to Run


```powershell
php q1-encapsulation/index.php
```

### Program Output

```text
STUDENT RECORD
Student ID: 22438158
Name: Aurelia Kumadey

ADDING SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
bool(false)
bool(false)
bool(false)

ACADEMIC RESULTS
Average: 76.33
DCIT 201 Grade: A
DCIT 203 Grade: B+
DCIT 207 Grade: C+

TESTING EMPTY NAME
Name cannot be empty.

TESTING PRIVATE SCORES
Private scores cannot be accessed.

TESTING STUDENT ID NONCHANGEABILITY
Student ID cannot be changed.
```

## Difference between private and readonly**

The `private` keyword restricts access to a property or method within the class in which it is declared. A private property cannot be accessed directly from outside the class.

The `readonly` keyword allows a property to be accessed publicly but prevents it from being modified after its initial assignment.

**2. Why is `$studentId` public readonly while `$scores` is private?**

The `$studentId` property is declared as public readonly because the student's ID needs to be accessible from outside the class for identification purposes, but it should not be changed after the object is created.

The `$scores` property is private because scores should only be managed through the class's methods, such as `addScore()` and `getScore()`. This protects the data from unauthorized direct modification and maintains encapsulation.
