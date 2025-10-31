@extends('layouts.app')

@section('content')
  <h1 style="margin-bottom:1rem">Panel de Administración</h1>
  <p class="text-muted" style="margin-bottom:1rem">Accede a la interfaz profesional basada en el template dentro de este panel. Próximamente se convertirá completamente a Blade.</p>
  <div style="border:1px solid #e5e7eb;border-radius:.75rem">
    <iframe title="Admin UI" src="/admin/index.html" style="width:100%;height:75vh;border:0" loading="lazy"></iframe>
  </div>
@endsection
