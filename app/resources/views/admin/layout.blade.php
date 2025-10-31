<!DOCTYPE html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Panel de administración' }}</title>
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    <meta name="theme-color" content="#0f2848" />
    <!-- Bootstrap 4 + FontAwesome desde assets locales para funcionar sin conexión -->
    <link rel="stylesheet" href="{{ asset('admin_assets/_extracted/Ultra Admin HTML - Package/Bootstrap 4/Ultra admin HTML -BS4/assets/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_assets/_extracted/Ultra Admin HTML - Package/Bootstrap 4/Ultra admin HTML -BS4/assets/fonts/font-awesome/css/font-awesome.min.css') }}" />
    <!-- Animaciones opcionales -->
    <link rel="stylesheet" href="{{ asset('admin_assets/_extracted/Ultra Admin HTML - Package/Bootstrap 4/Ultra admin HTML -BS4/assets/css/animate.min.css') }}" />
    <!-- Overrides propios -->
    <link href="{{ asset('admin_assets/assets/css/admin.css') }}" rel="stylesheet" />
    <!-- Sidebar vertical -->
    <link href="{{ asset('admin_assets/assets/css/side-navbar.css') }}" rel="stylesheet" />
    <!-- Dashboard responsive improvements -->
    <link href="{{ asset('admin_assets/assets/css/dashboard-responsive.css') }}" rel="stylesheet" />
    <!-- Sidebar vertical eliminado -->
    
  </head>
  <body>
    <!-- Sidebar lateral restaurado -->
    <aside id="adminSidebar" class="sidebar" role="navigation" aria-label="Menú de administración">
      <div class="sidebar-header d-flex align-items-center justify-content-between">
        <button class="sidebar-toggle" id="sidebarToggle" aria-label="Colapsar/expandir menú" aria-expanded="true">
          <i class="fa fa-bars"></i>
        </button>
      </div>
      <ul class="sidebar-nav">
        <li class="sidebar-item {{ request()->routeIs('admin.index') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.index') }}" aria-label="Dashboard"><i class="fa fa-dashboard"></i><span class="text">Dashboard</span></a></li>
        <li class="sidebar-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.products.index') }}" aria-label="Productos"><i class="fa fa-cubes"></i><span class="text">Productos</span></a></li>
        <li class="sidebar-item {{ request()->routeIs('admin.cotizaciones.*') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.cotizaciones.index') }}" aria-label="Cotizaciones"><i class="fa fa-file-text-o"></i><span class="text">Cotizaciones</span></a></li>
        <li class="sidebar-item {{ request()->routeIs('admin.pedidos') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.pedidos') }}" aria-label="Pedidos"><i class="fa fa-shopping-cart"></i><span class="text">Pedidos</span></a></li>
        <li class="sidebar-item {{ request()->routeIs('admin.clientes') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.clientes') }}" aria-label="Clientes"><i class="fa fa-address-book"></i><span class="text">Clientes</span></a></li>
        <li class="sidebar-item {{ request()->routeIs('admin.inventario') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.inventario') }}" aria-label="Inventario"><i class="fa fa-archive"></i><span class="text">Inventario</span></a></li>
        @can('view-reports')
        <li class="sidebar-item {{ request()->routeIs('admin.reportes*') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.reportes.index') }}" aria-label="Reportes"><i class="fa fa-bar-chart"></i><span class="text">Reportes</span></a></li>
        @endcan
        @can('manage-users')
        <li class="sidebar-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.users.index') }}" aria-label="Usuarios"><i class="fa fa-users"></i><span class="text">Usuarios</span></a></li>
        @endcan
        @can('manage-settings')
        <li class="sidebar-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.settings.index') }}" aria-label="Configuración"><i class="fa fa-cogs"></i><span class="text">Configuración</span></a></li>
        @endcan
        <li class="sidebar-item {{ request()->routeIs('admin.activity') ? 'active' : '' }}"><a class="sidebar-link" href="{{ route('admin.activity') }}" aria-label="Actividad"><i class="fa fa-list"></i><span class="text">Actividad</span></a></li>
      </ul>
      <div class="sidebar-footer">
        <button type="button" class="btn btn-outline-light btn-block mb-2" onclick="window.SideBrowser && SideBrowser.toggle()" title="Navegador lateral"><i class="fa fa-window-restore"></i> <span class="text">Panel navegador</span></button>
        <form method="POST" action="{{ route('admin.logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline-light btn-block"><i class="fa fa-sign-out"></i> <span class="text">Salir</span></button>
        </form>
      </div>
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay" tabindex="-1" aria-hidden="true"></div>

    <!-- Contenedor de contenido principal -->

    <main id="main-content" role="main" class="container-fluid py-3 admin-main">
      {{-- Notificaciones del sistema --}}
      @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          <i class="fa fa-check-circle"></i> {{ session('status') }}
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <i class="fa fa-exclamation-triangle"></i> Se encontraron errores:
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
      @endif
      @yield('content')
    </main>

    {{-- Panel de navegador lateral --}}
    @include('admin.partials.side_browser')
    <button type="button" class="btn btn-primary sb-fab-toggle" onclick="window.SideBrowser && SideBrowser.toggle()" title="Panel navegador">
      <i class="fa fa-window-restore"></i>
    </button>

    <!-- Core JS (BS4, jQuery, Popper) desde assets locales -->
    <script src="{{ asset('admin_assets/_extracted/Ultra Admin HTML - Package/Bootstrap 4/Ultra admin HTML -BS4/assets/js/jquery-3.4.1.min.js') }}"></script>
    <script src="{{ asset('admin_assets/_extracted/Ultra Admin HTML - Package/Bootstrap 4/Ultra admin HTML -BS4/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('admin_assets/_extracted/Ultra Admin HTML - Package/Bootstrap 4/Ultra admin HTML -BS4/assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/admin.js') }}"></script>
    <link href="{{ asset('admin_assets/assets/css/side-browser.css') }}" rel="stylesheet" />
    <script src="{{ asset('admin_assets/assets/js/side-browser.js') }}"></script>
    <script src="{{ asset('admin_assets/assets/js/side-navbar.js') }}" defer></script>
  </body>
  </html>
