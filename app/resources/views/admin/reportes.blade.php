@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Reportes y análisis</h4>
      <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.reportes.export', request()->query()) }}"><i class="fa fa-download"></i> Exportar CSV</a>
    </div>
    <div class="card-body">
      <form method="GET" class="mb-3">
        <div class="form-row">
          <div class="col-md-3">
            <label>Desde</label>
            <input type="date" class="form-control" name="from" value="{{ request('from', optional($filters['from'] ?? null)->format('Y-m-d')) }}" />
          </div>
          <div class="col-md-3">
            <label>Hasta</label>
            <input type="date" class="form-control" name="to" value="{{ request('to', optional($filters['to'] ?? null)->format('Y-m-d')) }}" />
          </div>
          <div class="col-md-3">
            <label>Estado de pedido</label>
            <select class="form-control" name="status">
              <option value="">-- Todos --</option>
              @foreach(['pending','paid','shipped','cancelled'] as $st)
                <option value="{{ $st }}" {{ request('status')===$st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-primary" type="submit"><i class="fa fa-filter"></i> Aplicar filtros</button>
          </div>
        </div>
      </form>

      <div class="row">
        <div class="col-md-4">
          <div class="p-3 bg-light rounded">
            <div class="text-muted">Órdenes</div>
            <div class="display-4">{{ $kpis['total_orders'] ?? 0 }}</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 bg-light rounded">
            <div class="text-muted">Ventas</div>
            <div class="display-4">${{ number_format($kpis['total_sales'] ?? 0, 2) }}</div>
          </div>
        </div>
      </div>

      <hr />
      <h5>Top productos por cantidad</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Cantidad</th>
            </tr>
          </thead>
          <tbody>
            @forelse($top as $row)
              <tr>
                <td>{{ $row->product_label }}</td>
                <td>{{ $row->qty_total }}</td>
              </tr>
            @empty
              <tr><td colspan="2">Sin datos en el rango seleccionado.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
