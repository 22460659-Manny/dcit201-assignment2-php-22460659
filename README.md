# DCIT 201 – Assignment 2
## Question 1: Encapsulation (Student Academic Record)

**Name:** Emmanuel Kantanko

**Student ID:** 22460659

https://github.com/22460659-Manny/dcit201-assignment2-php-22460659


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


## Question 2: Inheritance – Campus Shop Products

### Files Created

The `q2-inheritance` folder contains:

1. `Product.php`
2. `FoodItem.php`
3. `ElectronicItem.php`
4. `SmartPhone.php`
5. `index.php`

### How to Run

Open the terminal in the main project folder and execute:

```bash
php q2-inheritance/index.php
```
### Output
===== CAMPUS SHOP PRODUCTS =====

===== PRODUCT SUMMARIES =====
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2024-01-01
Milk Powder (FD-002) - GHS 85.00 | Expiry Date: 2027-12-31
Laptop (EL-001) - GHS 4,500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256GB

===== FOOD EXPIRY CHECK =====
Jasmine Rice expired: Yes
Milk Powder expired: No

===== SMARTPHONE DISCOUNT =====
Before discount:
Samsung Galaxy (SP-001) - GHS 3,500.00 | Warranty: 12 months | Storage: 256GB
After 10% discount:
Samsung Galaxy (SP-001) - GHS 3,150.00 | Warranty: 12 months | Storage: 256GB

===== INHERITANCE CHECK =====
Is SmartPhone a Product? true
Direct parent class of SmartPhone: ElectronicItem
Is SmartPhone an ElectronicItem? true

===== END OF TESTING =====

### Explanation of Inheritance

The `Product` class is the parent class. It contains the common properties and methods shared by all products.

`FoodItem` and `ElectronicItem` inherit from `Product`.

`SmartPhone` inherits from `ElectronicItem`, which means it also indirectly inherits from `Product`.

The `parent::__construct()` method is used to call the constructor of the parent class and initialize the inherited properties.

The `parent::getSummary()` method allows each subclass to reuse the summary produced by its parent class and add its own information.

### Why SmartPhone Can Access $this->name but Not $this->sku

The `$name` property is declared as `protected` in the `Product` class. Protected properties can be accessed by the parent class and its child classes. Therefore, `SmartPhone` can access `$this->name`.

However, `$sku` is declared as `private`. Private properties can only be accessed directly within the class where they are declared. Therefore, `SmartPhone` cannot directly access `$this->sku`.

The smartphone can still retrieve the SKU through the inherited public `getSku()` method.

### Testing Final Methods

I attempted to override the `getSku()` method inside the `FoodItem` class using:

```php
public function getSku(): string
{
    return "NEW-SKU";
}
```

**PHP Error:**

```text
Fatal error: Cannot override final method Product::getSku()
```

**Explanation:**

The error occurs because `getSku()` was declared with the `final` keyword in the `Product` class.

In PHP, a final method cannot be overridden by a child class. This prevents subclasses such as `FoodItem` from changing the implementation of `getSku()`.

### Testing Inheritance

The following tests were performed:

- Created two food items, one expired and one not expired.
- Created an electronic item and a smartphone.
- Displayed the summary of every product.
- Checked the expiry status of both food items.
- Applied a 10% discount to the smartphone.
- Used `instanceof` to confirm that the smartphone is a `Product`.
- Used `get_parent_class()` to identify `ElectronicItem` as the direct parent of `SmartPhone`.

### Conclusion

The program demonstrates inheritance by allowing different product classes to reuse properties and methods from their parent classes. It also demonstrates method overriding, protected and private access, final methods, and the use of the `parent` keyword.

## Question 3: Polymorphism – Checkout Payment Methods

### Files Created

The `q3-polymorphism` folder contains:

1. `Network.php`
2. `PaymentMethod.php`
3. `MobileMoney.php`
4. `CardPayment.php`
5. `CashPayment.php`
6. `BankTransfer.php`
7. `Checkout.php`
8. `index.php`

### How to Run

Open the terminal in the main project folder and execute:

```bash
php q3-polymorphism/index.php
```

### Explanation of Polymorphism

Polymorphism allows different classes to implement the same interface while providing their own implementations of its methods.

In this program, MobileMoney, CardPayment, CashPayment and BankTransfer all implement the PaymentMethod interface.

Each class provides its own implementation of `getName()` and `getFee()`.

The `checkout()` function accepts a PaymentMethod object. It calls `getName()` and `getFee()` without checking which specific class was passed to it.

Although the checkout function's code never changes, it produces different results because each payment object provides its own implementation of the interface methods.

