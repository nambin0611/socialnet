<?php
session_start();
session_destroy();
header("Location: /socialnet/signin.php");
exit;
?>
