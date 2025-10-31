@extends('admin.layout')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-3">
    <div>
      <h1 class="h3 mb-1">Cotizaciones</h1>
      <p class="text-muted mb-0">Listado de cotizaciones</p>
    </div>
    <div>
      <a href="{{ route('admin.cotizaciones.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Nueva cotización</a>
    </div>
  </div>

  @if(session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
  @endif

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0"><h5 class="card-title mb-0">Listado</h5></div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="quotes-table" class="table table-striped table-bordered">
          <thead>
            <tr>
              <th>ID</th>
              <th>Empresa</th>
              <th>Cliente</th>
              <th>Estado</th>
              <th>Total estimado</th>
              <th>Creada</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @foreach($quotes as $q)
              <tr>
                <td>{{ $q->id }}</td>
                <td>{{ $q->company }}</td>
                <td>{{ $q->customer_name }}</td>
                <td><span class="badge badge-secondary text-uppercase">{{ $q->status }}</span></td>
                <td>{{ number_format((float)($q->total_estimate ?? 0), 2) }}</td>
                <td>{{ $q->created_at?->format('Y-m-d') }}</td>
                <td>
                  <a href="{{ route('admin.cotizaciones.edit', $q) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-pencil"></i></a>
                  <form action="{{ route('admin.cotizaciones.destroy', $q) }}" method="POST" style="display:inline-block" onsubmit="return confirm('¿Eliminar cotización?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div class="mt-2">
        {{ $quotes->links() }}
      </div>
    </div>
  </div>

  {{-- DataTables CDN (solo para esta vista) --}}
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script>
    jQuery(function($){
      if($.isFunction($.fn.DataTable)){
        $('#quotes-table').DataTable({
          pageLength: 10,
          order: [[0,'desc']],
          language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
          }
        });
      }
    });
  </script>
@endsection
