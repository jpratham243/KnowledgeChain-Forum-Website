# 🗂️ KnowledgeChain Forum Web App

A PHP-based forum-style web application where users can view categories, post comments, and interact with content. It uses a MySQL database to store categories, users, and comments, and includes session-based login functionality.

---

## 🚀 Features

- View all categories with title, description, creator, and timestamp.
- Navigate to individual category pages.
- Logged-in users can post comments on categories.
- Comments are displayed with user info and timestamp.
- Basic session-based authentication.
- Responsive design using custom CSS and Remix Icon.
- Dynamic comment posting with form reset.
- Unique ID generation for categories and comments.
- Modular structure with reusable components (e.g., `navbar.php`).
- Timestamp tracking for all user interactions.
- SQL schema included for easy database setup.
- Clean and readable UI with placeholder images.
- Error handling for unauthenticated comment attempts.

---

## 🛠️ Technologies Used

- **PHP** – Server-side scripting
- **MySQL** – Database management
- **HTML/CSS** – Frontend structure and styling
- **Remix Icon** – Icon library
- **JavaScript** – Form reset functionality

---

## ⚙️ Setup Instructions

1. Clone or download the project files.
2. Create a MySQL database named `forum`.
3. Import the SQL schema using phpMyAdmin or MySQL CLI:
   - Use the provided SQL dump file (`forum.sql`).
4. Update `config.php` with your database credentials.
5. Place the project in your web server directory (e.g., `htdocs` for XAMPP).
6. Start your server and access the app via `localhost`.

---

## 🧪 Database Schema Overview

### `user` Table

| Column   | Type         | Description       |
| -------- | ------------ | ----------------- |
| sno      | INT (PK)     | Auto-increment ID |
| user_id  | INT (UNIQUE) | User identifier   |
| username | VARCHAR(255) | Username          |
| email    | VARCHAR(255) | Email address     |
| password | VARCHAR(255) | Hashed password   |
| time     | DATE         | Registration date |

### `categories` Table

| Column              | Type         | Description           |
| ------------------- | ------------ | --------------------- |
| srno                | INT (PK)     | Auto-increment ID     |
| category_id         | INT (UNIQUE) | Category identifier   |
| category_title      | VARCHAR(255) | Title of the category |
| category_desc       | VARCHAR(255) | Description           |
| category_created_by | INT          | User ID of creator    |
| time                | TIMESTAMP    | Creation time         |

### `comment` Table

| Column      | Type      | Description          |
| ----------- | --------- | -------------------- |
| srno        | INT (PK)  | Auto-increment ID    |
| comment_id  | INT       | Comment identifier   |
| comment_by  | INT       | User ID of commenter |
| comment     | TEXT      | Comment content      |
| category_id | INT       | Related category ID  |
| time        | TIMESTAMP | Time of comment      |

---

## 🔐 Authentication

- Users must be logged in to post comments.
- Session variables used:
  - `$_SESSION['login']`
  - `$_SESSION['username']`
  - `$_SESSION['user_id']`

---

## 📌 Notes

- Ensure `navbar.php` and `logo4 (1).png` are present in the root directory.
- Comments are cleared from the input field after submission using JavaScript.
- Error messages are shown if users try to comment without logging in.
- You can expand this project by adding:
  - User registration and login pages
  - Admin panel for managing categories and comments
  - Like/dislike system for comments
  - Pagination for categories and comments

---

# 🗂️ Folder Structure

<pre >
KnowledgeChain/ 
├── config.php # Database connection settings 
├── navbar.php # Navigation bar included on all pages 
├── forum.php # Homepage showing all categories 
├── category.php # Category detail and comment section 
├── style4.css # Custom styles 
├── logo4 (1).png # Default image for posts and users 
├── README.md # Project documentation 
├── forum.sql # SQL dump to create database and tables 
└── images/ 
    └── logo4 (1).png # Centralized image storage </pre>

---

# UI of KnowlegeChain

## **Home Page:**

![Home Page](https://github.com/jpratham243/KnowledgeChain-Forum-Website/blob/main/img/ss/Screenshot_1-8-2025_131341_localhost.jpeg?raw=true)

## **Category Page:**

![Category Page](https://github.com/jpratham243/KnowledgeChain-Forum-Website/blob/main/img/ss/Screenshot_1-8-2025_131430_localhost.jpeg?raw=true)

## 👤 Author

Created by Pratham Jain. Contributions and suggestions are welcome!
