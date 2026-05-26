<!-- Topbar Start -->
<div class="container-fluid bg-primary px-5 d-none d-lg-block">
  <div class="row gx-0">
    <div class="col-lg-8 text-center text-lg-start mb-2 mb-lg-0">
      <div class="d-inline-flex align-items-center" style="height: 45px;">
        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="{{ asset('twitter.html') }}">
          <i class="fab fa-twitter fw-normal"></i>
        </a>
        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="{{ asset('facebookk.html') }}">
          <i class="fab fa-facebook-f fw-normal"></i>
        </a>
        <a class="btn btn-sm btn-outline-light btn-sm-square rounded-circle me-2" href="{{ asset('instagram.html') }}">
          <i class="fab fa-instagram fw-normal"></i>
        </a>
      </div>
    </div>
    <div class="col-lg-4 text-center text-lg-end">
      <div class="d-inline-flex align-items-center" style="height: 45px;">
        @if (Route::has('login'))
          @auth
            <a href="{{ url('/home') }}" class="me-3 text-light">
              <small><i class="fa fa-home me-2"></i>Home</small>
            </a>
          @else
            <a href="{{ route('login') }}" class="me-3 text-light text-decoration-none">
              <small><i class="fa fa-user me-2"></i>Login</small>
            </a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="text-light text-decoration-none">
                <small><i class="fa fa-sign-in-alt me-2"></i>Register</small>
              </a>
            @endif
          @endauth
        @endif
      </div>
    </div>
  </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid position-relative p-0">
  <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
    <a href="" class="navbar-brand p-0">
      <h1 class="m-0"><img src="../img/recurso1.png" alt="Logo"></h1>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="fa fa-bars"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCollapse">
      <div class="navbar-nav ms-auto py-0">
        <a href="/" class="nav-item nav-link active">Home</a>
      </div>

      {{-- ✅ Login/Register visible solo en mobile dentro del menú --}}
      <div class="d-lg-none border-top mt-2 pt-3 pb-2 px-2">
        @if (Route::has('login'))
          @auth
            <a href="{{ url('/home') }}" class="btn btn-primary w-100">
              <i class="fa fa-home me-2"></i>Home
            </a>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary w-100 mb-2">
              <i class="fa fa-user me-2"></i>Login
            </a>
            @if (Route::has('register'))
              <a href="{{ route('register') }}" class="btn btn-primary w-100">
                <i class="fa fa-sign-in-alt me-2"></i>Register
              </a>
            @endif
          @endauth
        @endif
      </div>

    </div>
  </nav>
</div>
<!-- Navbar End -->