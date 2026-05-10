<?php
session_start();
if (!isset($_SESSION['user_id'])) {
	header("Location: /socialnet/signin.php");
	exit;
}
require '../includes/db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$description = trim($_POST['description']);
	$stmt = $pdo->prepare("UPDATE account SET description = ? WHERE id = ?");
	$stmt->execute([$description, $_SESSION['user_id']]);
	$message = "Profile updated!";
}

$stmt = $pdo->prepare("SELECT description FROM account WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>Settings</title></head>
<body>
	<?php include '../includes/menubar.php'; ?>
	<h1>Settings</h1>
	<?php if ($message): ?><p><?= $message ?></p><?php endif; ?>
	<form method="POST">
		<label>Profile Description:</label><br>
		<textarea name="description" rows="5" cols="40"><?= htmlspecialchars($user['description'] ?? '') ?></textarea><br><br>
		<button type="submit">Save</button>
	</form>
</body>
</html>
