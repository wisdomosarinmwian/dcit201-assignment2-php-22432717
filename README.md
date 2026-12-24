# DCIT 201 Assignment 2 - Object-Oriented Programming in PHP

## Student Information
- **Full Name:** Wisdom Ewean Osarinmwian
- **Student ID:** 22432717
- **GitHub Repository:** https://github.com/wisdomosarinmwian/dcit201-assignment2-php-22432717

---

## How to Run Each Question

### Question 1: Encapsulation (Student Academic Record)
```bash
cd q1-encapsulation
php index.php
```

### Question 2: Inheritance (Campus Shop Products)
```bash
cd q2-inheritance
php index.php
```

### Question 3: Polymorphism (Checkout Payment Methods)
```bash
cd q3-polymorphism
php index.php
```

### Question 4: Abstraction (Report Exporters)
```bash
cd q4-abstraction
php index.php
```

---

## Output of Each Question

### Question 1 Output
```
=== STUDENT ACADEMIC RECORD TEST ===

Created student record for: Wisdom Ewean Osarinmwian
Student ID: 22432717

Test 1: Adding valid scores
Adding DCIT 201 with score 85: SUCCESS
Adding DCIT 203 with score 78: SUCCESS
Adding MATH 223 with score 92: SUCCESS
Adding STAT 221 with score 67: SUCCESS

Test 2: Adding score above 100
Adding DCIT 205 with score 105: FAILED

Test 3: Adding duplicate course
Adding DCIT 201 again with score 90: FAILED

Test 4: Badly formatted course codes
Adding dcit 207 (lowercase): FAILED
Adding DCIT207 (no space): FAILED
Adding DC 201 (too few letters): FAILED

Test 5: Course information
Total courses: 4
Average score: 80.5

Test 6: Grade calculation
DCIT 201 (85): Grade A
DCIT 203 (78): Grade B+
MATH 223 (92): Grade A
STAT 221 (67): Grade C+
DCIT 205 (not added): Grade N/A

Test 7: Attempting to set empty name
Caught exception: Name cannot be empty

Test 8: Attempting to access private $scores property
Caught error: Cannot access private property

Test 9: Attempting to modify readonly $studentId
Caught error: Cannot modify readonly property

Test 10: Creating student with invalid ID
Caught exception: Student ID must be exactly 8 digits

=== FINAL SUMMARY ===
Student: Wisdom Ewean Osarinmwian (22432717)
Courses: 4
Average: 80.5
```

### Question 2 Output
```
=== CAMPUS SHOP PRODUCTS TEST ===

=== PRODUCT SUMMARIES ===
1. Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2024-12-31
2. Fresh Milk 1L (FD-002) - GHS 15.50 | Expires: 2023-11-20
3. Bluetooth Speaker (EL-101) - GHS 250.00 | Warranty: 12 months
4. Samsung Galaxy A54 (PH-501) - GHS 2500.00 | Warranty: 24 months | Storage: 128GB

=== EXPIRY CHECK (Today: 2024-12-20) ===
Jasmine Rice: FRESH
Fresh Milk: EXPIRED

=== DISCOUNT APPLICATION ===
Phone original price: GHS 2,500.00
Applying 10% discount...
Phone new price: GHS 2,250.00
Updated summary: Samsung Galaxy A54 (PH-501) - GHS 2250.00 | Warranty: 24 months | Storage: 128GB

=== INHERITANCE VERIFICATION ===
SmartPhone instanceof Product: TRUE
SmartPhone instanceof ElectronicItem: TRUE
SmartPhone instanceof SmartPhone: TRUE
SmartPhone instanceof FoodItem: FALSE

Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
Parent class of FoodItem: Product
Parent class of Product: None

=== PROPERTY ACCESS TEST ===
SmartPhone can access $name (protected): Samsung Galaxy A54 (PH-501) - GHS 2250.00 | Warranty: 24 months | Storage: 128GB
Attempting to access $sku (private to Product):
Cannot directly access $sku - it's private to Product class
Must use getSku() method: PH-501
```

### Question 3 Output
```
=== CHECKOUT PAYMENT METHODS TEST ===

Processing payments for GHS 200:
=======================================================================

Payment 1:
Payment Method: Mobile Money (MTN - 0244567890)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment 2:
Payment Method: Mobile Money (Telecel - 0201234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment 3:
Payment Method: Card ending in 9012
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment 4:
Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment 5:
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

=======================================================================
Total fees collected: GHS 12.50

=== VALIDATION TEST ===
Attempting to create Mobile Money with invalid phone number:
✓ Caught exception: Phone number must be 10 digits starting with 0
✓ Caught exception: Phone number must be 10 digits starting with 0

=== POLYMORPHISM DEMONSTRATION ===
The checkout() function works with any PaymentMethod implementation
without knowing the specific type. Each object provides its own
getName() and getFee() behavior through polymorphism.
```

