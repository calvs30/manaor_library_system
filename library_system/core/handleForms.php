<?php 
require_once 'dbConfig.php'; 
require_once 'functions.php';

/* BORROWER HANDLERS */
if (isset($_POST['insertBorrowerBtn'])) {
    $query = insertBorrower($pdo, $_POST['firstName'], $_POST['lastName'], $_POST['homeAddress'], $_POST['contactNumber']);
    if ($query) { header("Location: ../index.php"); }
    else { echo "Registration failed"; }
}

if (isset($_POST['editBorrowerBtn'])) {
    $query = updateBorrower($pdo, $_POST['firstName'], $_POST['lastName'], $_POST['homeAddress'], $_POST['contactNumber'], $_GET['borrower_id']);
    if ($query) { header("Location: ../index.php"); }
    else { echo "Edit failed"; }
}

if (isset($_POST['deleteBorrowerBtn'])) {
    $query = deleteBorrower($pdo, $_GET['borrower_id']);
    if ($query) { header("Location: ../index.php"); }
    else { echo "Deletion failed"; }
}

/* BOOK HANDLERS */
if (isset($_POST['insertNewBookBtn'])) {
    $query = insertBook($pdo, $_POST['bookTitle'], $_POST['bookCategory'], $_GET['borrower_id']);
    if ($query) { header("Location: ../viewBooks.php?borrower_id=" . $_GET['borrower_id']); }
    else { echo "Insertion failed"; }
}

if (isset($_POST['editBookBtn'])) {
    $query = updateBook($pdo, $_POST['bookTitle'], $_POST['bookCategory'], $_GET['book_id']);
    if ($query) { header("Location: ../viewBooks.php?borrower_id=" . $_GET['borrower_id']); }
    else { echo "Update failed"; }
}

if (isset($_POST['deleteBookBtn'])) {
    $query = deleteBook($pdo, $_GET['book_id']);
    if ($query) { header("Location: ../viewBooks.php?borrower_id=" . $_GET['borrower_id']); }
    else { echo "Deletion failed"; }
}
?>