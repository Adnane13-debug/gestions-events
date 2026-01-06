# Event Management Web App

A simple **Event Management web application** built with **PHP & MySQL**.  
This project is designed for **learning purposes**, while following **clean structure and best practices** appreciated by recruiters.

---

## Features

### Authentication
- User registration & login
- Secure password hashing
- Session-based authentication

### Events
- View events (public)
- **Admin only**:
  - Add events
  - Edit events
  - Delete events

### Profile
- View personal profile
- Avatar generated automatically
- Logout functionality

---

## Tech Stack

- **Frontend**: HTML, CSS, JavaScript, Bootstrap 5
- **Backend**: PHP (PDO)
- **Database**: MySQL
- **Security**:
  - Prepared statements (SQL Injection protection)
  - Password hashing
  - Role-based access (admin / user)

---

## 📂 Project Structure

```
/public
  ├── index.php
  ├── login.php
  ├── register.php
  ├── profile.php
  ├── dashboard.php
  ├── add_event.php
  ├── edit_event.php
  ├── delete_event.php
  ├── logout.php

/includes
  ├── db.php
  ├── header.php
  ├── footer.php

/database
  └── gestion_evenements.sql
```

---

## Installation

1. Install **XAMPP**
2. Start **Apache & MySQL**
3. Import the database:
   - Open phpMyAdmin
   - Create database `gestion_evenements`
   - Import `gestion_evenements.sql`
4. Place the project inside:
   ```
   xampp/htdocs/
   ```
5. Open in browser:
   ```
   http://localhost/your-project-folder
   ```

---

## Roles

- **User**: view events, manage profile
- **Admin**: full access (CRUD events)

---

## Author

**Adnane**  
Junior Full-Stack Developer  
PHP | MySQL | HTML | CSS | JavaScript | Bootstrap

---

⭐ *Feel free to fork, improve, or use this project as a learning base!*
