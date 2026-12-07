<?php
  require_once 'functions.php';
  require_once 'functions.php'; // second call is safe: no "function already defined" error

  // Task 2: one array, each course is its own array with the same keys
  $featuredCourses = [
    [
      "title"       => "Web Development",
      "description" => "Learn HTML, CSS and JavaScript from scratch.",
      "image"       => "images/html.png",
      "alt"         => "HTML code on a screen",
      "rating"      => 4.2,
      "category"    => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title"       => "Python Programming",
      "description" => "Start coding with Python.",
      "image"       => "images/python.png",
      "alt"         => "Python programming logo",
      "rating"      => 4.7,
      "category"    => ["Level" => "Beginner", "Length" => "8 weeks"]
    ],
    [
      "title"       => "Data Science",
      "description" => "Explore data and insights.",
      "image"       => "images/Data science.png",
      "alt"         => "Machine learning and deep learning diagram",
      "rating"      => 4.9,
      "category"    => ["Level" => "Intermediate", "Length" => "10 weeks"]
    ]
  ];

  // Task 3 + 4: use the functions from functions.php
  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks      = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyHub | Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="header">
    <h1>StudyHub</h1>
    <p>Learn smarter, every day</p>
  </header>

  <nav>
    <ul>
      <li><a href="#home">Home</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#announcements">Announcements</a></li>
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
        <div class="card-grid">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span class="badge"><?= $course["category"]["Level"] ?></span>
              <p class="rating">Rating: <?= $course["rating"] ?> / 5</p>
              <a href="#">View Course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Task 3.1: array_filter via getCoursesByLevel() -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span class="badge"><?= $course["category"]["Level"] ?></span>
              <a href="#">View Course</a>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- Task 3.2: array_map via getCourseSummaries() -->
      <!-- Task 3.3: array_reduce via getTotalWeeks() -->
      <section id="glance">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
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
    <div><h3>Quick Links</h3><a href="#courses">Courses</a></div>
    <div><h3>Contact</h3><p>info@studyhub.com</p></div>
  </footer>
</body>
</html>
