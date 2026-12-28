@extends('layout')

@section('title', 'Edit Course | StudyHub')

@section('content')
<main class="form-page">
  <section>
    <h2>Edit Course</h2>

    @if ($errors)
      <ul class="errors">
        @foreach ($errors as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    @endif

    <form method="post" enctype="multipart/form-data">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" value="{{ $title }}">

      <label for="level">Level</label>
      <select id="level" name="level">
        <option value="">-- Choose a level --</option>
        @foreach ($levels as $l)
          <option value="{{ $l }}" {{ $l === $level ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
      </select>

      <label for="weeks">Length (weeks)</label>
      <input type="text" id="weeks" name="weeks" value="{{ $weeks }}">

      @if ($currentImage)
        <p>Current image:</p>
        <img class="current-image" src="uploads/{{ rawurlencode($currentImage) }}"
             alt="Current image of {{ $courseTitle }}">
      @endif

      <label for="file">New image (JPG, PNG or WEBP, maximum 2 MB). Leave empty to keep the current one.</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit">Save changes</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
@endsection