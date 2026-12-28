<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/functions.php';

// ---------- 1. Read what the visitor typed in the URL ----------
$search  = trim($_GET['q'] ?? '');                      // ?q=python
$filter  = trim($_GET['filter'] ?? '');                 // ?filter=Beginner
$page    = max(1, (int) ($_GET['page'] ?? 1));          // ?page=2
$perPage = 3;   // small so you can see pagination with a few courses (change to 10 later)

// ---------- 2. Build the WHERE part ----------
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c';

// ---------- 3. Count matching rows, then work out the pages ----------
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

// ---------- 4. Get only the rows for this page ----------
$sql = 'SELECT c.course_id, c.title, c.level, c.length, c.MainImage'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// ---------- 5. Data for the filter dropdown and the summary sections ----------
$levels = $pdo->query('SELECT level FROM Levels ORDER BY level')->fetchAll(PDO::FETCH_COLUMN);

// The glance list and total must cover ALL courses, not just this page
$allCourses      = $pdo->query('SELECT course_id, title, level, length, MainImage FROM Courses ORDER BY course_id DESC')->fetchAll();
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

$pageTitle = 'StudyHub | Student Learning Resource Platform';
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

  <div class="layout">
    <main>
      <section id="home" class="hero">
        <h2>Welcome to <span>StudyHub</span></h2>
        <p>Free courses, study guides and multimedia resources for students.</p>
        <a href="#courses" class="btn">Explore Courses</a>
      </section>

      <section id="courses">
        <h2>Popular Courses</h2>

        <form method="get" action="index.php#courses" class="search-form">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="filter">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?= htmlspecialchars($l) ?>" <?= $l === $filter ? 'selected' : '' ?>>
                <?= htmlspecialchars($l) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#courses">Reset</a>
        </form>

        <p class="meta">
          <?= $totalRecords ?> course<?= $totalRecords === 1 ? '' : 's' ?> found
          (page <?= $page ?> of <?= $totalPages ?>)
        </p>

        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="card-grid">
          <?php foreach ($rows as $course): ?>
            <article class="card">
              <?php if (!empty($course['MainImage'])): ?>
                <img src="uploads/<?= rawurlencode($course['MainImage']) ?>"
                     alt="<?= htmlspecialchars($course['title']) ?> course image">
              <?php endif; ?>
              <h3><?= htmlspecialchars($course['title']) ?></h3>
              <span class="badge"><?= htmlspecialchars($course['level']) ?></span>
              <p class="meta">Length: <?= htmlspecialchars($course['length']) ?></p>
              <?php if (isset($_SESSION['user_id'])): ?>
                <div class="actions">
                  <a href="edit.php?id=<?= (int) $course['course_id'] ?>">Edit</a>
                  <a href="delete.php?id=<?= (int) $course['course_id'] ?>">Delete</a>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++):
                // keep the search and filter in every page link
                $linkParams = ['page' => $i];
                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }
                $url = 'index.php?' . http_build_query($linkParams) . '#courses';
            ?>
              <a href="<?= htmlspecialchars($url) ?>"
                 class="<?= $i === $page ? 'current' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <?php if (!$beginnerCourses): ?>
          <p>No records found.</p>
        <?php endif; ?>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <?php if (!empty($course['MainImage'])): ?>
                <img src="uploads/<?= rawurlencode($course['MainImage']) ?>"
                     alt="<?= htmlspecialchars($course['title']) ?> course image">
              <?php endif; ?>
              <h3><?= htmlspecialchars($course['title']) ?></h3>
              <span class="badge"><?= htmlspecialchars($course['level']) ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <ul>
          <li><a href="#">Exam preparation guide</a></li>
          <li><a href="#">Free programming tutorials</a></li>
        </ul>
      </section>

      <section id="media">
        <h2>Media Library</h2>
        <figure>
          <img src="images/study.jpg" alt="Desk with notebook and coffee">
          <figcaption>Figure 1: A good study space improves focus.</figcaption>
        </figure>
        <video controls width="100%">
          <source src="video/intro.mp4" type="video/mp4">
          Your browser does not support video.
        </video>
        <audio controls>
          <source src="audio/podcast.mp3" type="audio/mpeg">
          Your browser does not support audio.
        </audio>
      </section>
    </main>

    <aside id="announcements">
      <h2>Announcements</h2>
      <ul>
        <li>New Python course starts Monday</li>
        <li>Library open till 8 PM</li>
      </ul>
      <h3>Deadlines</h3>
      <ul>
        <li>Assignment 1: Friday</li>
      </ul>
    </aside>
  </div>

  <footer>
    <div><h3>About</h3><p>StudyHub helps students learn.</p></div>
    <div><h3>Quick Links</h3><a href="index.php#courses">Courses</a></div>
    <div><h3>Contact</h3><p>info@studyhub.com</p></div>
  </footer>
</body>
</html>