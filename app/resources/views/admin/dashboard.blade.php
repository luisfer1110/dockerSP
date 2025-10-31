@extends('admin.layout')

@section('content')
  <div class="row" aria-label="Indicadores principales">
    <div class="col-12 col-md-6 col-lg-3 mb-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h6 class="text-muted mb-1">Ventas de hoy</h6>
              <h3 class="mb-0">$ {{ number_format($ventasHoy, 2) }}</h3>
            </div>
            <div class="text-primary"><i class="fa fa-line-chart fa-2x" aria-hidden="true"></i></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3 mb-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h6 class="text-muted mb-1">Pedidos abiertos</h6>
              <h3 class="mb-0">{{ $pedidosAbiertos }}</h3>
            </div>
            <div class="text-success"><i class="fa fa-shopping-cart fa-2x" aria-hidden="true"></i></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3 mb-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h6 class="text-muted mb-1">Cotizaciones pendientes</h6>
              <h3 class="mb-0">{{ $cotizacionesPendientes }}</h3>
            </div>
            <div class="text-warning"><i class="fa fa-file-text-o fa-2x" aria-hidden="true"></i></div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12 col-md-6 col-lg-3 mb-3">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h6 class="text-muted mb-1">Stock bajo</h6>
              <h3 class="mb-0">{{ $alertasStock }}</h3>
            </div>
            <div class="text-danger"><i class="fa fa-exclamation-triangle fa-2x" aria-hidden="true"></i></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Secciones prioritarias después de KPIs: Cotizaciones pendientes y Stock bajo -->
  <div class="row" aria-label="Secciones prioritarias">
    <div class="col-12 col-lg-6 mb-3">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0">Productos con cotización pendiente</h5>
          <span class="badge bg-warning text-dark"><i class="fa fa-file-text-o"></i> Pendientes</span>
        </div>
        <div class="card-body table-section">
          @if(isset($pendingQuoteProducts) && $pendingQuoteProducts->isNotEmpty())
            <div class="table-responsive table-scroll">
              <table class="table table-hover align-middle mb-0" aria-label="Tabla de productos con cotización pendiente">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th class="text-end">Solicitado</th>
                    <th class="text-end">Disponible</th>
                    <th class="text-end">ETA reposición</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($pendingQuoteProducts as $item)
                    <tr>
                      <td><i class="fa fa-cube text-primary"></i> {{ $item->product_label }}</td>
                      <td class="text-end"><span class="badge bg-info">{{ $item->qty_requested }}</span></td>
                      <td class="text-end">
                        @php($levelClass = $item->level === 'sin stock' ? 'bg-danger' : ($item->level === 'bajo' ? 'bg-warning text-dark' : 'bg-success'))
                        <span class="badge {{ $levelClass }}">{{ $item->stock_available }}</span>
                      </td>
                      <td class="text-end"><span class="text-muted">{{ $item->eta_days }} d</span></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted mb-0">No hay cotizaciones pendientes con detalle de productos.</p>
          @endif
        </div>
      </div>
    </div>
    <div class="col-12 col-lg-6 mb-3">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between">
          <h5 class="card-title mb-0">Artículos con stock bajo</h5>
          <span class="badge bg-danger"><i class="fa fa-exclamation-triangle"></i> Alerta</span>
        </div>
        <div class="card-body table-section">
          @if(isset($lowStockProducts) && $lowStockProducts->isNotEmpty())
            <div class="table-responsive table-scroll">
              <table class="table table-hover align-middle mb-0" aria-label="Tabla de artículos con stock bajo">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th class="text-end">Disponible</th>
                    <th class="text-end">Nivel</th>
                    <th class="text-end">ETA reposición</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($lowStockProducts as $p)
                    <tr>
                      <td><i class="fa fa-cubes text-danger"></i> {{ $p->product_label }}</td>
                      <td class="text-end"><strong>{{ $p->stock_available }}</strong></td>
                      <td class="text-end">
                        @php($badgeClass = $p->level === 'crítico' ? 'bg-danger' : 'bg-warning text-dark')
                        <span class="badge {{ $badgeClass }}">{{ ucfirst($p->level) }}</span>
                      </td>
                      <td class="text-end"><span class="text-muted">{{ $p->eta_days }} d</span></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted mb-0">No hay productos con stock bajo registrados.</p>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12 col-lg-8 mb-3">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
          <h5 class="card-title mb-0">Top productos por volumen</h5>
        </div>
        <div class="card-body">
          @if($topProductos->isEmpty())
            <p class="text-muted mb-0">No hay datos disponibles aún.</p>
          @else
            <div class="table-responsive">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th class="text-right">Unidades</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($topProductos as $p)
                    <tr>
                      <td><i class="fa fa-cube text-primary"></i> {{ $p->product_label }}</td>
                      <td class="text-right"><strong>{{ $p->qty_total }}</strong></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
    <div class="col-12 col-lg-4 mb-3">
      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0">
          <h5 class="card-title mb-0">Resumen</h5>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-muted">Ventas del mes</span>
            <span class="h5 mb-0">$ {{ number_format($ventasMes, 2) }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-muted">Cotizaciones pendientes</span>
            <span class="h5 mb-0">{{ $cotizacionesPendientes }}</span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted">Productos activos</span>
            <span class="h5 mb-0">{{ $productosActivos }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
