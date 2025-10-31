@extends('layouts.site')

@section('content')
  <a href="{{ route('productos.index') }}">← Volver al catálogo</a>
  <h1>{{ $product->name }}</h1>
  <p>{{ $product->description }}</p>
  <p><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
  <form method="POST" action="{{ route('carrito.add', $product) }}">
    @csrf
    <label>Cantidad
      <input type="number" name="quantity" value="1" min="1" style="margin-left:.5rem;width:80px">
    </label>
    <button class="btn" type="submit">Agregar al carrito</button>
  </form>
@endsection
