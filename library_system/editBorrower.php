<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Edit Borrower</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<a href="index.php" class="back-link">← Return to home</a>
	<?php $getBorrowerByID = getBorrowerByID($pdo, $_GET['borrower_id']); ?>
	<h1>Edit Borrower Details</h1>
	<form action="core/handleForms.php?borrower_id=<?php echo $_GET['borrower_id']; ?>" method="POST">
		<p>
			<label for="firstName">First Name</label> 
			<input type="text" name="firstName" value="<?php echo $getBorrowerByID['first_name']; ?>">
		</p>
		<p>
			<label for="lastName">Last Name</label> 
			<input type="text" name="lastName" value="<?php echo $getBorrowerByID['last_name']; ?>">
		</p>
		<p>
			<label for="homeAddress">Home Address</label> 
			<input type="text" name="homeAddress" value="<?php echo $getBorrowerByID['home_address']; ?>">
		</p>
		<p>
			<label for="contactNumber">Contact Number</label> 
			<input type="text" name="contactNumber" value="<?php echo $getBorrowerByID['contact_number']; ?>">
		</p>
		<input type="submit" name="editBorrowerBtn" value="Update Borrower">
	</form>
</body>
</html>