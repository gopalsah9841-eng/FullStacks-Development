<?php require __DIR__ . '/connect.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <h1> Exam Books </h1>

  <form>
  <label for="title">Title</label><br>
  <input type="text" id="title" name="title"><br>
  <label for="pages">Pages</label><br>
  <input type="number" id="pages" name="pages">
  <input type="submit" value="Submit">
</form>
<?php

$sql = "INSERT INTO exam_books (title , pages) VALUES
(?,?)";

$stmt=$pdo->prepare($sql);
 $stmt->execute(['AI', 150]);
 ?>

 <div class='card'>
   <P> title </P>
   <span>pages</span>
 </div>
</body>
</html>