### Question 4 Output
```
=== REPORT EXPORTERS TEST ===

=== CSV EXPORT ===
Student ID,Name,Score
22432717,Wisdom Osarinmwian,85
22111111,Kofi Mensah,92
22222222,Ama Asante,78
22333333,Kwame Boateng,88

4 record(s)
Generated on 2024-12-24 15:30:57

=== MARKDOWN EXPORT ===
# Lab Scores Report

| Student ID | Name | Score |
| --- | --- | --- | 
| 22432717 | Wisdom Osarinmwian | 85 |
| 22111111 | Kofi Mensah | 92 |
| 22222222 | Ama Asante | 78 |
| 22333333 | Kwame Boateng | 88 |

4 record(s)
Generated on 2024-12-24 15:30:57

=== SAVING REPORTS ===
CSV saved to: ../output/lab_scores.csv
Markdown saved to: ../output/lab_scores.md

✓ Both files successfully created!

=== ABSTRACTION TEST ===
Attempting to instantiate abstract ReportExporter class:
✓ Caught error: Cannot instantiate abstract class

=== INTERFACE vs ABSTRACT CLASS vs TRAIT ===
Exportable (Interface): Defines contract - what methods must exist
ReportExporter (Abstract): Provides shared implementation + template
Timestampable (Trait): Reusable functionality injected into classes
```

---

## Answers to README Questions

### Question 1: Encapsulation

**Explain the difference between private and readonly, and why $studentId is public and readonly while $scores is private.**

**Difference between `private` and `readonly`:**
- **`private`**: Controls visibility/access. A private property can only be accessed from within the same class. It can be modified multiple times within the class.
- **`readonly`**: Controls mutability. A readonly property can only be set once (during initialization in the constructor) and cannot be changed afterward, regardless of where you try to change it.

**Why `$studentId` is public and readonly:**
- **Public**: The student ID needs to be accessible from outside the class for display and reference purposes. Making it public allows external code to read it.
- **Readonly**: Once a student record is created, the student ID should never change. The readonly modifier ensures immutability - even the class itself cannot modify it after construction.

**Why `$scores` is private:**
- Scores must be completely encapsulated to maintain data integrity. Making `$scores` private ensures that:
  - Scores can only be added through the `addScore()` method, which validates course codes and score ranges
  - Direct modification is prevented (can't set invalid scores, can't bypass duplicate checking)
  - The array structure is hidden from external code
  - Only controlled access is provided through getter methods

The combination protects both immutability (readonly) and controlled modification (private with validation methods).

---

### Question 2: Inheritance

**Why SmartPhone can use `$this->name` but not `$this->sku`?**

SmartPhone can access `$this->name` because `$name` is declared as `protected` in the Product class. The `protected` visibility modifier allows:
- The class itself (Product) to access it
- All subclasses (FoodItem, ElectronicItem, SmartPhone) to access it
- External code CANNOT access it

However, SmartPhone cannot access `$this->sku` because `$sku` is declared as `private` in the Product class. The `private` visibility modifier means:
- ONLY the Product class itself can access it
- Subclasses CANNOT access it directly
- Must use the public `getSku()` method instead

This design protects the SKU from being modified by subclasses while still allowing the product name to be used in customized summaries.

**Attempting to override getSku() in FoodItem:**

If we try to add this to FoodItem:
```php
public function getSku(): string {
    return "FOOD-" . parent::getSku();
}
```

**Compiler Error:**
```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php
```

**Explanation:**
The error occurs because `getSku()` is declared as `final` in the Product class. The `final` keyword prevents any subclass from overriding the method. This ensures that:
- The SKU retrieval behavior remains consistent across all product types
- Subclasses cannot change how the SKU is accessed
- The integrity of the product identification system is maintained

The `final` keyword is a design decision that locks down critical functionality that should not vary between product types.

---

### Question 3: Polymorphism

**How checkout() gives a different result for each object although its code never changes:**

The `checkout()` function achieves different results through **runtime polymorphism** (also called dynamic dispatch):

1. **Interface Contract**: The `checkout()` function accepts any object that implements the `PaymentMethod` interface. This means it only knows that the object has `getName()` and `getFee()` methods - it doesn't know or care which specific class it is.

2. **Dynamic Method Dispatch**: When `checkout()` calls `$method->getName()` and `$method->getFee($amount)`, PHP determines at runtime which class the object actually belongs to and calls that class's implementation:
   - If it's a MobileMoney object, it calls MobileMoney::getName() and MobileMoney::getFee()
   - If it's a CardPayment object, it calls CardPayment::getName() and CardPayment::getFee()
   - Each class provides its own unique implementation

3. **Same Interface, Different Behavior**: The function's code stays the same because it relies on the interface contract. The actual behavior varies because each payment method class implements the interface methods differently:
   - MobileMoney returns "Mobile Money (MTN - 0244567890)" and calculates 1% fee
   - CardPayment returns "Card ending in 9012" and calculates 2.5% fee
   - CashPayment returns "Cash" and returns 0 fee
   - BankTransfer returns "Bank Transfer (GCB Bank)" and returns flat GHS 3.50 fee

**To support a new payment type (e.g., Gift Voucher):**

