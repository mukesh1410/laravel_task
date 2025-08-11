<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'LMS')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    :root { --primary: #667eea; }
    .auth-bg { min-height:100vh; display:flex; align-items:center; justify-content:center; }
    .card-rounded { border-radius:12px; box-shadow: 0 8px 30px rgba(102,126,234,0.15); }
    .form-icon { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#8a8a8a; }
    .form-floating .form-control { padding-left: 3rem; }
    .btn-gradient {
      background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
      border: none; color:#fff;
    }
    .gradient-purple { background: linear-gradient(135deg,#667eea 0%, #5a67d8 100%); }
    .gradient-pink { background: linear-gradient(135deg,#f5576c 0%, #f093fb 100%); }
    .nav-gradient { background: linear-gradient(90deg,#3b4cca,#2b3bb0); }
  </style>
</head>
<body>
  @include('partials.navbar')
  <main class="py-4">
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')
</body>
</html>
