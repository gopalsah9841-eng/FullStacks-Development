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
    @if ($username)
      <li><a href="add.php">Add Course</a></li>
      <li class="nav-user">Hello, {{ $username }}</li>
      <li><a href="logout.php">Logout</a></li>
    @else
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
    @endif
  </ul>
</nav>