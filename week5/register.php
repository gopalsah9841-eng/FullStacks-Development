<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } elseif (mb_strlen($username) > 50) {
        $error = 'Username must be 50 characters or fewer.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters.';
    } else {
        // username already taken?
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            // store only the hash, never the plain password
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register | StudyHub';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header">
    <h1>StudyHub</h1>
    <p>Learn smarter, every day</p>
  </header>

  <nav>
    <ul>
      <li><a href="index.php#home">Home</a></li>
      <li><a href="index.php#courses">Courses</a></li>
      <li><a href="index.php#resources">Resources</a></li>
      <li><a href="index.php#media">Media</a></li>
      <li><a href="index.php#announcements">Announcements</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="logout.php">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <main class="form-page">
    <section>
      <h2>Register</h2>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <form method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">

        <label for="password">Password (at least 8 characters)</label>
        <input type="password" id="password" name="password" placeholder="Password">

        <button type="submit">Register</button>
        <a href="login.php">Already have an account? Login</a>
      </form>
    </section>
  </main>

  <footer>
    <div><h3>About</h3><p>StudyHub helps students learn.</p></div>
    <div><h3>Quick Links</h3><a href="index.php#courses">Courses</a></div>
    <div><h3>Contact</h3><p>info@studyhub.com</p></div>
  </footer>
</body>
</html>