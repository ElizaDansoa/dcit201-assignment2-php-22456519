# DCIT 201 Assignment 2 – PHP

**Full Name:** Eliza Maame Yaa Dansoa Appiah

**Student ID:** 22456519

**GitHub Repository:** https://github.com/ElizaDansoa/dcit201-assignment2-php-22456519.git

---

## Question 1 – Encapsulation (Student Academic Record)

### How to run

1. Open the terminal.
2. Navigate to the question folder:

```bash
cd q1-encapsulation
```

3. Run:

```bash
php index.php
```

### Program Output

```text
===== STUDENT ACADEMIC RECORD =====

Student ID: 22456519
Student Name: Eliza Maame Yaa Dansoa Appiah

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing score above 100:
bool(false)

Testing duplicate course:
bool(false)

Testing badly formatted course code:
bool(false)

Course Count: 3
Average Score: 76.33

Grades:
DCIT 201: A
DCIT 203: B+
DCIT 205: C+
DCIT 207: N/A

Testing empty name:
Error: Name cannot be empty.

Testing private scores:
Error: Scores cannot be accessed outside the class.

Testing readonly student ID:
Error: Student ID cannot be changed.
```

**1. Explain the difference between private and readonly.**

Private is an access modifier that prevents a property from being accessed directly outside its class. Readonly allows a property to be read publicly but prevents it from being changed after initialization.

**2. Why is studentId public readonly while scores is private?**

The studentId is public readonly because it needs to be accessible outside the class, but it must not be changed after the student record is created. The scores property is private because scores should be protected from direct access or modification. They can only be added through the addScore() method, which checks that the course code and score are valid.

---


## Question 2 – Inheritance (Campus Shop Products)

### How to run

```bash
cd q2-inheritance
php index.php
```

### Program Output

```text
===== CAMPUS SHOP PRODUCTS =====

Food Items:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2025-10-15
Milk 1L (FD-002) - GHS 25.00 | Expiry Date: 2027-06-30

Expiry Checks:
Jasmine Rice expired? bool(true)
Milk 1L expired? bool(false)

Electronic Item:
Laptop (EL-001) - GHS 5500.00 | Warranty: 24 months

Smartphone:
Samsung Galaxy (SP-001) - GHS 4200.00 | Warranty: 12 months | Storage: 256GB

Applying 10% discount to smartphone...
Samsung Galaxy (SP-001) - GHS 3780.00 | Warranty: 12 months | Storage: 256GB

Inheritance Checks:
bool(true)
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product
Is SmartPhone a Product? bool(true)
```

** 1. Why can SmartPhone use `$this->name` but not `$this->sku`?

SmartPhone can access `$this->name` because the name property is declared as protected in the Product class. Protected properties can be accessed by the class itself and its child classes. However, SmartPhone cannot directly access `$this->sku` because it is declared private. Private properties can only be accessed inside the class where they are declared. SmartPhone can still retrieve the SKU using the public `getSku()` method.

** 2. Why can't FoodItem override getSku()?

The `getSku()` method is declared as final in the Product class. In PHP, a final method cannot be overridden by a child class. When I tried to define `getSku()` again inside FoodItem, PHP produced this error:

```text
Fatal error: Cannot override final method Product::getSku()
```

This shows that the final keyword prevents child classes from changing the implementation of the method.




## Question 3 – Polymorphism (Campus Shop Checkout)

### How to run

```bash
cd q3-polymorphism
php index.php
```

### Program Output

```text
===== CAMPUS SHOP CHECKOUT =====

Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: GCB Bank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

Testing invalid mobile money number:
Error: Phone number must contain exactly 10 digits and start with 0.
```

### 1. How does checkout() give a different result for each object although its code never changes?

The checkout() function uses polymorphism through the PaymentMethod interface. All four payment classes implement the same interface, but each class provides its own implementation of getName() and getFee(). When checkout() receives a payment object, PHP automatically calls the methods belonging to that particular object. This allows the same function to produce different results without checking the type of payment method.

### 2. What would I need to add to support a new payment type such as a gift voucher?

I would create a new GiftVoucher class that implements the PaymentMethod interface. The class would provide its own getName() and getFee() methods based on the gift voucher's requirements.

**What would I not need to change?**

I would not need to change the existing checkout() function or the other payment classes. The new class would work with the existing checkout() function because it implements the PaymentMethod interface.



## Question 4 – Abstraction (Report Exporters)

### How to run
```bash
cd q4-abstraction
php index.php
```

### Output

```text
===== CSV REPORT =====

Student,Student ID,Score
Ama,22456519,85
Kojo,22456520,76
Abena,22456521,92
Records: 3
Generated on 2026-12-28

===== MARKDOWN REPORT =====

# Lab Scores

| Student | Student ID | Score |
| --- | --- | --- |
| Ama | 22456519 | 85 |
| Kojo | 22456520 | 76 |
| Abena | 22456521 | 92 |
Records: 3
Generated on 2026-12-28

===== SAVING REPORTS =====
CSV saved to: output/lab-scores.csv
Markdown saved to: output/lab-scores-markdown.md

===== ABSTRACT CLASS TEST =====
Error: Cannot instantiate abstract class ReportExporter
```

### Why is export() final while formatHeader() and formatRow() are abstract?

The export() method is final because all report exporters should follow the same steps when generating a report. These steps include creating the header, adding the rows, and displaying the footer. Making it final prevents child classes from changing this process.

The formatHeader() and formatRow() methods are abstract because different report formats display information differently. For example, CSV uses commas to separate values, while Markdown uses tables. Each child class must provide its own implementation.

### Difference between an interface, an abstract class, and a trait

An interface defines methods that a class must implement. In this assignment, the Exportable interface ensures that every exporter has an export() method and a getFileExtension() method.

An abstract class provides shared properties and methods for related classes. ReportExporter contains the common export process and leaves some formatting methods for its child classes to implement.

A trait allows reusable methods to be shared among classes without requiring inheritance. The Timestampable trait provides the stamp() method for displaying the report generation date.


## AI Tool usage

I used ChatGPT as an AI learning assistant to understand the assignment requirements, receive guidance on writing and testing PHP code, troubleshoot errors, and understand the concepts of object-oriented programming.