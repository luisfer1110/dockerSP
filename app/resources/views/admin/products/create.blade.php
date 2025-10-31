@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0"><h5 class="mb-0">Crear Producto</h5></div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="name">Nombre</label>
            <input id="name" type="text" name="name" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label for="slug">Slug</label>
            <input id="slug" type="text" name="slug" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label for="description">Descripción</label>
          <textarea id="description" name="description" class="form-control" rows="4"></textarea>
        </div>
        <div class="form-row">
          <div class="form-group col-md-4">
            <label for="price">Precio</label>
            <input id="price" type="number" step="0.01" name="price" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label for="stock">Stock</label>
            <input id="stock" type="number" name="stock" value="0" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label for="category">Categoría</label>
            <input id="category" type="text" name="category" class="form-control">
          </div>
        </div>
        <div class="form-group form-check">
          <input id="is_active" type="checkbox" name="is_active" value="1" class="form-check-input" checked>
          <label class="form-check-label" for="is_active">Activo</label>
        </div>
        <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
      </form>
    </div>
  </div>
@endsection
