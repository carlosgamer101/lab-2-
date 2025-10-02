[![Review Assignment Due Date](https://classroom.github.com/assets/deadline-readme-button-22041afd0340ce965d47ae6ef1cefeee28c7c493a6346c4f15d667ab976d596c.svg)](https://classroom.github.com/a/6d9BhGZ9)
# Design Patterns

# 🏥 PHP MVC Tutorial - Doctor Verification Web App (simple)

<img src='resources/mvc.jpg'>

## 🎯 Learning Goals

By the end of this tutorial, you will understand:
- ✅ What MVC pattern is and why we use it
- ✅ How to separate database code (Model) from display code (View)
- ✅ How to handle user actions (Controller)
- ✅ How to create a simple but professional-looking web app
- ✅ Basic design patterns that make code organized

---

## 📁 Project Structure

```
lab-2-db-basics-../
├── index.php              ← Main file (App Entry point)
├── database.php           ← Database connection
├──models
    ├── Doctor.php             ← Model (talks to database)
├──controllers  
    ├── DoctorController.php   ← Controller (handles user actions / app logic)
└── views/                 ← Views (what user sees)
    ├── list.php          ← Show all doctors
    ├── add.php           ← Add new doctor form
    └── edit.php          ← Edit doctor form
```

---

## 🏗️ MVC Pattern Explained Simply

Think of building a restaurant:

### 🍽️ **MODEL** = Kitchen (Doctor.php)
- Handles all the "cooking" (database operations)
- Gets ingredients (data) and prepares dishes (results)
- Kitchen staff don't talk to customers directly

### 👀 **VIEW** = Dining Room (views/*.php)
- What the customer sees and experiences
- Beautiful presentation of the food
- Waiters don't cook, they just serve what kitchen makes

### 🎯 **CONTROLLER** = Manager (DoctorController.php)
- Takes customer orders (user requests)
- Tells kitchen what to cook (calls Model methods)
- Tells waiters what to serve (loads appropriate View)

---

## 🔄 How Our Web App Works

```
1. User clicks "Add Doctor" button
   ↓
2. index.php gets the request
   ↓ 
3. index.php calls DoctorController->showAddForm()
   ↓
4. Controller loads the add.php view
   ↓
5. User fills form and submits
   ↓
6. Controller calls Doctor->addDoctor() 
   ↓
7. Model saves to database
   ↓
8. Controller redirects to success page
```

---

## 🎨 Design Patterns We Use

### 1. **MVC Pattern** (Main Pattern)
**What:** Separates code into Model, View, Controller
**Why:** Makes code organized and easier to maintain
**Example:** Database code stays in Model, HTML stays in Views

### 2. **Front Controller Pattern** 
**What:** All requests go through one file (index.php)
**Why:** Single point of control, easy routing
**Example:** `/index.php?action=add` vs `/index.php?action=edit`

### 3. **Active Record Pattern**
**What:** Each database table has a corresponding class
**Why:** Makes database operations feel like object operations
**Example:** `$doctor->addDoctor()` instead of writing SQL

---

## 💾 Database Design

```sql
CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,    -- Unique ID
    name VARCHAR(255) NOT NULL,           -- Doctor's full name
    reg_no VARCHAR(50) NOT NULL,          -- Registration number
    speciality VARCHAR(100),              -- Medical speciality  
    status VARCHAR(20) DEFAULT 'active'   -- Active or inactive
);
```

**Why this design:**
- Simple and easy to understand
- Only essential fields for beginners
- Applied in laravel which we'll use

---

## 🚀 CRUD Operations Made Easy

| Operation | What User Does | Controller Method | Model Method |
|-----------|----------------|-------------------|--------------|
| **Create** | Clicks "Add Doctor" → Fills form | `showAddForm()` → `addDoctor()` | `addDoctor()` |
| **Read** | Visits homepage | `showList()` | `getAllDoctors()` |
| **Update** | Clicks "Edit" → Modifies form | `showEditForm()` → `updateDoctor()` | `updateDoctor()` |
| **Delete** | Clicks "Delete" button | `deleteDoctor()` | `deleteDoctor()` |

---

## 🔒 Security Features Included (We will look at this later)

- **SQL Injection Prevention:** We use prepared statements (`?` placeholders)
- **XSS Prevention:** We use `htmlspecialchars()` to escape output
- **Input Validation:** We check required fields before saving
- **@TODO** : Read more on SQL injection & XSS attacks

---

## 🎯 Key Concepts

### 1. **Separation of Concerns**
- Database code → Model
- HTML/CSS code → View  
- Business logic → Controller
- **Why:** Easy to find and fix problems

### 2. **Don't Repeat Yourself (DRY)**
- Write database connection once, use everywhere
- Create reusable functions
- **Why:** Less code = fewer bugs

### 3. **Consistent Structure**
- All database operations in Model
- All HTML in Views
- All user actions in Controller
- **Why:** Anyone can understand your code

---

## 🛠️ Common Mistakes to Avoid

❌ **Don't mix database code with HTML _Sphaghetti code :)_**
```php
// BAD - HTML and SQL mixed together
echo "<h1>Doctors</h1>";
$result = mysql_query("SELECT * FROM doctors");
```

✅ **Do separate concerns**
```php
// GOOD - Separate files for different responsibilities
$doctors = $doctorModel->getAllDoctors();  // Model
include 'views/list.php';                   // View
```

❌ **Don't put business logic in views**
```php
// BAD - Logic in HTML file
<?php if (mysql_query("SELECT...")) { ?>
```

✅ **Do put logic in controllers**
```php
// GOOD - Logic in controller, data passed to view
$doctors = $this->doctorModel->getAllDoctors();
include 'views/list.php';
```

---

## 🎉 What You'll Accomplish

By the end of this tutorial, you'll have:
- ✅ A working doctor management system
- ✅ Understanding of MVC pattern
- ✅ Knowledge of basic design patterns
- ✅ A foundation for building larger PHP applications
- ✅ Beautiful, professional-looking interface
- ✅ Secure, well-organized code

**Most importantly:** You'll understand WHY we organize code this way, not just HOW to do it!

---

> Remember: *[👟 One Step at a Time 👟](https://youtu.be/PIE5QtkxzvM)* ! 🌟