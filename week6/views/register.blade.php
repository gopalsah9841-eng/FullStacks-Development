@extends('layout')

@section('title', 'Delete Course | StudyHub')

@section('content')
<main class="form-page">
  <section>
    <h2>Delete Course</h2>

    @if ($error)
      <p class="error">{{ $error }}</p>
    @endif

    <p>Are you sure you want to delete <strong>{{ $courseTitle }}</strong>?
      Its resources and image will be deleted too.</p>

    <form method="post">
      <button type="submit" class="danger">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
@endsection