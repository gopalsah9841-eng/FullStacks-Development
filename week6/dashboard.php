<a href="logout.php">Logout</a>
<?php
require 'auth_check.php';
?>
<h1>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>
<a href="logout.php">Logout</a>
	