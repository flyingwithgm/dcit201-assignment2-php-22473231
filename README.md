# DCIT 201 Assignment 2 (PHP)

**Name:** George Nuyekpe  
**Student ID:** 22473231  
**Repository:** https://github.com/flyingwithgm/dcit201-assignment2-php-22473231

## Question 1: Encapsulation

### How to run

```
cd q1-encapsulation
php index.php
```

### Output

```text
Student: Ama Mensah (22000001)
Average with no scores: 0
DCIT 201 = 85: added
MATH 223 = 72: added
DCIT 207 = 64.5: added
UGRC 210 = 105: rejected
DCIT 201 again: rejected
dcit201 (bad format): rejected
Courses: 3
Average: 73.83
DCIT 201 grade: A
MATH 223 grade: B
DCIT 207 grade: C
STAT 111 grade: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
Caught: Student ID must be exactly 8 digits
```

### Answer

`private` controls **who can access** a property: only code inside the class. `readonly` controls **changing** it: it can be set once and never again.

`$studentId` is public and readonly because other code may safely read it but must never change it. `$scores` is private because other code must not add or edit scores directly; it has to go through `addScore()`, which checks them.

## Question 2: Inheritance

### How to run

```
cd q2-inheritance
php index.php
```

### Output

```text
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2200.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired? No
FD-002 expired? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1980.00 | Warranty: 24 months | Storage: 128GB
SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answer

`$name` is `protected`, so child classes such as `SmartPhone` can use it. `$sku` is `private`, so only code inside `Product` can use it. `SmartPhone` reads it through `getSku()`.

Trying to override `getSku()` in `FoodItem` gives:

```text
Fatal error: Cannot override final method Product::getSku() in /tmp/o/FoodItem.php on line 12
```

The method is `final` in `Product`, so no child class may replace it.

## Question 3: Polymorphism

### How to run

```
cd q3-polymorphism
php index.php
```

### Output

```text
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Answer

`checkout()` only calls `getName()` and `getFee()`. Each object has its own version of these methods, and PHP runs the one belonging to the object it was given.

To add a gift voucher, I would write a new class, for example `GiftVoucher implements PaymentMethod`, with `getName()` and `getFee()`, and create an object of it. `checkout()`, the interface and the other payment classes stay the same.

## Question 4: Abstraction

### How to run

```
cd q4-abstraction
php index.php
```

### Output

```text
Name,ID,Score
Ama Mensah,22000001,85
Kofi Boateng,22000002,72
Efua Addo,22000003,64
Records: 3 | Generated on 2026-12-21

Saved: output/lab-scores.csv

# DCIT 201 Lab Scores

| Name | ID | Score |
| --- | --- | --- |
| Ama Mensah | 22000001 | 85 |
| Kofi Boateng | 22000002 | 72 |
| Efua Addo | 22000003 | 64 |

Records: 3 | Generated on 2026-12-21

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answer

`export()` is `final` because the steps (header, rows, footer) must be the same for every exporter. `formatHeader()` and `formatRow()` are abstract because each format does them differently, so every child class must write its own.

The **interface** `Exportable` says what an exporter can do. The **abstract class** `ReportExporter` holds the shared data and steps. The **trait** `Timestampable` is a small piece of reusable code that any class can include.
