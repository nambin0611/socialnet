<?php
session_start();
require '../includes/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = trim($_POST['username']);
	$password =  $_POST['password'];

	$stmt = $pdo->prepare("SELECT * FROM account WHERE username = ?");
	$stmt->execute([$username]);
	$user = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($user && password_verify($password, $user['password'])) {
		$_SESSION['user_id'] = $user['id'];
		$_SESSION['username'] = $user['username'];
		$_SESSION['fullname'] = $user['fullname'];
		header("Location: /socialnet/index.php");
		exit;
	} else {
		$error = "Invalid username or password.";
	}
}
?>
<!DOCTYPE html>
<html>
<head><title>Sign In</title></head>
<body>
	<h1>Sign In</h1>
	<?php if ($error): ?><p style="color:red"><?= $error ?></p><?php endif; ?>
	<form method="POST">
		<label>Username: <input type="text" name="username" required></label><br><br>
		<label>Password: <input type="password" name="password" required></label><br><br>
		<button type="submit">Sign In</button>
	</form>
</body>
</html>
