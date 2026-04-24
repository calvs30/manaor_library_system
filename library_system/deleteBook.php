<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Return Book</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<?php $getBookByID = getBookByID($pdo, $_GET['book_id']); ?>
	<h1>Are you sure this book has been returned?</h1>
	<div class="container" style="border: 2px solid #3498db; padding: 20px;">
		<h2>Book Title: <?php echo $getBookByID['book_title'] ?></h2>
		<h2>Category: <?php echo $getBookByID['book_category'] ?></h2>
		<h2>Borrower: <?php echo $getBookByID['borrower_name'] ?></h2>

		<div class="editAndDelete" style="margin-top: 20px;">
			<form action="core/handleForms.php?book_id=<?php echo $_GET['book_id']; ?>&borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
				<input type="submit" name="deleteBookBtn" value="Confirm Return" style="background-color: #3498db;">
				<a href="viewBooks.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" style="background-color: #7f8c8d; padding: 10px; color: white; border-radius: 4px; text-decoration: none;">Cancel</a>
			</form>			
		</div>	
	</div>
</body>
</html>