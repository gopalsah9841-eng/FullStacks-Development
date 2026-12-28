<?php
require_once __DIR__ . '/auth_check.php';   // logged out users are sent to login.php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/blade.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// MainImage is needed so the image file can be removed too
$stmt = $pdo->prepare('SELECT course_id, title, MainImage FROM Courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';

// Only a POST request (the button) deletes. Opening the link never deletes.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

        // The row is gone, so delete its image file as well
        if (!empty($record['MainImage'])) {
            $path = __DIR__ . '/uploads/' . basename($record['MainImage']);
            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

echo $blade->run('delete', [
    'courseTitle' => $record['title'],
    'error'       => $error,
]);