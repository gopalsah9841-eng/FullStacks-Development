@extends('layout')

@section('title', 'Login | StudyHub')

@section('content')
<main class="form-page">
  <section>
    <h2>Login</h2>

    @if ($error)
      <p class="error">{{ $error }}</p>
    @endif

    <form method="post">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Username" value="{{ $username }}">

      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Password">

      <button type="submit">Login</button>
      <a href="register.php">No account yet? Register</a>
    </form>
  </section>
</main>
@endsection