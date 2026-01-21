@extends('central.layouts.app')

@section('page-title', 'Agregar Admin a ' . $tenant->name)

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('central.tenants.admins.index', $tenant) }}"
            style="color: var(--primary); text-decoration: none;">
            ← Volver a lista de admins
        </a>
    </div>

    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <h2 class="card-title" style="margin-bottom: 1.5rem;">Nuevo Administrador</h2>

        <form action="{{ route('central.tenants.admins.store', $tenant) }}" method="POST">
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
                <a href="{{ route('central.tenants.admins.index', $tenant) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
@endsection