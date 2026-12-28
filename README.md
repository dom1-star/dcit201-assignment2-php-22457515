# dcit201-assignment2-php-22457515

Dominic Kwabena Afum-Asifu

22457515

I used Ai to explain concepts and ensure I meet all requirements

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


#  How to Run Q2

 Save Product.php and index.php in the same folder.
 Open the folder using XAMPP or another PHP server.
 Run index.php in your browser.

# Campus Shop Products

# Description

This PHP program demonstrates inheritance using a campus shop
that sells food items and electronic products.

It contains four classes:
- Product
- FoodItem
- ElectronicItem
- SmartPhone


In this program, FoodItem and ElectronicItem inherit from Product.

SmartPhone inherits from ElectronicItem, which also inherits
from Product.

##  Why SmartPhone Can Use $this->name but Not $this->sku

The name property is protected in the Product class.

Protected properties can be accessed inside the class and
its child classes.

Therefore, SmartPhone can access $this->name through inheritance.

However, sku is private in Product.

Private properties can only be accessed directly inside
the class where they are declared.

Therefore, SmartPhone cannot directly access $this->sku.

It can access the SKU through the public getSku() method.



##  Why Cannot getSku() Be Overridden?

The getSku() method is declared final in Product.

The final keyword prevents child classes from overriding
that method.

### Attempted Override

If we try to add this method inside FoodItem:

public function getSku(): string
{
    return $this->sku;
}

PHP produces an error similar to:

Fatal error: Cannot override final method Product::getSku()

### Explanation

The error occurs because getSku() was declared final in Product.

A final method cannot be overridden by any child class.

This protects the original implementation of the method.

# Expected output for Q2

Campus Shop Products

Food Items

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15

Milo 500g (FD-002) - GHS 65.00 | Expiry Date: 2027-12-30

Food Expiry Check

Jasmine Rice expired: Yes


Milo expired: No


Electronic Item

HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 12 months

Smartphone

Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 24 months | Storage: 256GB

Smartphone After Discount

Samsung Galaxy (SP-001) - GHS 3,150.00 | Warranty: 24 months | Storage: 256GB

New Price: GHS 3,150.00

Inheritance Test

Is SmartPhone a Product? true

Is SmartPhone an ElectronicItem? true

Is SmartPhone a SmartPhone? true

Direct Parent Class: ElectronicItem


##  How to Run Q3

 Save PaymentMethod.php and index.php in the same folder.
 Open the folder using XAMPP or another PHP server.
 Run index.php in your browser.
 
# Checkout Payment Methods

## Description

This PHP program demonstrates polymorphism using different
payment methods in an online checkout system.

The payment methods include:
- Mobile Money
- Card Payment
- Cash Payment
- Bank Transfer



In this program, all payment classes implement the
PaymentMethod interface.

##  How Does checkout() Work Differently for Each Object?

The checkout() function accepts any object that implements
the PaymentMethod interface.

It calls getName() and getFee() without checking the actual
class of the object.

Each payment class provides its own implementation:

- MobileMoney charges 1%.
- CardPayment charges 2.5%.
- CashPayment charges no fee.
- BankTransfer charges GHS 3.50.

Therefore, the same checkout() function produces different
results depending on the payment object passed to it.

This is an example of polymorphism.





##  Adding a New Payment Method

For example, to support a GiftVoucher payment method,
we would create a new GiftVoucher class that implements
the PaymentMethod interface.

The new class would implement:
- getName()
- getFee()

We would not need to change the existing checkout()
function because it already accepts any object that
implements PaymentMethod.

We would also not need to rewrite the existing payment
classes.

This makes the program easy to extend and maintain.

# Expected output

Campus Online Checkout

PAYMENT DETAILS — GHS 200.00

1. Mobile Money

Payment Method: MTN Mobile Money (0241234567)

Amount: GHS 200.00

Fee: GHS 2.00

Total: GHS 202.00

2. Card Payment

Payment Method: Card ending in 3456

Amount: GHS 200.00

Fee: GHS 5.00

Total: GHS 205.00

3. Cash Payment

Payment Method: Cash Payment

Amount: GHS 200.00

Fee: GHS 0.00

Total: GHS 200.00

4. Bank Transfer

Payment Method: GCB Bank Bank Transfer

Amount: GHS 200.00

Fee: GHS 3.50

Total: GHS 203.50

Total Fees

GHS 10.50

Testing Invalid Mobile Money Number

Rejected successfully

Invalid number rejected: Phone number must be 10 digits starting with 0.


##  How to Run

 Save all PHP files in the same folder.
 Create the output folder automatically by running index.php.
 Open the project using XAMPP or another PHP server.
 Run index.php in your browser.
 Check the output folder for the generated reports.
 
# Report Exporters

## Description

This PHP program demonstrates abstraction using report
exporters.

It allows student lab scores to be exported into two formats:

- CSV for spreadsheets.
- Markdown for GitHub.

##  Why is export() Final?

The export() method is final because the main exporting
process should remain the same for every exporter.

It performs the following steps:

1. Gets the column names from the first row.
2. Creates the header.
3. Loops through the records.
4. Formats each row.
5. Adds the footer.

Making it final prevents child classes from changing
the main exporting process.

##  Why are formatHeader() and formatRow() Abstract?

These methods are abstract because different exporters
format their data differently.

CsvExporter separates values using commas.

MarkdownExporter creates a Markdown heading and table.

The abstract methods force every child class to provide
its own implementation.

##  Difference Between Interface, Abstract Class and Trait

### Interface

The Exportable interface defines the methods that every
exporter must implement.

It requires:
- export()
- getFileExtension()

### Abstract Class

The ReportExporter abstract class provides shared
functionality to all exporters.

It contains:
- The title and date properties.
- The export() method.
- The formatFooter() method.
- The abstract formatting methods.

It also uses the Timestampable trait.

### Trait
The Timestampable trait provides reusable code.

It contains the stamp() method, which returns the
report generation date.

Traits allow methods to be reused in different classes
without requiring inheritance.


The ReportExporter class defines the general exporting
process without specifying exactly how every format
should look.

The child classes provide the specific formatting.

