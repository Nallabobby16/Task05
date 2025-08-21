
---

## ✅ Features

- 🔐 User Registration & Login (with role-based dashboard redirection)
- 🧠 Quiz Mode (MCQs with correct/wrong feedback and explanations)
- 📚 Practice Mode (filter questions by company & difficulty)
- 👥 Admin Dashboard (view user count, manage users & questions)
- 🎨 Simple and responsive UI with pleasant background

---

## 🔧 Setup Instructions

1. 🛠️ **Requirements**
   - PHP 7+
   - MySQL
   - XAMPP or WAMP

2. 📥 **Download or Clone**
   - Extract into your XAMPP's `htdocs` folder:
     ```
     C:/xampp/htdocs/myphpproject/placement-portal/
     ```

3. 🧱 **Create Database**
   - Create a database named `placement_portal`
   - Import your `.sql` dump (manually via phpMyAdmin)

4. ⚙️ **Database Config**
   - Open `db.php` and update:
     ```php
     $conn = new mysqli('localhost', 'root', '', 'placement_portal');
     ```

5. 🚀 **Run the Application**
   - Visit in browser:  
     `http://localhost/myphpproject/placement-portal/`

---

## 👩‍💻 Admin Setup

To promote a user as admin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'example@example.com';
