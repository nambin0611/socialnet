<?php
session_start();
if (!isset($_SESSION['user_id'])) {
	header("Location: /socialnet/signin.php");
	exit;
}
require '../includes/db.php';

$stmt = $pdo->prepare("SELECT username, fullname FROM account WHERE id != ?");
$stmt->execute([$_SESSION['user_id']]);
$others = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>home</title></head>
<body>
	<?php include '../includes/menubar.php'; ?>
	<h1>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?>!</h1>
	<p><strong>Username:</strong> <?= htmlspecialchars($_SESSION['username']) ?></p>
	<p><strong>Full name:</strong> <?= htmlspecialchars($_SESSION['fullname']) ?></p>
	<h2>Other Users</h2>
	<u1>
		<?php foreach ($others as $u): ?>
			<li>
				<a href="/socialnet/profile.php?owner=<?= urlencode($u['username']) ?>">
					<?= htmlspecialchars($u['fullname']) ?> (@<?= htmlspecialchars($u['username']) ?>)
				</a>
			</li>
		<?php endforeach; ?>
	</ul>

</body>
</html>
