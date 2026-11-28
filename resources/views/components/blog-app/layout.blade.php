<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>
    @yield("title") - My Blog
  </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.html">
        <i class="bi bi-journal-richtext"></i>
        @yield("header")
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
        aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link active" href="index.html">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="add_post.html"><i class="bi bi-plus-circle"></i> New Post</a>
          </li>
        </ul>
        @if (false)
          <ul class="navbar-nav">
            <li class="nav-item">
              <span class="nav-link text-white-50">
                <i class="bi bi-person-circle"></i> Admin
                <span class="badge bg-warning text-dark">admin</span>
              </span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.html"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </li>
          </ul>
        @endif

      </div>
    </div>
  </nav>

  {{ $slot }}

  <footer class="bg-dark text-white py-4 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
      <p class="mb-0">&copy; 2026 My Blog. All rights reserved.</p>
      <p class="mb-0 text-white-50">Built with PHP + procedural mysqli</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/script.js"></script>
</body>

</html>