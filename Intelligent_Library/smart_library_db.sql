CREATE DATABASE IF NOT EXISTS smart_library_db;
USE smart_library_db;

-- 1. Table ya Wanafunzi (Users)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    reg_number VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    program VARCHAR(50) NOT NULL, -- Mfano: ICT, Civil, Electrical, Business
    interests VARCHAR(255) NOT NULL, -- Mfano: Programming,Networking,Systems
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table ya Vitabu (Books)
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    target_program VARCHAR(50) NOT NULL, -- Mfano: ICT
    category_tag VARCHAR(50) NOT NULL,   -- Mfano: Programming, Networking, Systems
    cover_image VARCHAR(255) NOT NULL,   -- Jina la picha kwenye folder la uploads/
    available_copies INT DEFAULT 5
);

-- 3. Table ya Kuazima na Kurudisha (Borrowings)
CREATE TABLE borrowings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    book_id INT NOT NULL,
    borrow_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    due_date DATETIME NOT NULL,
    return_date DATETIME NULL,
    status ENUM('borrowed', 'returned', 'overdue') DEFAULT 'borrowed',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- 4. Table ya Notifications (Meseji za kumkumbusha/kumdai)
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);