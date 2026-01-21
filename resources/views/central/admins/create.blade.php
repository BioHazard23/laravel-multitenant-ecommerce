@extends('central.layouts.app')

@section('page-title', 'Nuevo Administrador Central')

@section('content')
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2 class="card-title" style="margin-bottom: 1.5rem;">Crear Administrador</h2>

        <form action="{{ route('central.admins.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Nombre *</label>
                <input type="text" class="form-input" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" class="form-input" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Contraseña *</label>
                <input type="password" class="form-input" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirmar Contraseña *</label>
                <input type="password" class="form-input" id="password_confirmation" name="password_confirmation" required>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Crear Administrador</button>
                <a href="{{ route('central.admins.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection