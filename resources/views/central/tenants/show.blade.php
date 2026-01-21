@extends('central.layouts.app')

@section('page-title', $tenant->name)

@section('content')
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="card">
            <h2 class="card-title" style="margin-bottom: 1.5rem;">Información del Tenant</h2>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">ID:</span>
                <div style="font-weight: 500;">{{ $tenant->id }}</div>
            </div>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">Nombre:</span>
                <div style="font-weight: 500;">{{ $tenant->name }}</div>
            </div>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">Dominio:</span>
                <div>
                    @if($tenant->domains->first())
                        <a href="http://{{ $tenant->domains->first()->domain }}:8000" target="_blank"
                            style="color: var(--primary);">
                            {{ $tenant->domains->first()->domain }}
                        </a>
                    @else
                        <span style="color: var(--text-secondary);">Sin dominio</span>
                    @endif
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">Tipo de Negocio:</span>
                <div style="font-weight: 500;">{{ $tenant->business_type }}</div>
            </div>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">Estado:</span>
                <div>
                    <span class="badge {{ $tenant->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                        {{ $tenant->status === 'active' ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">Color del Banner:</span>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <div
                        style="width: 24px; height: 24px; border-radius: 4px; background: {{ $tenant->banner_color ?? '#3B82F6' }};">
                    </div>
                    <span>{{ $tenant->banner_color ?? '#3B82F6' }}</span>
                </div>
            </div>

            <div style="margin-bottom: 1rem;">
                <span style="color: var(--text-secondary); font-size: 0.875rem;">Creado:</span>
                <div>{{ $tenant->created_at->format('d/m/Y H:i') }}</div>
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                <a href="{{ route('central.tenants.edit', $tenant) }}" class="btn btn-primary">Editar</a>
                <a href="{{ route('central.tenants.index') }}" class="btn btn-secondary">Volver</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Administradores del Tenant</h2>
                <a href="{{ route('central.tenants.admins.create', $tenant) }}" class="btn btn-primary btn-sm">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Agregar
                </a>
            </div>

            @if($tenant->admins->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tenant->admins as $admin)
                            <tr>
                                <td>{{ $admin->name }}</td>
                                <td>{{ $admin->email }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('central.tenants.admins.edit', [$tenant, $admin]) }}"
                                            class="btn btn-secondary btn-sm">Editar</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state" style="padding: 2rem;">
                    <p>No hay administradores asignados.</p>
                    <a href="{{ route('central.tenants.admins.create', $tenant) }}" class="btn btn-primary btn-sm"
                        style="margin-top: 0.5rem;">Agregar administrador</a>
                </div>
            @endif
        </div>
    </div>
@endsection