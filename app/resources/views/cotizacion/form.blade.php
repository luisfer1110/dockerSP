@extends('layouts.site')

@section('content')
  <h1>Solicitar Cotización</h1>
  <form method="POST" action="{{ route('cotizacion.store') }}" style="display:grid;gap:1rem;max-width:600px">
    @csrf
    <label>Nombre
      <input type="text" name="customer_name" required>
    </label>
    <label>Email
      <input type="email" name="customer_email" required>
    </label>
    <label>Teléfono
      <input type="text" name="customer_phone">
    </label>
    <label>Empresa
      <input type="text" name="company">
    </label>
    <label>Detalles de requerimientos
      <textarea name="notes" rows="5" placeholder="Describe los equipos (hornos, cocinas, vitrinas, mostradores) y cantidades"></textarea>
    </label>
    <button class="btn" type="submit">Enviar solicitud</button>
  </form>
@endsection
