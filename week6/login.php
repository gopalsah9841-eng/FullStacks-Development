<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/blade.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);          // new session ID after login
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    // same message for a wrong username and a wrong password
    $error = 'Incorrect username or password.';
}

echo $blade->run('login', [
    'error'    => $error,
    'username' => trim($_POST['username'] ?? ''),
]);