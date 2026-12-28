# DCIT 201 Assignment 2 (PHP)

Name: Estelle Annang
Student ID: 22433368
Repository: https://github.com/Estelle-IT/dcit201-assignment2-php-22433368-


## Question 1

### How to run
```
cd Q1_Encapsulation
php test.php
```

### Output
```
Student: Ama Mensah (12345678)
DCIT 201 added: yes
DCIT 205 added: yes
Score above 100 rejected: yes
Duplicate course rejected: yes
Bad course code rejected: yes
Average: 78.25
DCIT 201 grade: A
DCIT 205 grade: B
Missing course grade: N/A
Empty name rejected: Student name cannot be empty.
Private scores access rejected: Cannot access private property StudentRecord::$scores
Readonly student ID change rejected: Cannot modify readonly property StudentRecord::$studentId
```

### In my README
**private and readonly.** `private` limits who can access a property: only code inside the class. `readonly` limits changes: once the property is set, it cannot be changed, even inside the class.

**Why is `$studentId` public readonly and `$scores` private?** Other code may read the ID, but it must never change. `$scores` changes as courses are added, so it cannot be readonly. It is private so that every score is checked by `addScore()`.

## Question 2

### How to run
```
cd Q2_Inheritance
php test.php
```

### Output
```
Yoghurt (FD-010) - GHS 12.50 | Expires: 2025-01-10
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Wireless Earbuds (EL-020) - GHS 250.00 | Warranty: 12 months
Nova Smartphone (EL-030) - GHS 2400.00 | Warranty: 24 months | Storage: 256 GB
Yoghurt expired: yes
Rice expired: no
Phone after 10% discount: Nova Smartphone (EL-030) - GHS 2160.00 | Warranty: 24 months | Storage: 256 GB
SmartPhone is a Product: yes
SmartPhone parent class: ElectronicItem
SmartPhone is indirectly a Product: yes
```

### In my README
**Why can `SmartPhone` use `$this->name` but not `$this->sku`?** `$name` is `protected`, so subclasses can use it. `$sku` is `private` to `Product`, so subclasses must call `getSku()`.

**Error when `FoodItem` overrides `getSku()`**
```
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 32
```
`getSku()` is `final` in `Product`, so a subclass cannot override it.

## Question 3

TODO: add the code, how to run it, its output and the written answer.

## Question 4

### How to run
```
cd Q4_Abstraction
php test.php
```

### Output
```
--- CSV EXPORT ---
"Student","Student ID","Score"
"Ama Mensah","12345678","82"
"Kojo Asante","23456789","76"
"Esi Owusu","34567890","68"
Records: 3 | Generated on 2026-12-28
--- MARKDOWN EXPORT ---
# Lab Scores

| Student | Student ID | Score |
| --- | --- | --- |
| Ama Mensah | 12345678 | 82 |
| Kojo Asante | 23456789 | 76 |
| Esi Owusu | 34567890 | 68 |


---

Records: 3 | Generated on 2026-12-28
Saved CSV: Q4_Abstraction/output/lab_scores.csv
Saved Markdown: Q4_Abstraction/output/lab_scores.md
Abstract ReportExporter instantiation rejected: Cannot instantiate abstract class ReportExporter
```

### In my README
**Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?** Every report follows the same steps (header, rows, footer), so `final` stops a subclass changing them. Each format writes its header and rows differently, so each subclass must supply those methods.

**Interface, abstract class and trait.** `Exportable` states what an exporter must do, so `saveReport()` accepts any exporter. `ReportExporter` holds the shared data and export steps. `Timestampable` is a reusable method for the date stamp that other classes could also use.

## Use of AI tools
I used Gemini to understand Abstraction well to be able to create correct code
