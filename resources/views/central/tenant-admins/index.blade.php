@extends('central.layouts.app')

@section('page-title', 'Administradores de ' . $tenant->name)

@section('content')
    <div style="margin-bottom: 1rem;">
        <a href="{{ route('central.tenants.show', $tenant) }}" style="color: var(--primary); text-decoration: none;">
            ← Volver al tenant
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Administradores del Tenant</h2>
            <a href="{{ route('central.tenants.admins.create', $tenant) }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Agregar Administrador
            </a>
        </div>

        @if($admins->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $admin)
                        <tr>
                            <td><strong>{{ $admin->name }}</strong></td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('central.tenants.admins.edit', [$tenant, $admin]) }}"
                                        class="btn btn-secondary btn-sm">Editar</a>
                                    <form action="{{ route('central.tenants.admins.destroy', [$tenant, $admin]) }}" method="POST"
                                        style="display: inline;" onsubmit="return confirm('¿Eliminar este administrador?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <p>No hay administradores asignados a este tenant.</p>
            </div>
        @endif
    </div>
@endsection