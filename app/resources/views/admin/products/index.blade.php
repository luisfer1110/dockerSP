@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
      <div class="row align-items-center">
        <div class="col-6"><h5 class="mb-0">Productos</h5></div>
        <div class="col-6 text-right">
          <a class="btn btn-primary" href="{{ route('admin.products.create') }}"><i class="fa fa-plus"></i> Nuevo producto</a>
          <a class="btn btn-outline-secondary" href="{{ route('admin.products.export', request()->query()) }}"><i class="fa fa-download"></i> Exportar CSV</a>
        </div>
      </div>
    </div>
    <div class="card-body">
      <form method="GET" class="mb-3">
        <div class="form-row">
          <div class="col-md-3">
            <label for="q" class="sr-only">Buscar</label>
            <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre, slug o categoría" />
          </div>
          <div class="col-md-2">
            <input type="number" step="0.01" name="price_min" value="{{ request('price_min') }}" class="form-control" placeholder="Precio mín" />
          </div>
          <div class="col-md-2">
            <input type="number" step="0.01" name="price_max" value="{{ request('price_max') }}" class="form-control" placeholder="Precio máx" />
          </div>
          <div class="col-md-2">
            <input name="category" value="{{ request('category') }}" class="form-control" placeholder="Categoría" />
          </div>
          <div class="col-md-2">
            <select name="is_active" class="form-control">
              <option value="" {{ request('is_active')===null ? 'selected' : '' }}>-- Activo? --</option>
              <option value="1" {{ request('is_active')==='1' ? 'selected' : '' }}>Sí</option>
              <option value="0" {{ request('is_active')==='0' ? 'selected' : '' }}>No</option>
            </select>
          </div>
          <div class="col-md-1">
            <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-filter"></i> Filtrar</button>
          </div>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Nombre</th>
              <th>Slug</th>
              <th>Precio</th>
              <th>Stock</th>
              <th class="text-right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($products as $product)
              <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->slug }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock }}</td>
                <td class="text-right">
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.products.edit', $product) }}"><i class="fa fa-pencil"></i> Editar</a>
                  <form method="POST" action="{{ route('admin.products.destroy', $product) }}" style="display:inline-block;margin-left:.25rem">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('¿Estás seguro de eliminar este producto?')"><i class="fa fa-trash"></i> Eliminar</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5">No hay productos creados.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="mt-2">
        {{ $products->links() }}
      </div>
    </div>
  </div>
@endsection
