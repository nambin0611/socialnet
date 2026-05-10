<?php
session_start();
if (!isset($_SESSION['user_id'])) {
	header("Location: /socialnet/signin.php");
	exit;
}
require '../include/db.php';

$owner = isset($_GET[owner']) ? trim($GET['owner']) : $_SESSION['username'];

$stmt = $pdo->prepare("SELECTM* FROM account WHERE username = ?");
$stmt->execute([$owner]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

if (!profile) {
	die("User not found.";
}
?>
<!DOCTYPE html>
<html>
<head><title>>Profile - <?= htmlspecialchars($owner) ?><title></head>
<body>
	<?php include '../include/menubar.php'; ?>
	<h1>Profile of <?= htmlspecialchars($profile['fullname']) ?></h1>
	<p><strong>Username:</strong> <?= htmlspecialchars($profile['username']) ?></p>
	<p><strong>Full name:</strong> <?= htmlspecialchars($profile['fullname']) ?></p>
	<h2>About</h2>
	<p><?= n12br(htmlspecialchars($profile['description'] ?? "No description yet.')) ?></p>
</body>
</html>
