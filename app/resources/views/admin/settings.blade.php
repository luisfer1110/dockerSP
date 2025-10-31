@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
      <h4 class="mb-0">Configuración del sistema</h4>
      <form method="POST" action="{{ route('admin.settings.clear') }}">
        @csrf
        <button class="btn btn-outline-secondary btn-sm" type="submit"><i class="fa fa-refresh"></i> Limpiar caché</button>
      </form>
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.settings.store') }}">
        @csrf
        <div class="form-group">
          <label>Nombre del sitio</label>
          <input class="form-control" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? '') }}" required />
        </div>
        <div class="form-group">
          <label>Email de soporte</label>
          <input type="email" class="form-control" name="support_email" value="{{ old('support_email', $settings['support_email'] ?? '') }}" required />
        </div>
        <div class="form-group">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="maintenance_mode" value="1" id="maintenance_mode" {{ old('maintenance_mode', $settings['maintenance_mode'] ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="maintenance_mode">Activar modo mantenimiento</label>
          </div>
        </div>
        <div class="text-right">
          <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar cambios</button>
        </div>
      </form>
    </div>
  </div>
@endsection
