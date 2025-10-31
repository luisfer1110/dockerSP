@extends('layouts.site')

@section('title', 'Inicio')

@push('styles')
  <!-- Estilos del tema Industrio (Home 2) -->
  <link rel="stylesheet" href="{{ asset('site/industrio/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/plugins/fontawesome-5/css/fontawesome.min.css') }}">
  <!-- Iconos de marcas usados en el carrusel de logos -->
  <link rel="stylesheet" href="{{ asset('site/industrio/plugins/bands-icon/style.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/plugins/industrio-icon/style.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/animate.min.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/hover-min.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/bootstrap-select.min.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/magnific-popup.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/owl.carousel.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('site/industrio/css/responsive.css') }}">
  <style>
    /* Smooth scrolling con 300ms ease-in-out */
    html {
      scroll-behavior: smooth;
      -webkit-overflow-scrolling: touch;
    }
    
    * {
      scroll-behavior: inherit;
    }
    
    /* Override para scroll instantáneo cuando se usa JavaScript */
    html.smooth-scroll {
      scroll-behavior: smooth;
    }
    
    /* Smooth scrolling con JavaScript para mejor control */
    @media (prefers-reduced-motion: no-preference) {
      html {
        scroll-behavior: smooth;
      }
    }
    
    /* Ajustes menores para integrar el header/footer existentes */
    .site-header .navigation-bar, .site-footer { z-index: 999; }
    
    /* Asegurar que no haya márgenes en el body/html */
    body, html {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      width: 100%;
    }
    
    /* Asegurar que el site-wrapper no tenga márgenes */
    .site-wrapper {
      margin: 0;
      padding: 0;
      width: 100%;
      overflow-x: hidden;
    }
    
    /* Asegurar que site-content no tenga padding que afecte el fullscreen */
    .site-content {
      margin: 0;
      padding: 0;
      width: 100%;
      position: relative;
    }
    
    /* El contenedor interno no debe limitar el slider */
    .site-content > .container {
      padding: 0 !important;
      margin: 0 !important;
      max-width: 100% !important;
      width: 100% !important;
    }
    
    /* Fullscreen slider - 100% sin márgenes, escapando del contenedor */
    .slider-home-two { 
      margin: 0;
      padding: 0;
      position: relative;
      width: 100vw;
      height: 100vh;
      overflow: hidden;
      left: 0;
      right: 0;
      margin-left: calc(-50vw + 50%);
      margin-right: calc(-50vw + 50%);
    }
    
    /* Fullscreen slider con imágenes manteniendo relación de aspecto */
    #minimal-bootstrap-carousel.slider-home-two {
      width: 100vw;
      height: 100vh;
      position: relative;
      margin: 0;
      padding: 0;
      left: 0;
      right: 0;
      max-width: 100%;
    }
    
    #minimal-bootstrap-carousel.slider-home-two .carousel-inner {
      width: 100%;
      height: 100vh;
      position: relative;
    }
    
    #minimal-bootstrap-carousel.slider-home-two .item {
      width: 100%;
      height: 100vh;
      position: absolute;
      top: 0;
      left: 0;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    /* Asegurar que las imágenes cubran completamente sin distorsión */
    #minimal-bootstrap-carousel.slider-home-two .item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: inherit;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      transform: scale(1.1);
      z-index: 0;
    }
    
    /* Preloader para imágenes */
    .image-preloader {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #fff;
      z-index: 99999;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 1;
      visibility: visible;
      transition: opacity 0.5s ease, visibility 0.5s ease;
    }
    
    .image-preloader.hidden {
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }
    
    .preloader-spinner {
      width: 60px;
      height: 60px;
      border: 4px solid #f3f3f3;
      border-top: 4px solid #fe5a0e;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    
    /* Ocultar slider hasta que las imágenes estén cargadas */
    #minimal-bootstrap-carousel.slider-home-two.loading {
      opacity: 0;
      transition: opacity 0.5s ease;
    }
    
    #minimal-bootstrap-carousel.slider-home-two.loaded {
      opacity: 1;
    }
    
    /* Permitir secciones full-width dentro del layout del sitio */
    .site-content > .container { max-width: 100%; padding: 0; }
    .service-style-three .container, .sec-pad .container { padding-left: 15px; padding-right: 15px; }

    /* Efecto de navegación que comienza abajo y va subiendo según haces scroll */
    .header.header-home-two {
      position: fixed !important;
      bottom: 0 !important;
      left: 0;
      right: 0;
      width: 100%;
      z-index: 9999 !important;
      transition: transform 0.4s ease-out, bottom 0.4s ease-out, top 0.4s ease-out, box-shadow 0.4s ease;
      transform: translateY(0);
      will-change: transform;
    }

    /* El header se mueve hacia arriba progresivamente según el scroll */
    .header.header-home-two.header-moved-top {
      bottom: auto !important;
      top: 0 !important;
      transform: translateY(0);
      box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.15);
    }

    /* Cuando el header se mueve arriba, también aplicar el estilo stricky */
    .header.header-home-two.header-moved-top.stricky-fixed {
      position: fixed !important;
      top: 0 !important;
    }

    /* Logo ya no está en el slider, está en la barra de navegación */

    /* Contenedor del slider fullscreen */
    .slider-home-two .carousel-caption {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      width: 100%;
      height: 100vh;
      padding: 0;
      z-index: 5;
      margin: 0;
    }
    
    .slider-home-two .carousel-caption .container {
      width: 100%;
      height: 100%;
      padding-left: 15px;
      padding-right: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0;
      max-width: 100%;
    }
    
    .slider-home-two .carousel-caption .box {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      height: 100%;
      min-height: 100vh;
    }
    
    .slider-home-two .carousel-caption .content {
      text-align: center;
      position: relative;
      z-index: 10;
      max-width: 1200px;
      padding: 20px;
    }
    
    /* Flechas del carrusel fullscreen */
    .slider-home-two .left.carousel-control, 
    .slider-home-two .right.carousel-control {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 72px;
      height: 72px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.25);
      z-index: 10;
      margin: 0;
      left: 0;
      right: 0;
    }
    
    .slider-home-two .left.carousel-control {
      left: 20px;
      right: auto;
    }
    
    .slider-home-two .right.carousel-control {
      right: 20px;
      left: auto;
    }
    
    .slider-home-two .left.carousel-control i, 
    .slider-home-two .right.carousel-control i {
      line-height: 72px;
    }
    
    .custom-navigation { 
      bottom: 25px;
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
    }
    
    /* Logo en la barra de navegación */
    .header-navigation .logo-in-nav {
      float: left;
      padding: 0;
      margin: 0;
      height: auto;
      line-height: 1;
    }
    
    .header-navigation .logo-in-nav img {
      height: 50px;
      width: auto;
      display: block;
      transition: all 0.3s ease;
    }
    
    .header-navigation .logo-in-nav:hover img {
      transform: scale(1.05);
    }
    
    /* Ajustar padding del container para el logo */
    .header-navigation .container {
      display: flex;
      align-items: center;
      padding-left: 45px;
      padding-right: 15px;
    }
    
    .header-navigation .navbar-brand.logo-in-nav {
      margin-right: 40px;
      flex-shrink: 0;
    }
    
    @media (max-width: 991px) {
      .header-navigation .logo-in-nav img {
        height: 45px;
      }
      .header-navigation .container {
        padding-left: 20px;
      }
      .slider-home-two .left.carousel-control,
      .slider-home-two .right.carousel-control {
        width: 60px;
        height: 60px;
      }
      .slider-home-two .left.carousel-control {
        left: 15px;
      }
      .slider-home-two .right.carousel-control {
        right: 15px;
      }
    }
    
    @media (max-width: 767px) {
      .header-navigation .logo-in-nav img {
        height: 40px;
      }
      .header-navigation .container {
        padding-left: 15px;
      }
      .slider-home-two .left.carousel-control,
      .slider-home-two .right.carousel-control {
        width: 50px;
        height: 50px;
      }
      .slider-home-two .left.carousel-control i,
      .slider-home-two .right.carousel-control i {
        line-height: 50px;
        font-size: 18px;
      }
    }
    /* Uniformidad de tarjetas de servicios: imágenes y contenidos centrados */
    .service-style-three .single-service-style-three .img-box img { width: 100%; height: auto; display: block; }
    .service-style-three .text-box .inner { display: flex; flex-direction: column; align-items: center; justify-content: center; }

    /* Asegurar fullscreen en todas las resoluciones */
    @media (max-width: 991px) {
      #minimal-bootstrap-carousel.slider-home-two,
      #minimal-bootstrap-carousel.slider-home-two .carousel-inner,
      #minimal-bootstrap-carousel.slider-home-two .item,
      .slider-home-two .carousel-caption .box {
        height: 100vh;
        min-height: 100vh;
      }
    }
    
    @media (max-width: 767px) {
      #minimal-bootstrap-carousel.slider-home-two,
      #minimal-bootstrap-carousel.slider-home-two .carousel-inner,
      #minimal-bootstrap-carousel.slider-home-two .item,
      .slider-home-two .carousel-caption .box {
        height: 100vh;
        min-height: 100vh;
      }
    }
  </style>
