@extends('central.layouts.app')

@section('page-title', 'Gestión de Tenants')

@section('content')
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Todos los Tenants</h2>
            <a href="{{ route('central.tenants.create') }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuevo Tenant
            </a>
        </div>

        @if($tenants->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Dominio</th>
                        <th>Tipo de Negocio</th>
                        <th>Estado</th>
                        <th>Admins</th>
                        <th>Creado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tenants as $tenant)
                        <tr>
                            <td>
                                <strong>{{ $tenant->name }}</strong>
                                <div style="font-size: 0.75rem; color: var(--text-secondary);">ID: {{ $tenant->id }}</div>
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
                            <td>
                                <a href="{{ route('central.tenants.admins.index', $tenant) }}" style="color: var(--primary);">
                                    {{ $tenant->admins->count() }} admin(s)
                                </a>
                            </td>
                            <td>{{ $tenant->created_at->format('d/m/Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('central.tenants.show', $tenant) }}" class="btn btn-secondary btn-sm">Ver</a>
                                    <a href="{{ route('central.tenants.edit', $tenant) }}"
                                        class="btn btn-secondary btn-sm">Editar</a>
                                    <form action="{{ route('central.tenants.toggle-status', $tenant) }}" method="POST"
                                        style="display: inline;">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-sm {{ $tenant->status === 'active' ? 'btn-danger' : 'btn-success' }}">
                                            {{ $tenant->status === 'active' ? 'Desactivar' : 'Activar' }}
                                        </button>
                                    </form>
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
                <p>No hay tenants registrados.</p>
                <a href="{{ route('central.tenants.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Crear primer
                    tenant</a>
            </div>
        @endif
    </div>
@endsection