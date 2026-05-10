# MVC Blog System 🚀

**Doga Yilmaz - 65685**

## 📦 Installation Below

## 📌 Project Description

This project is a Blog System built using PHP with the MVC (Model-View-Controller) architecture.

Users can register, log in, create posts, comment on posts, and manage their content. The system includes an admin panel, search functionality, pagination, and security features such as CSRF protection.

---

## 🚀 Features

### Basic Features (3.0)
- MVC Architecture (Models, Views, Controllers)
- User Registration & Login (with password hashing)
- CRUD for Posts
- CRUD for Categories
- Public Post List & Post Detail Page
- Comment System
- Bootstrap 5 Responsive Design
- Routing System
- Protection against SQL Injection & XSS

### Advanced Features (4.0)
- User Roles (admin / user)
- Admin Panel
- Post Status (draft / published)
- Only author or admin can edit/delete posts
- Flash Messages (success/error)
- Middleware protection
- Form validation
- Clean UI with Bootstrap

### Full Features (5.0)
- Search (by title, content, author)
- Pagination (10 posts per page)
- User Profile Page
- CSRF Protection
- PHPUnit tests (2 tests)
- Responsive UI

---

## 🖼️ Screenshots

### 1. Posts Page


![Posts Page](screenshots/posts.png)

---

### 2. Create Post


![Create Post](screenshots/create.png)

---

### 3. Flash Message


![Flash Message](screenshots/flash.png)

---

### 4. Validation


![Validation](screenshots/validation.png)

---

### 5. Comments

###### 👉 Open a post (click "View") to see and add comments

![Comments](screenshots/comments.png)

---

### 6. Profile Page


![Profile](screenshots/profile.png)

---

### 7. Search Functionality


![Search](screenshots/search.png)

---

### 8. Admin Panel


![Admin Panel](screenshots/admin.png)

---

## 🛠️ Installation

1. Download or clone the project
2. Move the folder to: C:\xampp\htdocs\
3. Start XAMPP (Apache + MySQL)
4. Open phpMyAdmin: http://localhost/phpmyadmin
5. Create a database: mvc_blog_system


---

## 🧱 Database Setup

Run the following SQL queries:

### Users Table
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    email VARCHAR(100),
    password VARCHAR(255),
    role ENUM('user','admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Categories Table
```sql
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);
```
### Posts Table
```sql
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    content TEXT,
    user_id INT,
     category_id INT,
    status ENUM('draft','published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);
```

### Comments Table
```sql
CREATE TABLE comments (
     id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT,
    user_id INT,
    post_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (post_id) REFERENCES posts(id)
);
```

---

## 👤 Default Users

You can register a new user from the application.

To create an admin account, you can either:

1. Register normally and then run:

```sql
UPDATE users SET role = 'admin' WHERE id = 1;
```
2. Manually insert an admin user (with hashed password)

  **Mail:admin@admin.com**

  **Password:123456**

⚠️ Note: Password must be stored as hashed in database.

## 🔐 Security

- Password hashing using password_hash()

- Protection against SQL Injection using prepared statements (PDO)

- XSS protection using htmlspecialchars()

- CSRF protection for all forms

## 🧪 Running Tests

To run PHPUnit tests: 

```bash
C:\xampp\php\php.exe phpunit.phar tests
```

## 🎯 Usage

- Register a new account

- Login to the system

- Create, edit, and delete posts
 
- Add comments to posts

- Use search functionality to filter posts
 
- View your profile and manage your content
 
- Admin users can access the admin panel
---

## 📁 Project Structure

mvc-blog/
├── app/
│   ├── controllers/
│   ├── models/
│   ├── views/
├── config/
├── public/
├── routes/
├── screenshots/
├── tests/
└── README.md

---

## ⚡ Notes

- Uses MVC architecture
- Uses PDO prepared statements
- Responsive design with Bootstrap 5




