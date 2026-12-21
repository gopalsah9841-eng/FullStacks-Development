<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare('SELECT course_id, title, MainImage FROM Courses WHERE course_id = :id');
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM Courses WHERE course_id = :id');
        $del->execute(['id' => $id]);

       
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

$pageTitle = 'Delete Course | StudyHub';
include __DIR__ . '/header.php';
?>

  <main class="form-page">
    <section>
      <h2>Delete Course</h2>

      <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($record['title']) ?></strong>?
        Its resources and image will be deleted too.</p>

      <form method="post">
        <button type="submit" class="danger">Yes, delete</button>
        <a href="index.php">Cancel</a>
      </form>
    </section>
  </main>
