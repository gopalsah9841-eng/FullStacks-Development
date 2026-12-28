<?php

function formatDuration($weeks) {
  return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

function getCoursesByLevel($courses, $level) {
  return array_filter(
    $courses,
    fn($course) => $course["level"] === $level
  );
}

function getCourseSummaries($courses) {
  return array_map(
    fn($course) => $course["title"] . " (" . $course["length"] . ")",
    $courses
  );
}

function getTotalWeeks($courses) {
  return array_reduce(
    $courses,
    fn($total, $course) => $total + (int) $course["length"],
    0
  );

  
}
