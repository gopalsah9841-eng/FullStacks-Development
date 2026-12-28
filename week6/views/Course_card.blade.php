<article class="card">
  @if ($course['MainImage'])
    <img src="uploads/{{ rawurlencode($course['MainImage']) }}"
         alt="{{ $course['title'] }} course image">
  @endif
  <h3>{{ $course['title'] }}</h3>
  <span class="badge">{{ $course['level'] }}</span>
  @if ($detailed)
    <p class="meta">Length: {{ $course['length'] }}</p>
    @if ($username)
      <div class="actions">
        <a href="edit.php?id={{ (int) $course['course_id'] }}">Edit</a>
        <a href="delete.php?id={{ (int) $course['course_id'] }}">Delete</a>
      </div>
    @endif
  @endif
</article>