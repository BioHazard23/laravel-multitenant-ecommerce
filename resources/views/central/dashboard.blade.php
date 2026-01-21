@extends('central.layouts.app')

@section('page-title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Tenants</div>
            <div class="stat-value" style="color: var(--primary);">{{ $stats['total_tenants'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tenants Activos</div>
            <div class="stat-value" style="color: var(--success);">{{ $stats['active_tenants'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Tenants Inactivos</div>
            <div class="stat-value" style="color: var(--danger);">{{ $stats['inactive_tenants'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Administradores</div>
            <div class="stat-value" style="color: var(--warning);">{{ $stats['total_admins'] }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Tenants Recientes</h2>
            <a href="{{ route('central.tenants.create') }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuevo Tenant
            </a>
        </div>

        @if($recent_tenants->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Dominio</th>
                        <th>Tipo de Negocio</th>
                        <th>Estado</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_tenants as $tenant)
                        <tr>
                            <td>
                                <strong>{{ $tenant->name }}</strong>
                            </td>
                            <td>
                                @if($tenant->domains->first())
                                    <a href="http://{{ $tenant->domains->first()->domain }}:8000" target="_blank"
                                        style="color: var(--primary);">
                                        {{ $tenant->domains->first()->domain }}
                                    </a>
                                @else
                                    <span style="color: var(--text-secondary);">Sin dominio</span>
                                @endif
                            </td>
                            <td>{{ $tenant->business_type }}</td>
                            <td>
                                <span class="badge {{ $tenant->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                    {{ $tenant->status === 'active' ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>{{ $tenant->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('central.tenants.show', $tenant) }}" class="btn btn-secondary btn-sm">Ver</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
                <p>No hay tenants creados aún.</p>
                <a href="{{ route('central.tenants.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Crear primer
                    tenant</a>
            </div>
        @endif
    </div>
@endsection