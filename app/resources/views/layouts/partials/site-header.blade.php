<!-- Header idéntico al "Home 2" del tema Industrio -->
<header class="header header-home-two stricky" role="banner" aria-label="Encabezado Industrio Home 2">
  <nav class="navbar navbar-default header-navigation" role="navigation" aria-label="Navegación principal">
    <div class="container clearfix">
      <!-- Logo integrado en la barra de navegación -->
      <div class="navbar-brand logo-in-nav">
        <a href="{{ route('home') }}">
          <img src="{{ asset('site/industrio/img/logo2-1.png') }}" alt="Industria SP"/>
        </a>
      </div>
      
      <!-- Botón de menú lateral (móvil) -->
      <div class="navbar-header">
        <button class="side-nav-toggler side-nav-opener" aria-label="Abrir menú lateral"><i class="fa fa-bars"></i></button>
      </div>

      <!-- Navegación principal -->
      <div class="collapse navbar-collapse main-navigation mainmenu" id="main-nav-bar">
        <ul class="nav navbar-nav navigation-box">
          <li class="current">
            <a href="{{ route('home') }}">Home</a>
            <ul class="sub-menu">
              <li><a href="{{ route('home') }}">Home Page One</a></li>
              <li><a href="{{ route('home') }}">Home Page Two</a></li>
              <li><a href="{{ route('home') }}">Home Page Three</a></li>
            </ul>
          </li>
          <li><a href="{{ route('home') }}#about">About Us</a></li>
          <li><a href="{{ route('home') }}#servicios">Services</a></li>
          <li>
            <a href="{{ route('home') }}#projects">Projects</a>
          </li>
          <li>
            <a href="#">Pages</a>
            <ul class="sub-menu">
              <li><a href="#">Error 404</a></li>
              <li><a href="#">Coming Soon</a></li>
              <li><a href="{{ route('home') }}#projects">Projects</a></li>
            </ul>
          </li>
          <li>
            <a href="{{ route('blog.index') }}">Blog</a>
            <ul class="sub-menu">
              <li><a href="{{ route('blog.index') }}">Blog Classic</a></li>
              <li><a href="{{ route('blog.index') }}">Blog Details</a></li>
            </ul>
          </li>
          <li><a href="{{ route('home') }}#contacto">Contact Us</a></li>
        </ul>
      </div>

      <!-- Botón Get a Quote -->
      <div class="right-side-box">
        <a href="{{ route('home') }}#contacto" class="rqa-btn hvr-sweep-to-right"><span class="inner">Get a Quote <i class="fa fa-arrow-right"></i></span></a>
      </div>
    </div>
  </nav>
</header>

<!-- Sidebar oculto (off-canvas) idéntico al template -->
<section class="hidden-sidebar side-navigation" aria-hidden="true">
  <a href="#" class="close-button side-navigation-close-btn fa fa-times" aria-label="Cerrar"></a>
  <div class="sidebar-content">
    <div class="top-content">
      <a href="{{ route('home') }}"><img src="{{ asset('site/industrio/img/logo1-1.png') }}" alt="Industria SP"/></a>
    </div>
    <nav class="nav-menu middle-content" aria-label="Menú lateral">
      <ul class="navigation-box">
        <li class="current">
          <a href="{{ route('home') }}">Home <span class="subnav-toggler fa fa-caret-down"></span></a>
          <ul class="sub-menu">
            <li><a href="{{ route('home') }}">Home Page One</a></li>
            <li><a href="{{ route('home') }}">Home Page Two</a></li>
            <li><a href="{{ route('home') }}">Home Page Three</a></li>
          </ul>
        </li>
        <li><a href="{{ route('home') }}#about">About Us</a></li>
        <li><a href="{{ route('home') }}#servicios">Services</a></li>
        <li>
          <a href="{{ route('home') }}#projects">Projects</a>
        </li>
        <li><a href="{{ route('blog.index') }}">Blog</a></li>
        <li><a href="{{ route('home') }}#contacto">Contact</a></li>
      </ul>
    </nav>
    <div class="bottom-content">
      <div class="social">
        <a href="#" class="fab fa-facebook-f" aria-label="Facebook"></a>
        <a href="#" class="fab fa-twitter" aria-label="Twitter"></a>
        <a href="#" class="fab fa-google-plus-g" aria-label="Google Plus"></a>
        <a href="#" class="fab fa-instagram" aria-label="Instagram"></a>
        <a href="#" class="fab fa-behance" aria-label="Behance"></a>
      </div>
      <p class="copy-text">&copy; {{ date('Y') }} Industrio. <br /> made with <i class="fa fa-heart"></i> by themexriver</p>
    </div>
  </div>
</section>

<!-- Área de búsqueda (coincide con template) -->
<div class="search_area zoom-anim-dialog mfp-hide" id="test-search">
  <div class="search_box_inner">
    <div class="input-group">
      <input type="text" class="form-control" placeholder="Search for...">
      <span class="input-group-btn">
        <button class="btn btn-default" type="button"><i class="fas fa-search"></i></button>
      </span>
    </div>
  </div>
</div>
