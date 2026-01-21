@extends('tenant.layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Productos</div>
            <div class="stat-value" style="color: var(--primary);">{{ $stats['total_products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Productos Activos</div>
            <div class="stat-value" style="color: var(--success);">{{ $stats['active_products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Productos Inactivos</div>
            <div class="stat-value" style="color: var(--danger);">{{ $stats['inactive_products'] }}</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Productos Recientes</h2>
            <a href="{{ route('tenant.products.create') }}" class="btn btn-primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuevo Producto
            </a>
        </div>

        @if($recent_products->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_products as $product)
                        <tr>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="product-image-preview">
                                @else
                                    <div class="product-image-preview"
                                        style="display: flex; align-items: center; justify-content: center;">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            style="opacity: 0.3;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>
                                <span class="badge {{ $product->active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $product->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('tenant.products.edit', $product) }}"
                                        class="btn btn-secondary btn-sm">Editar</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="text-align: center; padding: 3rem; color: var(--text-secondary);">
                <p>No hay productos aún.</p>
                <a href="{{ route('tenant.products.create') }}" class="btn btn-primary" style="margin-top: 1rem;">Agregar primer
                    producto</a>
            </div>
        @endif
    </div>
@endsection