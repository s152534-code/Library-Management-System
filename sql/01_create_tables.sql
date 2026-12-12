CREATE DATABASE IF NOT EXISTS comp3700_library
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE comp3700_library;

-- These three tables come from Book, Member and gameBooks in Part 3.
CREATE TABLE books (
    book_id CHAR(5) PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    author VARCHAR(80) NOT NULL,
    category ENUM('Computing', 'Mathematics', 'Study skills') NOT NULL,
    status ENUM('Available', 'Borrowed', 'Overdue') NOT NULL DEFAULT 'Available',
    CHECK (book_id REGEXP '^BK[0-9]{3}$'),
    CHECK (CHAR_LENGTH(TRIM(title)) > 0),
    CHECK (CHAR_LENGTH(TRIM(author)) > 0)
) ENGINE=InnoDB;

CREATE TABLE members (
    member_id CHAR(5) PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    member_type ENUM('Student', 'Teacher', 'Community') NOT NULL,
    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
    active_loans INT NOT NULL DEFAULT 0,
    CHECK (member_id REGEXP '^MB[0-9]{3}$'),
    CHECK (CHAR_LENGTH(TRIM(name)) > 0),
    CHECK (active_loans BETWEEN 0 AND 20)
) ENGINE=InnoDB;

CREATE TABLE game_books (
    book_id CHAR(5) PRIMARY KEY,
    cover VARCHAR(60) NOT NULL,
    clue VARCHAR(200) NOT NULL,
    FOREIGN KEY (book_id) REFERENCES books(book_id)
) ENGINE=InnoDB;

-- The remaining tables support the forms that already existed in Part 3.
CREATE TABLE loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id CHAR(5) NOT NULL,
    member_id CHAR(5) NOT NULL,
    borrowed DATE NOT NULL,
    due DATE NOT NULL,
    returned DATE NULL,
    status ENUM('Borrowed', 'Overdue', 'Returned') NOT NULL,
    notes VARCHAR(500) NOT NULL DEFAULT '',
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    CHECK (due > borrowed),
    CHECK (returned IS NULL OR returned >= borrowed)
) ENGINE=InnoDB;

CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id CHAR(5) NOT NULL,
    name VARCHAR(80) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    frequency ENUM('Every week', 'Every month', 'Occasionally') NOT NULL,
    rating ENUM('Good', 'Average', 'Poor') NOT NULL,
    comments VARCHAR(500) NOT NULL,
    consent BOOLEAN NOT NULL,
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    CHECK (CHAR_LENGTH(TRIM(comments)) BETWEEN 20 AND 500),
    CHECK (consent = 1)
) ENGINE=InnoDB;

CREATE TABLE messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(75) NOT NULL,
    email VARCHAR(100) NOT NULL,
    topic ENUM('books', 'membership', 'feedback') NOT NULL,
    message VARCHAR(2000) NOT NULL,
    CHECK (CHAR_LENGTH(TRIM(message)) > 0)
) ENGINE=InnoDB;

CREATE TABLE accounts (
    username VARCHAR(30) PRIMARY KEY,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('member', 'librarian') NOT NULL,
    member_id CHAR(5) NOT NULL UNIQUE,
    FOREIGN KEY (member_id) REFERENCES members(member_id)
) ENGINE=InnoDB;

CREATE TABLE fee_rates (
    rate_id INT AUTO_INCREMENT PRIMARY KEY,
    member_type ENUM('Student', 'Teacher', 'Community') NOT NULL,
    active_member BOOLEAN NOT NULL,
    daily_fine DECIMAL(6,3) NOT NULL,
    maximum_fine DECIMAL(6,3) NOT NULL,
    discount_percent INT NOT NULL,
    printing_rate DECIMAL(6,3) NOT NULL,
    UNIQUE (member_type, active_member),
    CHECK (active_member IN (0, 1)),
    CHECK (daily_fine >= 0 AND maximum_fine >= 0 AND printing_rate >= 0),
    CHECK (discount_percent BETWEEN 0 AND 100)
) ENGINE=InnoDB;
