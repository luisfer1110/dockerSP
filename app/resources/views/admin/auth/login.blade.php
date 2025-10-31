@extends('admin.layout')

@section('content')
  <div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h4 class="mb-3">Acceso Administrador</h4>
          @if(session('status'))
            <div class="alert alert-info">{{ session('status') }}</div>
          @endif
          <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="form-group">
              <label for="email">Correo</label>
              <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus />
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group">
              <label for="password">Contraseña</label>
              <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required />
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="form-group form-check">
              <input type="checkbox" name="remember" id="remember" class="form-check-input" />
              <label for="remember" class="form-check-label">Recordarme</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection

