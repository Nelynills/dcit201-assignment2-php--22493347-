# DCIT 201 Assignment 2 – PHP OOP

**Full name:** Jacqueline Opoku Awuah  
**Student ID:** 22493347  
**GitHub repository:** `https://github.com/<your-github-username>/dcit201-assignment2-php-22493347`

> Before submission, replace `<your-github-username>` with your actual GitHub username and make sure this URL is the exact URL of your public repository.

## Project structure

- `q1-encapsulation/` – Student Academic Record
- `q2-inheritance/` – Campus Shop Products
- `q3-polymorphism/` – Checkout Payment Methods
- `q4-abstraction/` – Report Exporters, including the generated files in `output/`

Each question is self-contained and can be run from its own folder.

## How to run each question

Make sure PHP 8.1 or later is installed (the assignment uses enums, constructor property promotion, readonly properties and match expressions).

```bash
cd q1-encapsulation
php index.php
```

```bash
cd q2-inheritance
php index.php
```

```bash
cd q3-polymorphism
php index.php
```

```bash
cd q4-abstraction
php index.php
```

Run each command from the repository's top-level directory in a separate terminal session, or return to the top-level directory between questions. Question 4 creates/updates its files in `q4-abstraction/output/`.

## Question 1 – Encapsulation

### Sample output

```text
QUESTION 1: STUDENT ACADEMIC RECORD
Student: Jacqueline Opoku Awuah (22493347)

Adding valid scores:
bool(true)
bool(true)
bool(true)

Checking rejected scores:
bool(false)
bool(false)
bool(false)

Course count: 3
Average: 77.67

Grades:
DCIT 201: A
DCIT 203: B+
DCIT 205: C+
DCIT 209: N/A

Testing an empty name:
Rejected: Student name cannot be empty.

Testing private scores access:
Rejected: Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Rejected: Cannot modify readonly property StudentRecord::$studentId
```

*Note: PHP's exact error wording can vary slightly by PHP version. The program catches the errors and prints the runtime message.*

### In your README: private vs readonly

`private` is an access modifier. It means a property can only be accessed directly from inside the class that declares it. Other code must use public methods provided by the class to work with that data.

`readonly` controls modification after initialization. A readonly property can be read from outside when it is public, but it cannot be reassigned after it has been initialized.

The student ID is `public readonly` because other parts of the program need to read the ID, but it must not be changed after the record is created. The scores array is `private` because scores must only be added through `addScore()`, where the class can validate the course code, score range and duplicate course.

## Question 2 – Inheritance

### Sample output

```text
QUESTION 2: CAMPUS SHOP PRODUCTS
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2025-11-30
Oat Biscuits (FD-002) - GHS 35.50 | Expires: 2027-06-30
Wireless Headphones (EL-001) - GHS 450.00 | Warranty: 12 months
Nova Smartphone (PH-001) - GHS 2500.00 | Warranty: 24 months | Storage: 256 GB

Expired food? Yes
Fresh food expired? No

Applying a 10% discount to the smartphone:
Nova Smartphone (PH-001) - GHS 2250.00 | Warranty: 24 months | Storage: 256 GB

Inheritance checks:
Is SmartPhone an instance of Product? Yes
SmartPhone parent class: ElectronicItem
```

### In your README: why SmartPhone can use `$this->name` but not `$this->sku`

`name` is declared `protected` in `Product`. A protected property is accessible inside the class and its child classes, so `SmartPhone` can use `$this->name` through inheritance.

`sku` is declared `private` in `Product`. A private property can only be accessed directly inside `Product`, not inside `SmartPhone`. The child class can obtain the SKU by calling the public `getSku()` method instead.

### Trying to override `getSku()` in FoodItem

The following method must **not** be added to `FoodItem`, because `Product::getSku()` is declared `final`:

```php
public function getSku(): string
{
    return "A different SKU";
}
```

PHP rejects the class with an error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

The `final` keyword prevents child classes from replacing the method. This protects the SKU-reading behaviour so every product uses the same implementation inherited from `Product`.

**Implementation note:** `getSummary()` is intentionally not final because the question requires `FoodItem`, `ElectronicItem` and `SmartPhone` to extend the summary. `getSku()` and `getPrice()` are final.

## Question 3 – Polymorphism

### Sample output

```text
QUESTION 3: CHECKOUT PAYMENT METHODS
Payment: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Payment: Card ending 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Payment: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Payment: GCB Bank Transfer | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Testing invalid mobile money number:
Rejected: Phone number must be 10 digits and start with 0.
```

### In your README: how checkout() supports different objects

`checkout()` accepts any object that implements the `PaymentMethod` interface. It calls `getName()` and `getFee()` without checking the object's concrete class. Each payment class supplies its own implementation, so the same `checkout()` function produces the correct name and fee for mobile money, card, cash or bank transfer. This is polymorphism: different objects respond to the same method calls in their own way.

To add a gift voucher, I would create a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. I would add a `GiftVoucher` object to the payments array. I would not need to change the existing `checkout()` function or the other payment classes.

## Question 4 – Abstraction

### Sample output

```text
QUESTION 4: REPORT EXPORTERS

CSV REPORT:
Student ID,Name,Course,Score
22493347,Jacqueline,DCIT 201,86
22493348,Ama,DCIT 203,78
22493349,Kojo,DCIT 205,69

Records: 3
Generated on 2026-12-28

MARKDOWN REPORT:
# DCIT 201 Lab Scores

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22493347 | Jacqueline | DCIT 201 | 86 |
| 22493348 | Ama | DCIT 203 | 78 |
| 22493349 | Kojo | DCIT 205 | 69 |

Records: 3
Generated on 2026-12-28

Saved files:
output/student-scores.csv
output/student-scores.md

Testing abstract class instantiation:
Rejected: Cannot instantiate abstract class ReportExporter
```

### In your README: final vs abstract methods

`export()` is final because the overall export process must stay consistent: it determines the columns, formats each row and adds the footer. A child class should not replace this sequence and accidentally leave out a required step.

`formatHeader()` and `formatRow()` are abstract because the two exporters need different formatting. The CSV exporter uses comma-separated values, while the Markdown exporter uses a heading and table syntax. Each concrete child class must provide its own implementation.

### Interface vs abstract class vs trait

- **Interface (`Exportable`):** Defines the methods that an exportable class must provide. It describes what the class promises to do, without providing the full export implementation.
- **Abstract class (`ReportExporter`):** Provides shared properties and the common export process. It also declares abstract formatting methods that child classes must implement. It cannot be instantiated directly.
- **Trait (`Timestampable`):** Reuses the `stamp()` method in a class without requiring that class to inherit from another class. It provides a small reusable piece of behaviour.

## AI tool use statement

I used ChatGPT as an AI support tool to help interpret the assignment requirements, draft and review parts of the PHP implementation, and prepare explanations and README documentation. I am responsible for reviewing, testing and understanding the submitted work, and I will be able to explain the code during the lab demonstration.

## Final submission checklist

- [ ] Replace the placeholder GitHub username in this README.
- [ ] Create a **public** repository named `dcit201-assignment2-php-22493347`.
- [ ] Copy these project files into the repository.
- [ ] Run all four `index.php` files using PHP and check the actual output on your computer.
- [ ] Make at least five meaningful commits with clear messages.
- [ ] Push all commits to GitHub.
- [ ] Open the repository in a private/incognito browser window to confirm it is public.
- [ ] Use **Code → Download ZIP** on GitHub.
- [ ] Open the downloaded ZIP and check that it contains `README.md`, all four question folders and the Question 4 output files.
- [ ] Upload the ZIP to Sakai before the deadline.
