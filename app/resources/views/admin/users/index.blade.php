@extends('admin.layout')

@section('content')
  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0">
      <div class="row align-items-center">
        <div class="col-6"><h5 class="mb-0">Usuarios</h5></div>
        <div class="col-6 text-right">
          <a class="btn btn-primary" href="{{ route('admin.users.create') }}"><i class="fa fa-user-plus"></i> Nuevo usuario</a>
          <a class="btn btn-outline-secondary" href="{{ route('admin.users.export', request()->query()) }}"><i class="fa fa-download"></i> Exportar CSV</a>
        </div>
      </div>
    </div>
    <div class="card-body">
      <form method="GET" class="mb-3">
        <div class="form-row">
          <div class="col-md-4">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar por nombre o email" />
          </div>
          <div class="col-md-3">
            <select name="is_admin" class="form-control">
              <option value="" {{ request('is_admin')===null ? 'selected' : '' }}>-- Rol --</option>
              <option value="1" {{ request('is_admin')==='1' ? 'selected' : '' }}>Administrador</option>
              <option value="0" {{ request('is_admin')==='0' ? 'selected' : '' }}>Usuario</option>
            </select>
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary btn-block" type="submit"><i class="fa fa-filter"></i> Filtrar</button>
          </div>
        </div>
      </form>
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Nombre</th>
              <th>Email</th>
              <th>Rol</th>
              <th class="text-right">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
              <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                  <span class="badge {{ $user->is_admin ? 'badge-success' : 'badge-secondary' }}">
                    {{ $user->is_admin ? 'Administrador' : 'Usuario' }}
                  </span>
                </td>
                <td class="text-right">
                  <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}"><i class="fa fa-pencil"></i> Editar</a>
                  <form method="POST" action="{{ route('admin.users.destroy', $user) }}" style="display:inline-block;margin-left:.25rem">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('¿Eliminar usuario?')"><i class="fa fa-trash"></i> Eliminar</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5">No hay usuarios registrados.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="mt-2">{{ $users->links() }}</div>
    </div>
  </div>
@endsection

