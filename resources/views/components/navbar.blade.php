<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container px-4 px-lg-5">
    <a class="navbar-brand" href="#!">EYAD PMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span
        class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
        <li class="nav-item"><a class="nav-link active" aria-current="page" href="/products">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product.php">Product</a></li>
        @auth
          <li class="nav-item"><a class="nav-link" href="/products/create">Create Product</a></li>
        @endauth
        <li class="nav-item"><a class="nav-link" href="{{ route("about page") }}">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
       
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route("login") }}">Login</a></li>
        @endguest

        @auth
          <li class="nav-item">
            <form method="post" action="/auth/logout">
              <button class="nav-link">Logout</button>
            </form>
          </li>
        @endauth
      </ul>


      <form class="d-flex" action="cart.php">
        <button class="btn btn-outline-dark" type="submit">
          <i class="bi-cart-fill me-1"></i>
          Cart
          <span class="badge bg-dark text-white ms-1 rounded-pill">10</span>
        </button>
      </form>
    </div>
  </div>
</nav>
<marquee>welcome back {{ auth()->user()->name }}</marquee>