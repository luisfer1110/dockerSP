@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0"><h5 class="mb-0">Nuevo usuario</h5></div>
    <div class="card-body">
      <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Nombre</label>
            <input class="form-control" name="name" value="{{ old('name') }}" required />
          </div>
          <div class="form-group col-md-6">
            <label>Email</label>
            <input type="email" class="form-control" name="email" value="{{ old('email') }}" required />
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Contraseña</label>
            <input type="password" class="form-control" name="password" required />
          </div>
          <div class="form-group col-md-6">
            <label>Confirmar contraseña</label>
            <input type="password" class="form-control" name="password_confirmation" required />
          </div>
        </div>
        <div class="form-group">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_admin" value="1" id="is_admin">
            <label class="form-check-label" for="is_admin">Conceder rol de administrador</label>
          </div>
        </div>
        <div class="text-right">
          <a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Cancelar</a>
          <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
        </div>
      </form>
    </div>
  </div>
@endsection

