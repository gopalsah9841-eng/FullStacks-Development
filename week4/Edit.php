<?php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare(
    'SELECT course_id, title, level, length, MainImage FROM Courses WHERE course_id = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();
if (!$record) {
    exit('Record not found.');
}

$levels = $pdo->query('SELECT level FROM Levels ORDER BY level')->fetchAll(PDO::FETCH_COLUMN);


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


    $maxSize = 2 * 1024 * 1024; 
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

    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;
        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

  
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
                'image'  => $imageFile,   
                'id'     => $id,
            ]);

          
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

