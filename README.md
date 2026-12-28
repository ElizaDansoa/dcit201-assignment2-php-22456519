# DCIT 201 Assignment 2 – PHP

**Full Name:** Eliza Maame Yaa Dansoa Appiah

**Student ID:** 22456519

**GitHub Repository:** [Paste your public GitHub repository link here]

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

## AI Tool usage

I used ChatGPT as an AI learning assistant to understand the assignment requirements, receive guidance on writing and testing PHP code, troubleshoot errors, and understand the concepts of object-oriented programming.