@extends('layout')

@section('title', 'StudyHub | Student Learning Resource Platform')

@section('content')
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
        <input type="search" name="q" placeholder="Search courses" value="{{ $search }}">
        <select name="filter">
          <option value="">All levels</option>
          @foreach ($levels as $l)
            <option value="{{ $l }}" {{ $l === $filter ? 'selected' : '' }}>{{ $l }}</option>
          @endforeach
        </select>
        <button type="submit">Search</button>
        <a href="index.php#courses">Reset</a>
      </form>

      <p class="meta">
        {{ $totalRecords }} {{ $totalRecords === 1 ? 'course' : 'courses' }} found
        (page {{ $page }} of {{ $totalPages }})
      </p>

      <div class="card-grid">
        @forelse ($rows as $course)
          @include('partials.course-card', ['course' => $course, 'detailed' => true])
        @empty
          <p class="empty-message">No courses match your search.</p>
        @endforelse
      </div>

      @if ($pagination)
        <div class="pagination">
          @foreach ($pagination as $link)
            <a href="{{ $link['url'] }}" class="{{ $link['current'] ? 'current' : '' }}">{{ $link['number'] }}</a>
          @endforeach
        </div>
      @endif
    </section>

    <section id="beginner">
      <h2>Beginner Courses</h2>
      <div class="card-grid">
        @forelse ($beginnerCourses as $course)
          @include('partials.course-card', ['course' => $course, 'detailed' => false])
        @empty
          <p class="empty-message">No beginner courses yet.</p>
        @endforelse
      </div>
    </section>

    <section id="glance">
      <h2>Course at a Glance</h2>
      <ul>
        @foreach ($courseSummaries as $summary)
          <li>{{ $summary }}</li>
        @endforeach
      </ul>
      <p class="total">Total study time: {{ $totalStudyTime }}</p>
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
@endsection