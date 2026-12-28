<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'StudyHub | Student Learning Resource Platform')</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  @include('partials.header')

  @yield('content')

  @include('partials.footer')
</body>
</html>