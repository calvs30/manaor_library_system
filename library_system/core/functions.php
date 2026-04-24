<?php  
function insertBorrower($pdo, $first_name, $last_name, $home_address, $contact_number) {
    $sql = "INSERT INTO borrowers (first_name, last_name, home_address, contact_number) VALUES(?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$first_name, $last_name, $home_address, $contact_number]);
}

function updateBorrower($pdo, $first_name, $last_name, $home_address, $contact_number, $borrower_id) {
    $sql = "UPDATE borrowers SET first_name = ?, last_name = ?, home_address = ?, contact_number = ? WHERE borrower_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$first_name, $last_name, $home_address, $contact_number, $borrower_id]);
}

function deleteBorrower($pdo, $borrower_id) {
    $deleteBooks = "DELETE FROM books WHERE borrower_id = ?";
    $deleteStmt = $pdo->prepare($deleteBooks);
    if ($deleteStmt->execute([$borrower_id])) {
        $sql = "DELETE FROM borrowers WHERE borrower_id = ?";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$borrower_id]);
    }
}

function getAllBorrowers($pdo) {
    $sql = "SELECT * FROM borrowers";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute()) {
        return $stmt->fetchAll();
    }
}

function getBorrowerByID($pdo, $borrower_id) {
    $sql = "SELECT * FROM borrowers WHERE borrower_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$borrower_id])) {
        return $stmt->fetch();
    }
}

function getBooksByBorrower($pdo, $borrower_id) {
    $sql = "SELECT 
                books.book_id AS book_id,
                books.book_title AS book_title,
                books.book_category AS book_category,
                books.date_borrowed AS date_borrowed,
                CONCAT(borrowers.first_name,' ',borrowers.last_name) AS borrower_name
            FROM books
            JOIN borrowers ON books.borrower_id = borrowers.borrower_id
            WHERE books.borrower_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$borrower_id])) {
        return $stmt->fetchAll();
    }
}

function insertBook($pdo, $book_title, $book_category, $borrower_id) {
    $sql = "INSERT INTO books (book_title, book_category, borrower_id) VALUES (?,?,?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$book_title, $book_category, $borrower_id]);
}

function getBookByID($pdo, $book_id) {
    $sql = "SELECT 
                books.book_id AS book_id,
                books.book_title AS book_title,
                books.book_category AS book_category,
                books.date_borrowed AS date_borrowed,
                CONCAT(borrowers.first_name,' ',borrowers.last_name) AS borrower_name
            FROM books
            JOIN borrowers ON books.borrower_id = borrowers.borrower_id
            WHERE books.book_id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$book_id])) {
        return $stmt->fetch();
    }
}

function updateBook($pdo, $book_title, $book_category, $book_id) {
    $sql = "UPDATE books SET book_title = ?, book_category = ? WHERE book_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$book_title, $book_category, $book_id]);
}

function deleteBook($pdo, $book_id) {
    $sql = "DELETE FROM books WHERE book_id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$book_id]);
}
?>