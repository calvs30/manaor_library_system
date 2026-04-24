<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Books</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
	<a href="index.php" class="back-link">← Return to home</a>
    <div style="text-align: center; margin-bottom: 30px;">
        <?php $borrower = getBorrowerByID($pdo, $_GET['borrower_id']); ?>
        <h1>Books Borrowed by: <?php echo $borrower['first_name']; ?></h1>
    </div>

    <form action="core/handleForms.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
        <h2>Borrow a New Book</h2>
        <p><label>Book Title</label><input type="text" name="bookTitle" required></p>
        <p><label>Category</label><input type="text" name="bookCategory" required></p>
        <input type="submit" name="insertNewBookBtn" value="Add Book">
    </form>

    <table>
        <tr>
            <th>Book ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Date Borrowed</th>
            <th>Actions</th>
        </tr>
        <?php $books = getBooksByBorrower($pdo, $_GET['borrower_id']); ?>
        <?php foreach ($books as $row) { ?>
        <tr>
            <td><?php echo $row['book_id']; ?></td>
            <td><?php echo $row['book_title']; ?></td>
            <td><?php echo $row['book_category']; ?></td>
            <td><?php echo $row['date_borrowed']; ?></td>
            <td>
                <a href="editBook.php?book_id=<?php echo $row['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" style="color:white; text-decoration: none; display: inline-block; margin-right: 5px; padding: 6px 12px; border-radius: 4px; background-color: #e74c3c;">Edit</a>
                <a href="deleteBook.php?book_id=<?php echo $row['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" style="color:white; text-decoration: none; display: inline-block; margin-right: 5px; padding: 6px 12px; border-radius: 4px; background-color: #219150;">Return</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>