### Supporting a New Payment Method

To support a new payment method such as a Gift Voucher, I would create a new GiftVoucher class that implements the PaymentMethod interface.

The new class would implement:

- `getName()` to return the name of the gift voucher payment method.
- `getFee()` to calculate the applicable payment fee.

I would not need to change the existing `checkout()` function because it already accepts any object that implements the PaymentMethod interface.

I would only need to add the new GiftVoucher object to the payments array when testing or using the new payment method.

### Output

===== ONLINE CHECKOUT SYSTEM =====

===== PAYMENT DETAILS =====
Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
--------------------------
Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
--------------------------
Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
--------------------------
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
--------------------------

===== TOTAL PAYMENT FEES =====
Total fees: GHS 10.50

===== INVALID PHONE NUMBER TEST =====
Invalid mobile money number rejected: Phone number must contain exactly 10 digits and start with 0.

### Conclusion

The program demonstrates polymorphism through the PaymentMethod interface. Different payment classes provide their own implementations of the same methods, allowing one checkout function to process different payment methods without checking their individual class types.


## Question 4: Abstraction – Report Exporters

### Files Created

The `q4-abstraction` folder contains:

1. `Exportable.php`
2. `Timestampable.php`
3. `ReportExporter.php`
4. `CsvExporter.php`
5. `MarkdownExporter.php`
6. `saveReport.php`
7. `index.php`
8. `output/` – contains the generated CSV and Markdown reports.

### How to Run

Open the terminal in the main project folder and execute:

```bash
php q4-abstraction/index.php
```
### Output
===== STUDENT SCORE REPORT EXPORTER =====

===== CSV REPORT =====

"Student ID","Student Name",Course,Score
22460659,"Emmanuel Kantanko","DCIT 201",85
22460660,"John Mensah","DCIT 201",78
22460661,"Mary Owusu","DCIT 201",92
Total records: 3
Generated on 2026-12-29

===== MARKDOWN REPORT =====

# Student Lab Scores

| Student ID | Student Name | Course | Score |
| --- | --- | --- | --- |
| 22460659 | Emmanuel Kantanko | DCIT 201 | 85 |
| 22460660 | John Mensah | DCIT 201 | 78 |
| 22460661 | Mary Owusu | DCIT 201 | 92 |
Total records: 3
Generated on 2026-12-29

===== SAVING REPORTS =====
CSV file saved at: C:\Users\Kanta\OneDrive\Documents\Desktop\dcit201-Assignment2-php\q4-abstraction/output/student_scores.csv
Markdown file saved at: C:\Users\Kanta\OneDrive\Documents\Desktop\dcit201-Assignment2-php\q4-abstraction/output/student_scores.md

===== ABSTRACT CLASS TEST =====
ReportExporter cannot be instantiated.
Reason: Cannot instantiate abstract class ReportExporter

===== END OF TESTING =====

### Explanation of Abstraction

Abstraction allows us to define common functionality while hiding unnecessary implementation details.

In this program, abstraction is demonstrated through the Exportable interface and the ReportExporter abstract class.

### Why export() Is Final While formatHeader() and formatRow() Are Abstract

The `export()` method is final because the general export process should remain the same for every report exporter.

It performs the common steps of generating the header, processing each row and generating the footer.

The `formatHeader()` and `formatRow()` methods are abstract because different exporters need different formatting methods.

For example, CsvExporter separates values using commas, while MarkdownExporter formats the information as a Markdown table.

Declaring these methods abstract forces each child class to provide its own implementation.

### Comparison of Interface, Abstract Class and Trait

**1. Interface – Exportable**

The Exportable interface defines the methods that every exporter must implement. It requires the `export()` and `getFileExtension()` methods.

**2. Abstract Class – ReportExporter**

The ReportExporter abstract class implements the Exportable interface and provides shared functionality for all exporters.

It contains the title and date properties, uses the Timestampable trait, defines the abstract formatting methods and provides the common footer and export process.

**3. Trait – Timestampable**

The Timestampable trait provides reusable timestamp functionality through the `stamp()` method.

It returns the date in the format `Generated on [date]`.

### Testing

Three student score records were created and exported using both CsvExporter and MarkdownExporter.

The CSV report was saved as:

`output/student_scores.csv`

The Markdown report was saved as:

`output/student_scores.md`

The program also tested the ReportExporter abstract class using try-catch.

PHP rejected the attempt to instantiate it because abstract classes cannot be instantiated directly.

### Conclusion

This program demonstrates abstraction through an interface, an abstract class and a trait.

It also demonstrates code reuse, method overriding and the use of a final method to maintain a consistent export process across different report formats.