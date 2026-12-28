# DCIT 201 – Assignment 2: Object-Oriented Programming in PHP

## Student Information

- **Name:** Jochobel Amma Essi Yeboah
- **Student ID:** 22483496
- **Course:** DCIT 201 – Programming I
- **Language:** PHP

## Repository
https://github.com/jaeyeboah-blip/dcit201-assignment2-php-22483496

## Project Structure

dcit201-assignment2-php-22483496/
│
├── q1-encapsulation/
│   └── index.php
│
├── q2-inheritance/
│   └── index.php
│
├── q3-polymorphism/
│   └── index.php
│
├── q4-abstraction/
│   ├── index.php
│   └── output/
│       ├── student_scores.csv
│       └── student_scores.md
│
└── README.md

## How to Run the Programs
- PHP 8.6 
- Visual Studio Code 
- PowerShell 
cd "C:\Users\mrslu\dcit201-assignment2-php-22483496"
Question 1 – Encapsulation
powershell
php .\q1-encapsulation\index.php
powershell
php .\q2-inheritance\index.php
powershell
php .\q3-polymorphism\index.php
powershell
php .\q4-abstraction\index.php

Run these commands to check all four PHP files:
powershell
php -l .\q1-encapsulation\index.php
php -l .\q2-inheritance\index.php
php -l .\q3-polymorphism\index.php
php -l .\q4-abstraction\index.php


`No syntax errors detected.`
### Question 1: Encapsulation
powershell
php .\q1-encapsulation\index.php

**Output summary:**
- Student information is displayed.
- Valid scores are accepted.
- Invalid scores, duplicate courses and invalid course codes are rejected.
- Average score is calculated as 78.5.
- Grades are displayed correctly.
- Empty names are rejected.
- Private and readonly properties are protected.

### Question 2: Inheritance
powershell
php .\q2-inheritance\index.php

**Output summary:**
- Food items and their expiry dates are displayed.
- Expired and unexpired products are identified.
- Electronic items display warranty information.
- Smartphones inherit from ElectronicItem and Product.
- A 10% discount is applied successfully.

**Note on final methods:** The assignment instructions require `getSummary()` to be both final and extended by subclasses. PHP does not permit overriding a final method. Therefore, `getSummary()` is kept overridable so the required subclass summaries work, while `getSku()` and `getPrice()` are final.

### Question 3: Polymorphism
powershell
php .\q3-polymorphism\index.php

**Output summary:**

Four payment methods are tested:
- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer

For a payment amount of GHS 200.00, the total fees collected are GHS 10.50.

An invalid mobile money number is also rejected.

### Question 4: Abstraction
powershell
php .\q4-abstraction\index.php

**Output summary:**
- Three student records are exported.
- CSV report is generated.
- Markdown report is generated.
- Both reports are saved in the output folder.
- The abstract ReportExporter class cannot be instantiated directly.

Generated files:

- `q4-abstraction/output/student_scores.csv`
- `q4-abstraction/output/student_scores.md`

## Understanding the OOP Principles

### Question 1: Encapsulation

Encapsulation protects data by controlling how it is accessed and modified.

The student ID is declared public readonly, meaning it can be accessed publicly but cannot be changed after initialization.

The scores array is private, meaning it can only be accessed inside the StudentRecord class. This protects student records from unauthorized direct modification.

### Question 2: Inheritance

Inheritance allows a child class to reuse properties and methods from a parent class.

SmartPhone extends ElectronicItem, which extends Product. This allows SmartPhone to inherit functionality from both parent classes.

The private SKU property cannot be accessed directly by FoodItem because private properties belong only to the class in which they are declared. The protected name property can be accessed by child classes.

Overriding the final getSku() method in FoodItem would cause a PHP fatal error because final methods cannot be overridden.

### Question 3: Polymorphism

Polymorphism allows different classes to implement the same interface in different ways.

The MobileMoney, CardPayment, CashPayment and BankTransfer classes all implement PaymentMethod.

The checkout function accepts any object implementing PaymentMethod. This makes it possible to process different payment methods using the same function.

To add a GiftVoucher payment method, a new class would implement PaymentMethod and provide its own getName() and getFee() methods. The checkout function would not need to change.

### Question 4: Abstraction

Abstraction hides implementation details and provides a common structure for related classes.

The Exportable interface defines the methods that export classes must implement.

The abstract ReportExporter class provides shared functionality and requires child classes to implement formatting methods.

The final export() method cannot be overridden by child classes.

The Timestampable trait provides reusable timestamp functionality.

**Difference between interface, abstract class and trait:**

- **Interface:** Defines methods that implementing classes must provide.
- **Abstract class:** Provides shared functionality and can contain abstract methods that child classes must implement.
- **Trait:** Allows reusable methods to be shared across different classes.

## AI Tool Usage Declaration

ChatGPT was used as an AI assistance tool to support understanding of PHP syntax, object-oriented programming concepts, code development and debugging.

The submitted code was tested using PHP CLI. The student reviewed and executed the programs.

## Conclusion

This assignment demonstrates the four major principles of object-oriented programming: encapsulation, inheritance, polymorphism and abstraction using PHP.