@endpush

@section('content')
  <!-- Preloader para imágenes -->
  <div class="image-preloader" id="imagePreloader">
    <div class="preloader-spinner"></div>
  </div>

  <!-- Hero (slider) basado en Home 2 -->
  <div id="minimal-bootstrap-carousel" class="carousel slide carousel-fade slider-home-one slider-home-two loading" data-ride="carousel" aria-label="Carrusel principal">
    <div class="carousel-inner" role="listbox">
      <div class="item active slide-1" style="background-image: url({{ asset('site/industrio/img/banner-2-1.jpg') }}); background-position:center center;">
        <div class="carousel-caption">
          <div class="container">
            <div class="box valign-middle">
              <div class="content text-center">
                <h2 data-animation="animated fadeInUp">We will provide the best <span>Industrial</span> service</h2>
                <a href="#" class="banner-btn hvr-sweep-to-right" data-animation="animated fadeInDown">Learn more <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="item slide-2" style="background-image: url({{ asset('site/industrio/img/banner-2-2.jpg') }}); background-position:center center;">
        <div class="carousel-caption">
          <div class="container">
            <div class="box valign-middle">
              <div class="content text-center">
                <h2 data-animation="animated fadeInUp">We will provide the best <span>Industrial</span> service</h2>
                <p data-animation="animated fadeInDown">We are the best  guarenteed company to serve you. We are dedicated to help you any time.</p>
                <a href="#" class="banner-btn hvr-sweep-to-right" data-animation="animated fadeInDown">Learn more <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="item slide-3" style="background-image: url({{ asset('site/industrio/img/banner-2-3.jpg') }}); background-position:center center;">
        <div class="carousel-caption">
          <div class="container">
            <div class="box valign-middle">
              <div class="content text-right">
                <h2 data-animation="animated fadeInUp">We will provide the best <span>Industrial</span> service</h2>
                <p data-animation="animated fadeInDown">We are the best  guarenteed company to serve you. We are dedicated to help you any time.</p>
                <a href="#" class="banner-btn hvr-sweep-to-right" data-animation="animated fadeInDown">Learn more <i class="fa fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <a class="left carousel-control" href="#minimal-bootstrap-carousel" role="button" data-slide="prev" aria-label="Anterior">
      <i class="fas fa-angle-left"></i><span class="sr-only">Anterior</span>
    </a>
    <a class="right carousel-control" href="#minimal-bootstrap-carousel" role="button" data-slide="next" aria-label="Siguiente">
      <i class="fas fa-angle-right"></i><span class="sr-only">Siguiente</span>
    </a>
    <ul class="carousel-indicators list-inline custom-navigation">
      <li data-target="#minimal-bootstrap-carousel" data-slide-to="0" class="active"></li>
      <li data-target="#minimal-bootstrap-carousel" data-slide-to="1"></li>
      <li data-target="#minimal-bootstrap-carousel" data-slide-to="2"></li>
    </ul>
  </div>

  <!-- Sección de características / servicios principales -->
  <section class="service-style-three sec-pad" id="servicios" aria-label="Servicios">
    <div class="container">
      <div class="sec-title text-center">
        <h3>Services we provide</h3>
        <p>You will find yourself working in a true partnership that results in an incredible <br /> experience, and an end product that is the best. </p>
      </div>
      <div class="row">
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="single-service-style-three">
            <div class="img-box">
              <img src="{{ asset('site/industrio/img/service-2-1.jpg') }}" alt="Fuel & Gas"/>
              <div class="text-box text-center">
                <div class="inner hvr-bounce-to-bottom">
                  <div class="icon-box"><i class="industrio-icon-gas-station-1"></i></div>
                  <a href="#"><h3>Fuel & Gas</h3></a>
                  <p>Sed quia non numquam eius modi tempora incidunt ut labore..</p>
                  <a href="#" class="more">Read More <i class="fa fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="single-service-style-three">
            <div class="img-box">
              <img src="{{ asset('site/industrio/img/service-2-2.jpg') }}" alt="Chemical Research"/>
              <div class="text-box text-center">
                <div class="inner hvr-bounce-to-bottom">
                  <div class="icon-box"><i class="industrio-icon-flasks"></i></div>
                  <a href="#"><h3>Chemical Research</h3></a>
                  <p>Sed quia non numquam eius modi tempora incidunt ut labore..</p>
                  <a href="#" class="more">Read More <i class="fa fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="single-service-style-three">
            <div class="img-box">
              <img src="{{ asset('site/industrio/img/service-2-3.jpg') }}" alt="Echo & Bio Power"/>
              <div class="text-box text-center">
                <div class="inner hvr-bounce-to-bottom">
                  <div class="icon-box"><i class="industrio-icon-atom"></i></div>
                  <a href="#"><h3>Echo & Bio Power</h3></a>
                  <p>Sed quia non numquam eius modi tempora incidunt ut labore..</p>
                  <a href="#" class="more">Read More <i class="fa fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Por qué elegirnos / barras de progreso y contadores (idéntico a Home 2) -->
  <section class="fact-counter-section" aria-label="¿Por qué elegirnos?">
    <div class="container">
      <div class="sec-title text-center light">
        <h3>Why choose <span>us?</span></h3>
      </div>
      <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">
          <div class="progress-box">
            <p>Manufacturing industry became a key sector of production and labour in European and North American countries during the Industrial Revolution, upsetting previous mercantile and feudal economies.</p>
            <div class="single-progress-bar">
              <div class="labeled-text">Working ability</div>
              <div class="progress-scale"><div class="inner pogress-animation slideInLeft" style="width: 70%;"></div></div>
              <div class="percent"><span class="timer" data-from="0" data-to="70" data-speed="3000" data-refresh-interval="50"></span>%</div>
            </div>
            <div class="single-progress-bar">
              <div class="labeled-text">Machine Power</div>
              <div class="progress-scale"><div class="inner pogress-animation slideInLeft" style="width: 90%;"></div></div>
              <div class="percent"><span class="timer" data-from="0" data-to="90" data-speed="3000" data-refresh-interval="50"></span>%</div>
            </div>
            <div class="single-progress-bar">
              <div class="labeled-text">Time management</div>
              <div class="progress-scale"><div class="inner pogress-animation slideInLeft" style="width: 60%;"></div></div>
              <div class="percent"><span class="timer" data-from="0" data-to="60" data-speed="3000" data-refresh-interval="50"></span>%</div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
          <div class="fact-counter row">
            <div class="divider hor"></div>
            <div class="divider ver"></div>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <div class="single-fact-counter"><div class="icon-box"><i class="industrio-icon-atom"></i></div><div class="text-box"><h3 class="counter">101</h3><p>5 Star Rating</p></div></div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <div class="single-fact-counter"><div class="icon-box"><i class="industrio-icon-team"></i></div><div class="text-box"><h3 class="counter">32</h3><p>Team Members</p></div></div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <div class="single-fact-counter"><div class="icon-box"><i class="industrio-icon-child"></i></div><div class="text-box"><h3 class="counter">90</h3><p>Happy Clients</p></div></div>
            </div>
            <div class="col-md-6 col-sm-6 col-xs-12">
              <div class="single-fact-counter"><div class="icon-box"><i class="industrio-icon-coffee-cup"></i></div><div class="text-box"><h3 class="counter">204</h3><p>Completed Job</p></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Características (idéntico a Home 2) -->
  <section class="feature-style-one overlapped-top" aria-label="Características">
    <div class="container">
      <div class="clearfix">
        <div class="col-md-4">
          <div class="single-feature-style-one">
            <div class="icon-box"><i class="industrio-icon-innovation"></i></div>
            <div class="text-box"><h3>Creative Ideas</h3><p>Sed quia non numquam eius modi tempora incidunt ut labore.</p></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="single-feature-style-one light">
            <div class="icon-box"><i class="industrio-icon-secure-shield"></i></div>
            <div class="text-box"><h3>Super Safety</h3><p>Sed quia non numquam eius modi tempora incidunt ut labore.</p></div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="single-feature-style-one light">
            <div class="icon-box"><i class="industrio-icon-support"></i></div>
            <div class="text-box"><h3>24/7 Support</h3><p>Sed quia non numquam eius modi tempora incidunt ut labore.</p></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Portafolio (idéntico a Home 2, con Masonry y Magnific Popup) -->
  <section class="portfolio-style-two full-width no-gutter sec-pad" id="projects" aria-label="Proyectos">
    <div class="container-fluid">
      <div class="sec-title text-center">
        <h3>Projects for inspirations</h3>
        <p>You will find yourself working in a true partnership that results in an incredible <br /> experience, and an end product that is the best. </p>
      </div>
      <div class="row masonary-layout filter-layout" data-filter-class="filter">
        <div class="col-md-3 col-sm-6 col-xs-12 masonary-item single-filter-item oil">
          <div class="single-portfolio-style-two"><div class="img-box"><img src="{{ asset('site/industrio/img/project-2-1.jpg') }}" alt="Project"/><div class="overlay"><div class="box"><div class="content"><span>Melbourne, AU</span><a href="#"><h3>Mechanical Works</h3></a><a href="{{ asset('site/industrio/img/project-2-1.jpg') }}" class="img-popup industrio-icon-next"></a></div></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12 masonary-item single-filter-item construction agriculture">
          <div class="single-portfolio-style-two"><div class="img-box"><img src="{{ asset('site/industrio/img/project-2-2.jpg') }}" alt="Project"/><div class="overlay"><div class="box"><div class="content"><span>Melbourne, AU</span><a href="#"><h3>Mechanical Works</h3></a><a href="{{ asset('site/industrio/img/project-2-2.jpg') }}" class="img-popup industrio-icon-next"></a></div></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12 masonary-item single-filter-item chemical">
          <div class="single-portfolio-style-two"><div class="img-box"><img src="{{ asset('site/industrio/img/project-2-3.jpg') }}" alt="Project"/><div class="overlay"><div class="box"><div class="content"><span>Melbourne, AU</span><a href="#"><h3>Mechanical Works</h3></a><a href="{{ asset('site/industrio/img/project-2-3.jpg') }}" class="img-popup industrio-icon-next"></a></div></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12 masonary-item single-filter-item chemical agriculture">
          <div class="single-portfolio-style-two"><div class="img-box"><img src="{{ asset('site/industrio/img/project-2-4.jpg') }}" alt="Project"/><div class="overlay"><div class="box"><div class="content"><span>Melbourne, AU</span><a href="#"><h3>Mechanical Works</h3></a><a href="{{ asset('site/industrio/img/project-2-4.jpg') }}" class="img-popup industrio-icon-next"></a></div></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12 masonary-item single-filter-item oil">
          <div class="single-portfolio-style-two"><div class="img-box"><img src="{{ asset('site/industrio/img/project-2-5.jpg') }}" alt="Project"/><div class="overlay"><div class="box"><div class="content"><span>Melbourne, AU</span><a href="#"><h3>Mechanical Works</h3></a><a href="{{ asset('site/industrio/img/project-2-5.jpg') }}" class="img-popup industrio-icon-next"></a></div></div></div></div></div>
        </div>
        <div class="col-md-3 col-sm-6 col-xs-12 masonary-item single-filter-item chemical">
          <div class="single-portfolio-style-two"><div class="img-box"><img src="{{ asset('site/industrio/img/project-2-6.jpg') }}" alt="Project"/><div class="overlay"><div class="box"><div class="content"><span>Melbourne, AU</span><a href="#"><h3>Mechanical Works</h3></a><a href="{{ asset('site/industrio/img/project-2-6.jpg') }}" class="img-popup industrio-icon-next"></a></div></div></div></div></div>
        </div>
      </div>
    </div>
  </section>

  @include('pagina_web.partials.testimonials')

  @include('pagina_web.partials.team')

  <!-- Blog reciente (enlaces apuntan al blog real) -->
  <section class="blog-style-one sec-pad pb0" aria-label="Blog">
    <div class="container">
      <div class="sec-title">
        <h3>Latest Blog</h3>
      </div>
      <div class="row">
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="single-blog-style-one">
            <div class="img-box"><img src="{{ asset('site/industrio/img/blog-1-1.jpg') }}" alt="Blog"/></div>
            <div class="meta-info">
              <a href="#" class="date-box">24th August 2019</a>
              <a href="#" class="category">Business Study, Management</a>
            </div>
            <a href="{{ route('blog.index') }}"><h3>Collaboration through advanced technlogy touch base UI </h3></a>
            <p>Baseline the procedure and samepage your department. Golden goose.</p>
            <a href="{{ route('blog.index') }}" class="read-more">Read More <i class="fa fa-angle-double-right"></i></a>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="single-blog-style-one">
            <div class="img-box"><img src="{{ asset('site/industrio/img/blog-1-2.jpg') }}" alt="Blog"/></div>
            <div class="meta-info">
              <a href="#" class="date-box">24th August 2019</a>
              <a href="#" class="category">Business Study, Management</a>
            </div>
            <a href="{{ route('blog.index') }}"><h3>Lean into that problem proceduralize. Blue money this proposal is</h3></a>
            <p>In an ideal world i also believe it's important for every member to be involved.</p>
            <a href="{{ route('blog.index') }}" class="read-more">Read More <i class="fa fa-angle-double-right"></i></a>
          </div>
        </div>
        <div class="col-md-4 col-sm-6 col-xs-12">
          <div class="blog-list-sidebar">
            <div class="single-blog-list">
              <a href="#"><h3>Start it as an S corporation, unless you have to issue stock...</h3></a>
              <p>24th August 2019</p>
              <div class="cat-list"><a href="#">Business Study,</a><a href="#">Management</a></div>
            </div>
            <div class="single-blog-list">
              <a href="#"><h3>The standard answer to this is Delaware because of its wellfare</h3></a>
              <p>24th August 2019</p>
              <div class="cat-list"><a href="#">Business Study,</a><a href="#">Management</a></div>
            </div>
            <div class="single-blog-list">
              <a href="#"><h3>As much as you can reasonably afford, and in an amount to...</h3></a>
              <p>24th August 2019</p>
              <div class="cat-list"><a href="#">Business Study,</a><a href="#">Management</a></div>
            </div>
            <div class="btn-box"><a href="{{ route('blog.index') }}">Read more <i class="fa fa-arrow-right"></i></a></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  @include('pagina_web.partials.brands_carousel')

  @include('pagina_web.partials.google_map')

  @include('pagina_web.partials.contact_info')

  <!-- Contacto simple -->
  <section class="sec-pad" id="contacto" aria-label="Formulario de contacto">
    <div class="container">
      <div class="sec-title text-center">
        <h3>¿Hablamos?</h3>
      </div>
      @if(session('status'))
        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
      @endif
      <form method="POST" action="{{ route('contact.submit') }}" novalidate>
        @csrf
        <div class="row">
          <div class="col-md-4"><input class="form-control" id="nombre" name="nombre" type="text" placeholder="Nombre" required value="{{ old('nombre') }}">@error('nombre')<small class="text-danger">{{ $message }}</small>@enderror</div>
          <div class="col-md-4"><input class="form-control" id="email" name="email" type="email" placeholder="Email" required value="{{ old('email') }}">@error('email')<small class="text-danger">{{ $message }}</small>@enderror</div>
          <div class="col-md-4"><button class="btn banner-btn hvr-sweep-to-right" type="submit">Enviar <i class="fa fa-arrow-right"></i></button></div>
        </div>
        <div class="row" style="margin-top:10px">
          <div class="col-md-12"><textarea class="form-control" id="mensaje" name="mensaje" rows="4" placeholder="Mensaje" required>{{ old('mensaje') }}</textarea>@error('mensaje')<small class="text-danger">{{ $message }}</small>@enderror</div>
        </div>
      </form>
    </div>
  </section>
