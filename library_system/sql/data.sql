CREATE TABLE borrowers (
    borrower_id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    home_address VARCHAR(255),
    contact_number VARCHAR(20),
    date_registered TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
);

CREATE TABLE books (
    book_id INT PRIMARY KEY AUTO_INCREMENT,
    book_title VARCHAR (100),
    book_category VARCHAR(100),
    borrower_id INT, 
    date_borrowed TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);