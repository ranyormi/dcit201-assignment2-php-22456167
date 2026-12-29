# DCIT 201 Assignment 2: OOP in PHP

- Name: Richard Anyormi
- Student ID: 22456167
- Repository: https://github.com/YOUR-USERNAME/dcit201-assignment2-php-22456167

## How to run
Go into a question folder and run index.php, for example:

    cd q1-encapsulation
    php index.php

## Output

### q1-encapsulation

```
Record for Richard Anyormi (22456167)
Average with no scores: 0
DCIT 201 (82): added
MATH 223 (74.5): added
MATH 225 (58): added
DCIT 203 (120): rejected
DCIT 201 (60): rejected
dcit201 (70): rejected
Courses: 3
Average: 71.5
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for MATH 225: D+
Grade for CBAS 210: N/A
Error: Name cannot be empty
Error: Student ID must be 8 digits
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

### q2-inheritance

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12 months warranty
Galaxy A15 (PH-001) - GHS 2,000.00, 24 months warranty, 128GB storage
FD-001 expired? No
FD-002 expired? Yes
After 10% off: Galaxy A15 (PH-001) - GHS 1,800.00, 24 months warranty, 128GB storage
Error: Discount must be from 0 to 100
SmartPhone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### q3-polymorphism

```
Amount: GHS 200.00 | MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Error: Phone number must be 10 digits starting with 0
```

### q4-abstraction

```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Esi Owusu,64
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Esi Owusu | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Error: Cannot instantiate abstract class ReportExporter
```

## Answers

### Question 1
`private` controls who can access a property: only code inside the class. `readonly` controls changing it: once it has a value, it cannot be changed again.

`$studentId` is public so other code can read it, and readonly because a student's ID should never change. `$scores` is private because nobody should edit it directly. It has to go through `addScore()`, which does the checks. It can't be readonly because we keep adding to it.

### Question 2
`$name` is protected, so child classes (including grandchildren like SmartPhone) can use it. `$sku` is private, so only Product can use it. The others have to call `getSku()`.

When I tried to override `getSku()` in FoodItem, I got:

    PHP Fatal error:  Cannot override final method Product::getSku() in Products.php on line 49

This happens because `getSku()` is marked `final`, which stops any child class from rewriting it.

### Question 3
`checkout()` only knows it has a PaymentMethod. When it calls `getName()` and `getFee()`, PHP runs the version belonging to the object that was passed in, so each one gives a different result.

To add a gift voucher, I would write a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, then create an object of it. I would not change `checkout()`, the interface or the other classes.

### Question 4
`export()` is final so every report follows the same steps: header, rows, footer. `formatHeader()` and `formatRow()` are abstract because each format writes these differently, so each child class must provide them.

- The interface `Exportable` says what an exporter can do. `saveReport()` only depends on this.
- The abstract class `ReportExporter` holds the shared steps and code. It cannot be instantiated.
- The trait `Timestampable` is a small reusable method that any class can use without inheriting from anything.
