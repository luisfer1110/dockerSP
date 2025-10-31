@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0"><h5 class="mb-0">Editar Producto</h5></div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.products.update', $product) }}">
        @csrf
        @method('PUT')
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="name">Nombre</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
          </div>
          <div class="form-group col-md-6">
            <label for="slug">Slug</label>
            <input id="slug" type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}" required>
          </div>
        </div>
        <div class="form-group">
          <label for="description">Descripción</label>
          <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="form-row">
          <div class="form-group col-md-4">
            <label for="price">Precio</label>
            <input id="price" type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
          </div>
          <div class="form-group col-md-4">
            <label for="stock">Stock</label>
            <input id="stock" type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" required>
          </div>
          <div class="form-group col-md-4">
            <label for="category">Categoría</label>
            <input id="category" type="text" name="category" class="form-control" value="{{ old('category', $product->category) }}">
          </div>
        </div>
        <div class="form-group form-check">
          <input id="is_active" type="checkbox" name="is_active" value="1" class="form-check-input" {{ $product->is_active ? 'checked' : '' }}>
          <label class="form-check-label" for="is_active">Activo</label>
        </div>
        <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Actualizar</button>
      </form>
    </div>
  </div>
@endsection
