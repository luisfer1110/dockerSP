@extends('layouts.app')

@section('title', 'Acceder')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h1 class="h4 mb-3">Iniciar sesión</h1>
                        <form method="POST" action="{{ route('login.store') }}" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="email">
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password">
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="remember" id="remember" class="form-check-input" />
                                <label for="remember" class="form-check-label">Mantener sesión iniciada</label>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-primary">Acceder</button>
                                <a href="{{ route('home') }}" class="btn btn-light">Cancelar</a>
                            </div>
                        </form>
                    </div>
                </div>
                <p class="text-muted small mt-3">Acceso restringido a personal autorizado.</p>
            </div>
        </div>
    </div>
@endsection