@endsection

@push('scripts')
  <!-- Scripts del tema Industrio (idénticos a los de Home 2) -->
  <script src="{{ asset('site/industrio/js/jquery.js') }}"></script>
  <script src="{{ asset('site/industrio/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/bootstrap-select.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/jquery.validate.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/isotope.js') }}"></script>
  <script src="{{ asset('site/industrio/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/waypoints.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/jquery.counterup.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/wow.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('site/industrio/js/jquery.appear.js') }}"></script>
  <script src="{{ asset('site/industrio/js/jquery.countTo.js') }}"></script>
  <script src="{{ asset('site/industrio/js/custom.js') }}"></script>
  <!-- Google Maps (API) y helpers del tema -->
  <script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY', 'AIzaSyDTPlX-43R1TpcQUyWjFgiSfL_BiGxslZU') }}"></script>
  <script src="{{ asset('site/industrio/js/gmaps.js') }}"></script>
  <script src="{{ asset('site/industrio/js/map-helper.js') }}"></script>
  
  <script>
    (function($) {
      'use strict';
      
      // ============================================
      // SISTEMA DE PRELOADING DE IMÁGENES
      // ============================================
      var imageUrls = [
        "{{ asset('site/industrio/img/banner-2-1.jpg') }}",
        "{{ asset('site/industrio/img/banner-2-2.jpg') }}",
        "{{ asset('site/industrio/img/banner-2-3.jpg') }}"
      ];
      
      var imagesLoaded = 0;
      var totalImages = imageUrls.length;
      var preloadTimeout = null;
      var maxPreloadTime = 8000; // 8 segundos máximo
      var preloadStarted = false;
      
      function hidePreloader() {
        $('#minimal-bootstrap-carousel').removeClass('loading').addClass('loaded');
        
        setTimeout(function() {
          $('#imagePreloader').addClass('hidden');
          setTimeout(function() {
            $('#imagePreloader').remove();
          }, 500);
        }, 300);
      }
      
      function preloadImages() {
        if (preloadStarted) return;
        preloadStarted = true;
        
        // Timeout de seguridad - ocultar preloader después de máximo tiempo
        preloadTimeout = setTimeout(function() {
          if (imagesLoaded < totalImages) {
            console.warn('Preloading timeout - mostrando contenido de todas formas');
            hidePreloader();
          }
        }, maxPreloadTime);
        
        imageUrls.forEach(function(url) {
          var img = new Image();
          img.onload = function() {
            imagesLoaded++;
            
            if (imagesLoaded === totalImages) {
              // Cancelar timeout si todas se cargaron
              if (preloadTimeout) {
                clearTimeout(preloadTimeout);
              }
              hidePreloader();
            }
          };
          img.onerror = function() {
            imagesLoaded++;
            console.warn('Error al cargar imagen: ' + url);
            // Continuar aunque haya error
            if (imagesLoaded === totalImages) {
              if (preloadTimeout) {
                clearTimeout(preloadTimeout);
              }
              hidePreloader();
            }
          };
          img.src = url;
        });
        
        // Si no hay imágenes, ocultar preloader inmediatamente
        if (totalImages === 0) {
          hidePreloader();
        }
      }
      
      // Iniciar preloading cuando el DOM esté listo
      $(document).ready(function() {
        // Empezar preloading inmediatamente
        preloadImages();
        
        // También preload de imágenes lazy en otras secciones
        var lazyImages = document.querySelectorAll('img[data-src]');
        if (lazyImages.length > 0 && 'IntersectionObserver' in window) {
          var imageObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
              if (entry.isIntersecting) {
                var img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
              }
            });
          });
          
          lazyImages.forEach(function(img) {
            imageObserver.observe(img);
          });
        }
      });
      
      // Fallback: si window.load se dispara y el preloader aún está visible
      $(window).on('load', function() {
        setTimeout(function() {
          if ($('#imagePreloader').length && !$('#imagePreloader').hasClass('hidden')) {
            console.warn('Window loaded pero preloader aún visible - ocultando');
            hidePreloader();
          }
        }, 1000);
      });
      
      // ============================================
      // SMOOTH SCROLLING CON 300MS EASE-IN-OUT
      // ============================================
      function smoothScrollTo(targetPosition, duration) {
        duration = duration || 300;
        var startPosition = window.pageYOffset || window.scrollY || document.documentElement.scrollTop;
        var distance = targetPosition - startPosition;
        var startTime = null;
        
        // Función de easing ease-in-out
        function easeInOutCubic(t) {
          return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        }
        
        function animation(currentTime) {
          if (startTime === null) startTime = currentTime;
          var timeElapsed = currentTime - startTime;
          var progress = Math.min(timeElapsed / duration, 1);
          
          var ease = easeInOutCubic(progress);
          var currentPosition = startPosition + distance * ease;
          
          window.scrollTo(0, currentPosition);
          
          if (timeElapsed < duration) {
            requestAnimationFrame(animation);
          }
        }
        
        requestAnimationFrame(animation);
      }
      
      // Aplicar smooth scrolling a todos los enlaces de anclaje
      $(document).on('click', 'a[href^="#"]', function(e) {
        var href = this.getAttribute('href');
        if (href === '#' || href === '') return;
        
        var target = $(href);
        if (target.length && href !== '#') {
          e.preventDefault();
          var headerOffset = $('.header.header-home-two').outerHeight() || 0;
          var headerIsFixed = $('.header.header-home-two').hasClass('header-moved-top');
          
          // Si el header está arriba, considerar su altura
          var offset = headerIsFixed ? headerOffset : 0;
          var targetPosition = target.offset().top - offset;
          
          // Usar smooth scroll personalizado con 300ms
          smoothScrollTo(targetPosition, 300);
        }
      });
      
      // ============================================
      // CONTROL DEL HEADER Y LOGO
      // ============================================
      // Variable para controlar si el header está arriba
      var headerIsAtTop = false;
      
      // Función para mover el header desde abajo hacia arriba al hacer scroll
      // El header va subiendo progresivamente según bajas
      function handleHeaderScroll() {
        var $header = $('.header.header-home-two');
        var scrollTop = $(window).scrollTop();
        var windowHeight = $(window).height();
        var sliderHeight = $('#minimal-bootstrap-carousel').outerHeight() || windowHeight;
        
        // Calcular el punto de transición (cuando has scrolleado 30% del slider)
        var triggerPoint = sliderHeight * 0.3;
        
        // Si el scroll supera el punto de transición, mover el header arriba
        if (scrollTop > triggerPoint) {
          if (!headerIsAtTop) {
            headerIsAtTop = true;
            $header.addClass('header-moved-top stricky-fixed');
            
            // Una vez arriba, agregar la clase stricky para que el sistema del tema funcione
            setTimeout(function() {
              $header.addClass('stricky');
            }, 400); // Después de la transición CSS
          }
        } else {
          if (headerIsAtTop) {
            headerIsAtTop = false;
            $header.removeClass('header-moved-top stricky-fixed stricky slideIn slideInDown animated');
          }
        }
      }
      
      // Ejecutar al cargar la página (después de que todos los scripts del tema se hayan cargado)
      $(window).on('load', function() {
        // Pequeño delay para asegurar que los scripts del tema ya se ejecutaron
        setTimeout(function() {
          var $header = $('.header.header-home-two');
          
          // Remover cualquier clase sticky que pueda estar aplicada por el tema
          $header.removeClass('stricky-fixed stricky header-moved-top slideIn slideInDown animated');
          
          // Inicializar estado
          headerIsAtTop = false;
          
          // Verificar posición inicial
          handleHeaderScroll();
        }, 100);
      });
      
      // También ejecutar en document ready como respaldo
      $(document).ready(function() {
        setTimeout(function() {
          if (!headerIsAtTop) {
            handleHeaderScroll();
          }
        }, 300);
      });
      
      // Ejecutar al hacer scroll (con throttling para mejor rendimiento)
      var ticking = false;
      $(window).on('scroll', function() {
        if (!ticking) {
          window.requestAnimationFrame(function() {
            handleHeaderScroll();
            ticking = false;
          });
          ticking = true;
        }
      });
      
      // También ejecutar al redimensionar la ventana
      $(window).on('resize', function() {
        handleHeaderScroll();
      });
      
    })(jQuery);
  </script>
@endpush
