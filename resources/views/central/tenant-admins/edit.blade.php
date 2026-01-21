@extends('central.layouts.app')

@section('page-title', 'Editar Admin')

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('central.tenants.admins.index', $tenant) }}"
            style="color: var(--primary); text-decoration: none;">
            ← Volver a lista de admins
        </a>
    </div>

    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2 class="card-title" style="margin-bottom: 1.5rem;">Editar: {{ $admin->name }}</h2>

        <form action="{{ route('central.tenants.admins.update', [$tenant, $admin]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Nombre *</label>
                <input type="text" class="form-input" id="name" name="name" value="{{ old('name', $admin->name) }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" class="form-input" id="email" name="email" value="{{ old('email', $admin->email) }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Nueva Contraseña</label>
                <input type="password" class="form-input" id="password" name="password">
                <small style="color: var(--text-secondary); font-size: 0.75rem;">Dejar en blanco para mantener la
                    actual</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">Confirmar Contraseña</label>
                <input type="password" class="form-input" id="password_confirmation" name="password_confirmation">
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="{{ route('central.tenants.admins.index', $tenant) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection