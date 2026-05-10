<?php
require '../includes/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = trim($_POST['username']);
	$fullname = trim($_POST['fullname']);
	$password = password_hash($_POST['password'], PASSWORD_BCRYPT);

	try {
		$stmt = $pdo->prepare("INSERT INTO account (username, fullname, password) VALUES (?, ?, ?)");
		$stmt->execute([$username, $fullname, $password]);
		$message = "User '$username' created successfully!";
	} catch (PDOException $e) {
		$message = "Error: " . $e->getMessage();
	}
}
?>
<!DOCTYPE html>
<html>
<head><title>Admin - New User</title></head>
<body>
	<h1>Admin - Create New User</h1>
	<?php if ($message): ?><p><?= $message ?></p><?php endif; ?>
	<form method="POST">
		<label>Username: <input type="text" name="username" required></label><br><br>
		<label>Full Name: <input type="text" name="fullname" required></label><br><br>
		<label>Password: <input type="password" name="password" required></label><br><br>
		<button type="submit">Create User</button>
	</form>
</body>
</html>
