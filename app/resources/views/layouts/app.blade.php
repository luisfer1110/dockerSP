<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'IndustriaSP' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      :root { --primary: #0b5ed7; --bg: #f7f7f9; --text: #1f2937; }
      *{box-sizing:border-box} body{margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Cantarell,'Noto Sans',sans-serif;background:var(--bg);color:var(--text)}
      header{background:white;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:10}
      .container{max-width:1024px;margin:0 auto;padding:1rem}
      .brand{font-weight:700;color:var(--primary)}
      nav a{margin-right:1rem;text-decoration:none;color:#374151}
      nav a:hover{color:var(--primary)}
      main{padding:2rem 0}
      footer{background:white;border-top:1px solid #e5e7eb;padding:1rem 0;color:#6b7280}
      .btn{display:inline-block;background:var(--primary);color:white;padding:.6rem 1rem;border-radius:.5rem;text-decoration:none}
      .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:1rem}
      .card{background:white;border:1px solid #e5e7eb;border-radius:.75rem;padding:1rem}
    </style>
  </head>
  <body>
    <header>
      <div class="container" style="display:flex;align-items:center;justify-content:space-between">
        <div class="brand">IndustriaSP</div>
        <nav>
          <a href="/">Inicio</a>
          <a href="/productos">Productos</a>
          <a href="/cotizacion">Cotización</a>
          <a href="/carrito">Carrito</a>
          
        </nav>
      </div>
    </header>
    <main class="container">
      @if(session('status'))
        <div style="background:#ecfdf5;border:1px solid #10b981;color:#065f46;padding:.75rem 1rem;border-radius:.5rem;margin-bottom:1rem">
          {{ session('status') }}
        </div>
      @endif
      @yield('content')
    </main>
    <footer>
      <div class="container">© {{ date('Y') }} IndustriaSP. Fabricación de hornos, cocinas, vitrinas y mostradores.</div>
    </footer>
  </body>
  </html>
