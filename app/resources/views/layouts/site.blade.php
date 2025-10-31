<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Industria SP')</title>
  <!-- Se removieron estilos externos para cumplir con la solicitud de eliminar diseño visual -->
  @stack('styles')
</head>
<body class="js-body">

  <div class="site-wrapper theme-light-blue">
    @include('layouts.partials.site-header')

    <main id="contenido" class="site-content" role="main">
      <div class="container">
        @yield('content')
      </div>
    </main>

    @include('layouts.partials.site-footer')
  </div>

  <!-- Se removieron scripts visuales del tema -->
  @stack('scripts')
  <!-- Se removieron pruebas visuales dependientes de librerías de UI -->
</body>
</html>
