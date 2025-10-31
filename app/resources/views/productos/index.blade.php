@extends('layouts.site')

@section('content')
  <h1>Catálogo de Productos</h1>
  <div class="grid">
    @forelse($products as $product)
      <div class="card">
        <h3>{{ $product->name }}</h3>
        <p>{{ \Illuminate\Support\Str::limit($product->description, 120) }}</p>
        <p><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
        <a class="btn" href="{{ route('productos.show', $product) }}">Ver detalles</a>
      </div>
    @empty
      <p>No hay productos disponibles aún.</p>
    @endforelse
  </div>
  <div style="margin-top:1rem">{{ $products->links() }}</div>
@endsection
