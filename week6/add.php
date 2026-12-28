<?php
require_once __DIR__ . '/auth_check.php';   // logged out users are sent to login.php
require __DIR__ . '/connect.php';
require_once __DIR__ . '/blade.php';
require_once __DIR__ . '/functions.php';

// Allowed levels come from the Levels table (related-record check)
$levels = $pdo->query('SELECT level FROM Levels ORDER BY level')->fetchAll(PDO::FETCH_COLUMN);

$errors = [];
$title  = '';
$level  = '';
$weeks  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $level = $_POST['level'] ?? '';
    $weeks = trim($_POST['weeks'] ?? '');

    // title column is VARCHAR(100)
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
    //  Secure image upload: step 1, validate the file 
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
            // Check the REAL file type, not the name the user gave it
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
                'INSERT INTO Courses (title, level, length, MainImage)
                 VALUES (:title, :level, :length, :image)'
            );
            $stmt->execute([
                'title'  => $title,
                'level'  => $level,
                'length' => formatDuration($weeksInt),   // saved as "6 weeks"
                'image'  => $imageFile,                  
            ]);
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

echo $blade->run('add', [
    'errors' => $errors,
    'title'  => $title,
    'level'  => $level,
    'weeks'  => $weeks,
    'levels' => $levels,
]);