**What you WOULD need to add:**
1. Create a new class `GiftVoucherPayment` that implements `PaymentMethod`
2. Implement the `getName()` method (e.g., return "Gift Voucher - {$voucherCode}")
3. Implement the `getFee()` method (e.g., return 0.0 for no fee)
4. Add any voucher-specific properties (voucher code, balance, etc.)
5. Add validation in the constructor (e.g., validate voucher code format)

**What you would NOT need to change:**
1. The `checkout()` function - it already works with any PaymentMethod
2. The `PaymentMethod` interface - the contract is complete
3. Any existing payment classes (MobileMoney, CardPayment, etc.)
4. The test code loop that processes payments - it would automatically work with the new type

This demonstrates the **Open/Closed Principle**: the system is open for extension (adding new payment methods) but closed for modification (existing code doesn't change).

---

### Question 4: Abstraction

**Why export() is final while formatHeader() and formatRow() are abstract:**

**`export()` is final because:**
- It defines the **template algorithm** - the overall structure of how a report is generated (header → rows → footer)
- This algorithm should be the same for all exporters to ensure consistency
- Making it `final` prevents subclasses from changing this fundamental workflow
- It calls the abstract methods, ensuring the template is followed while allowing customization

**`formatHeader()` and `formatRow()` are abstract because:**
- They represent the **variable parts** of the algorithm - how specific formats are rendered
- Each exporter (CSV, Markdown) needs to implement these differently
- Making them `abstract` forces subclasses to provide their own implementations
- The parent class doesn't know how to format for specific formats, only the structure

This is an implementation of the **Template Method Pattern**: the abstract class defines the skeleton algorithm (`export()`) while deferring specific steps to subclasses (`formatHeader()`, `formatRow()`).

**Comparing the roles of Interface, Abstract Class, and Trait:**

**Interface (`Exportable`):**
- **Role**: Defines a **contract** - what methods must exist
- **Purpose**: Guarantees that any exporter can be used interchangeably
- **Contains**: Only method signatures (no implementation)
- **Relationship**: "can-do" relationship - "An exporter CAN-DO exporting"
- **Usage**: Type-hinting in `saveReport()` - accepts any Exportable

**Abstract Class (`ReportExporter`):**
- **Role**: Provides **shared implementation** and **template structure**
- **Purpose**: Reduces code duplication by implementing common behavior
- **Contains**: 
  - Concrete methods with full implementation (`export()`, `formatFooter()`)
  - Abstract methods that subclasses must implement (`formatHeader()`, `formatRow()`)
  - Shared state (`$title`, `$date`)
- **Relationship**: "is-a" relationship - "CsvExporter IS-A ReportExporter"
- **Usage**: Base class that provides structure and reusable code

**Trait (`Timestampable`):**
- **Role**: Provides **reusable functionality** that can be injected into multiple classes
- **Purpose**: Shares code across unrelated classes without using inheritance
- **Contains**: Concrete methods (`stamp()`) that can be used in any class
- **Relationship**: "has-a-behavior" relationship - "ReportExporter HAS-A-BEHAVIOR of timestamping"
- **Usage**: Code reuse mechanism that avoids multiple inheritance problems

**How they work together:**
1. The **Interface** says "these methods must exist" (contract)
2. The **Abstract Class** says "here's how some of them work, you implement the rest" (template + partial implementation)
3. The **Trait** says "here's some useful functionality you can include" (reusable behavior)

This combination allows for:
- Flexible contracts (interface)
- Reduced duplication (abstract class)
- Cross-hierarchy code sharing (trait)
- Strong typing and polymorphism (interface + abstract class)

---

## AI Tool Usage Statement

**AI tools used:** Yes, I used AI assistance (Kiro AI) for the following purposes:

1. **Understanding PHP 8+ features**: Consulted about constructor property promotion, readonly properties, backed enums, and match expressions
2. **Code structure guidance**: Received suggestions on proper OOP design patterns (Template Method, Strategy Pattern)
3. **Error handling**: Asked for best practices in PHP exception handling and validation
4. **Testing strategies**: Got ideas on comprehensive test cases covering both success and failure scenarios
5. **Documentation**: Asked for help in writing clear explanations for the README questions

However, all code was written and tested by me, and I understand every line of the implementation. I can explain the logic, design decisions, and answer questions about any part of the code.

---

## Repository Structure
```
dcit201-assignment2-php-22432717/
├── README.md
├── output/
│   ├── lab_scores.csv
│   └── lab_scores.md
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
└── q4-abstraction/
    ├── Exportable.php
    ├── Timestampable.php
    ├── ReportExporter.php
    ├── CsvExporter.php
    ├── MarkdownExporter.php
    └── index.php
```

---

## Notes

- All programs run successfully with PHP 8.0+
- Each file starts with `declare(strict_types=1);` as required
- All class, method, and parameter names match the specification
- Each file includes a comment header with name, student ID, and question number
- All test programs demonstrate both successful and failing cases
- The output folder contains the generated CSV and Markdown files
- All code follows PHP best practices and PSR-12 coding standards
