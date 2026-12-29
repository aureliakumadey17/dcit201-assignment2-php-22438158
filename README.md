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

## Difference between private and readonly

The `private` keyword restricts access to a property or method within the class in which it is declared. A private property cannot be accessed directly from outside the class.

The `readonly` keyword allows a property to be accessed publicly but prevents it from being modified after its initial assignment.

 ## Why `$studentId` public readonly while `$scores` is private?

The `$studentId` property is declared as public readonly because the student's ID needs to be accessible from outside the class for identification purposes, but it should not be changed after the object is created.

The `$scores` property is private because scores should only be managed through the class's methods, such as `addScore()` and `getScore()`. This protects the data from unauthorized direct modification and maintains encapsulation.

## Question 2 – Inheritance

### How to Run

```powershell
php q2-inheritance/index.php
```

### Program Output

```text
PRODUCT SUMMARIES
Rice (SC1) - GHS 120 | Expiry Date: 2026-10-20
Milo (SC2) - GHS 45 | Expiry Date: 2027-06-15
Laptop (EI1) - GHS 4500 | Warranty: 24 months
Samsung Galaxy (SP1) - GHS 3200 | Warranty: 12 months | Storage: 256GB

CHECKING EXPIRY
Rice expired: Yes
Milo expired: No

APPLYING DISCOUNT TO PHONE
Samsung Galaxy (SP1) - GHS 2880 | Warranty: 12 months | Storage: 256GB

INHERITANCE CHECKS
Is SmartPhone an instance of Product? Yes
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product
```

## Why can SmartPhone access `$this->name` but not `$this->sku`?

The `$name` property is protected in the Product class. This allows the class itself and its subclasses, including SmartPhone, to access it. However, `$sku` is private, meaning it can only be accessed directly within the Product class where it was declared. Subclasses must use the public `getSku()` method to retrieve it.

## Why is getSku() declared final?

The `final` keyword prevents subclasses from overriding the `getSku()` method. This protects the original implementation and ensures that all subclasses use the same method provided by the Product class. Attempting to override it in FoodItem causes a PHP fatal error because final methods cannot be overridden.

## Attempting to Override the Final getSku() Method

When I attempted to override the `getSku()` method in the `FoodItem` subclass, PHP generated the following error:

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

This error occurs because the `getSku()` method was declared with the `final` keyword in the parent `Product` class. The final method cannot be overridden by any subclass. This restriction preserves the original implementation and ensures that subclasses use the inherited method instead of redefining it.

## Question 3: Polymorphism 

### How to Run
From the main assignment folder, run:

```bash
php q3-polymorphism/index.php
```

### Actual Program Output

```text
Amount: GHS 200 Payment Method: MTN Mobile Money (0244567765) Fee: GHS 2 Total: GHS 202
Amount: GHS 200 Payment Method: Card Payment (****5678) Fee: GHS 5 Total: GHS 205
Amount: GHS 200 Payment Method: Cash Payment Fee: GHS 0 Total: GHS 200
Amount: GHS 200 Payment Method: Bank Transfer (GCB Bank) Fee: GHS 3.5 Total: GHS 203.5

TOTAL FEES: GHS 10.50

INVALID MOBILE MONEY NUMBER REJECTION TEST
Phone number must contain exactly 10 digits and start with 0.
```

 ## How checkout() to works with different payment types

The checkout() function accepts a PaymentMethod interface. Each payment class implements the interface and provides its own getName() and getFee() methods. Therefore, checkout() can process different payment objects using the same code without checking their individual classes.

## Adding a GiftVoucher payment method without changing checkout()

I would create a GiftVoucher class that implements the PaymentMethod interface. It would provide its own getName() and getFee() methods. Since it implements the same interface, it can be passed directly to checkout() without its function changing.


## Question 4: Abstraction 

### How to Run:

```bash
php q4-abstraction/index.php
```

### Actual Program Output

```text
CSV REPORT

Student,DCIT201,DCIT203
Aurelia,85,78
Kelsie,72,80
Ayanaa,90,88

Records: 3
Generated on 2026-12-29

MARKDOWN REPORT

# Student Scores Report

| Student | DCIT201 | DCIT203 |
| --- | --- | --- |
| Aurelia | 85 | 78 |
| Kelsie | 72 | 80 |
| Ayanaa | 90 | 88 |

Records: 3
Generated on 2026-12-29

SAVING REPORTS
C:\Users\Admin\Documents\dcit201-assignment2-php-22438158\q4-abstraction/output/student-scores.csv
C:\Users\Admin\Documents\dcit201-assignment2-php-22438158\q4-abstraction/output/student-scores.md

TESTING ABSTRACT CLASS
Cannot instantiate ReportExporter because it is abstract.
```

## Why `export()` is final while `formatHeader()` and `formatRow()` are abstract

The `export()` method is final to ensure that all report exporters follow the same export process. This prevents subclasses from changing the overall process. `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting implementations.

## Comparing the roles of the interface, abstract class and trait 

- Interface (`Exportable`): Defines the required methods, `export()` and `getFileExtension()`, that implementing classes must provide.
- Abstract class (`ReportExporter`): Provides a common structure for report exporters. It implements the interface, uses the trait, stores the report title and date and defines the export process.
- Trait (`Timestampable`): Provides reusable timestamp functionality through the `stamp()` method which can be used by different classes multiple times without requiring inheritance.


### AI Use Declaration

I acknowledge that Artificial Intelligence tools were used as supplementary learning to support understanding of the assignment. Assistance included clarifying programming concepts, explaining errors, supporting debugging and reviewing aspects of the implementation.
AI assistance does not replace my own learning or understanding.
