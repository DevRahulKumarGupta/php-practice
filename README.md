# Student Info Management System (PHP + MySQL)

A simple **PHP CRUD application** to manage student information with **inline editing, search functionality, and responsive design** using Tailwind CSS.

---

## 📁 Project Structure

student-management/
│
├─ db.php # Database connection
├─ index.php # Main page (Add/Edit/Delete/Search)
└─ README.md # Project documentation

yaml
Copy
Edit

---

## 🛠 Database Setup

1. Open **phpMyAdmin** via MAMP/XAMPP:
   - **Mac (MAMP):** `http://localhost:8888/phpMyAdmin/`  
   - **Windows (XAMPP):** `http://localhost/phpmyadmin/`

2. Create a database named:

```sql
student_db
Create a table students with the following fields:

sql
Copy
Edit
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,   -- Unique ID for each student
    name VARCHAR(100) NOT NULL,          -- Student's full name
    phone VARCHAR(20),                   -- Phone number
    address VARCHAR(255),                -- Address
    roll_no VARCHAR(20) NOT NULL,        -- Roll number (unique per student)
    semester VARCHAR(10),                -- Current semester
    course VARCHAR(50)                   -- Enrolled course
);

```
🔗 Database Connection (db.php)
Create a file db.php in the project root:
```
<?php
$host = "localhost";
$user = "root";       // Default user
$pass = "root";       // Default password for MAMP/XAMPP
$db   = "student_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
```
```
Mac (MAMP): $user = "root", $pass = "root"


Windows (XAMPP): $user = "root", $pass = ""
```
⚡ Features
Add new students (name, phone, address, roll number, semester, course)

-Inline editing of student info

-Delete student records

-Search students by name, roll number, or course

-Fully responsive layout using Tailwind CSS

🚀 How to Run
Mac (MAMP)
Place the project folder in:
```
/Applications/MAMP/htdocs/student-management
```
Start MAMP (Apache + MySQL).

Open browser:
```
http://localhost/student-management/index.php
```
Windows (XAMPP)
Place the project folder in:

makefile
```
C:\xampp\htdocs\student-management
```
Start XAMPP (Apache + MySQL).

Open browser:

```
http://localhost/student-management/index.php
```
