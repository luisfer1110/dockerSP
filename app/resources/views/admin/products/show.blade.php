@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
      <h4 class="mb-0">Detalle de Producto</h4>
      <div class="btn-group">
        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product) }}"><i class="fa fa-pencil"></i> Editar</a>
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.products.index') }}"><i class="fa fa-arrow-left"></i> Volver</a>
      </div>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-12 col-md-6">
          <h3 class="mb-2">{{ $product->name }}</h3>
          <p class="mb-1"><strong>Slug:</strong> {{ $product->slug }}</p>
          <p class="mb-1"><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
          <p class="mb-1"><strong>Stock:</strong> {{ $product->stock }}</p>
          <p class="mb-1"><strong>Categoría:</strong> {{ $product->category }}</p>
        </div>
        <div class="col-12 col-md-6">
          <p class="mb-1"><strong>Descripción:</strong></p>
          <p class="text-muted">{{ $product->description }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
