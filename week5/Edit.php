<?php
require_once __DIR__ . '/auth_check.php';   // logged out users are sent to login.php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

// Load the one record being edited (MainImage is needed for the old file)
$stmt = $pdo->prepare(
    'SELECT course_id, title, level, length, MainImage FROM Courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT level FROM Levels ORDER BY level')->fetchAll(PDO::FETCH_COLUMN);

// Start the form with the saved values ("6 weeks" -> 6)
$title  = $record['title'];
$level  = $record['level'];
$weeks  = (string) (int) $record['length'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = trim($_POST['weeks'] ?? '');

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Title is required and must be 100 characters or fewer.';
    }

    if (!in_array($level, $levels, true)) {
        $errors[] = 'Please choose a valid level.';
    }

    $weeksInt = filter_var($weeks, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 104]]);
    if ($weeksInt === false) {
        $errors[] = 'Length must be a whole number of weeks between 1 and 104.';
    }

    // ---------- Secure image upload: step 1, validate the file ----------
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // ---------- step 2, move the file with a random safe name ----------
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---------- step 3, update the database ----------
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Courses
                 SET title = :title,
                     level = :level,
                     length = :length,
                     MainImage = COALESCE(:image, MainImage)
                 WHERE course_id = :id'
            );
            $stmt->execute([
                'title'  => $title,
                'level'  => $level,
                'length' => formatDuration($weeksInt),
                'image'  => $imageFile,   // NULL keeps the current image
                'id'     => $id,
            ]);

            // A new image was saved, so remove the old file
            if ($imageFile !== null && !empty($record['MainImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['MainImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$pageTitle = 'Edit Course | StudyHub';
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
      <h2>Edit Course</h2>

      <?php if ($errors): ?>
        <ul class="errors">
          <?php foreach ($errors as $error): ?>
            <li><?= htmlspecialchars($error) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($title) ?>">

        <label for="level">Level</label>
        <select id="level" name="level">
          <option value="">-- Choose a level --</option>
          <?php foreach ($levels as $l): ?>
            <option value="<?= htmlspecialchars($l) ?>" <?= $l === $level ? 'selected' : '' ?>>
              <?= htmlspecialchars($l) ?>
            </option>
          <?php endforeach; ?>
        </select>

        <label for="weeks">Length (weeks)</label>
        <input type="text" id="weeks" name="weeks" value="<?= htmlspecialchars($weeks) ?>">

        <?php if (!empty($record['MainImage'])): ?>
          <p>Current image:</p>
          <img class="current-image" src="uploads/<?= rawurlencode($record['MainImage']) ?>"
               alt="Current image of <?= htmlspecialchars($record['title']) ?>">
        <?php endif; ?>

        <label for="file">New image (JPG, PNG or WEBP, maximum 2 MB). Leave empty to keep the current one.</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">

        <button type="submit">Save changes</button>
        <a href="index.php">Cancel</a>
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