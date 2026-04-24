<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Library Borrowing System</h1>
    <form action="core/handleForms.php" method="POST">
        <h2>Register New Borrower</h2>
        <p><label>First Name</label><input type="text" name="firstName" required></p>
        <p><label>Last Name</label><input type="text" name="lastName" required></p>
        <p><label>Home Address</label><input type="text" name="homeAddress" required></p>
        <p><label>Contact Number</label><input type="text" name="contactNumber" required></p>
        <input type="submit" name="insertBorrowerBtn" value="Register">
    </form>

    <?php $getAllBorrowers = getAllBorrowers($pdo); ?>
    <?php foreach ($getAllBorrowers as $row) { ?>
		<div class="container">
			<div class="borrower-details">
				<h3><?php echo $row['first_name'] . " " . $row['last_name']; ?></h3>
				<p><strong>Address:</strong> <?php echo $row['home_address']; ?></p>
				<p><strong>Contact:</strong> <?php echo $row['contact_number']; ?></p>
				<p><strong>Registered:</strong> <?php echo $row['date_registered']; ?></p>
			</div>

			<div class="editAndDelete">
				<a href="viewBooks.php?borrower_id=<?php echo $row['borrower_id']; ?>" class="view-btn">View Borrowed Books</a>
				<a href="editBorrower.php?borrower_id=<?php echo $row['borrower_id']; ?>" class="edit-btn">Edit</a>
				<a href="deleteBorrower.php?borrower_id=<?php echo $row['borrower_id']; ?>" class="delete-btn">Delete</a>
			</div>
		</div>
    <?php } ?>
</body>
</html>