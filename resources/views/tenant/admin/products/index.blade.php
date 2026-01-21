@extends('tenant.layouts.admin')

@section('page-title', 'Productos')

@section('content')
    <div class="card"
        style="border: none; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
        <div class="card-header" style="border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
            <div>
                <h2 class="card-title" style="font-size: 1.25rem; color: var(--text-dark);">Inventario de Productos</h2>
                <p style="color: var(--text-secondary); font-size: 0.875rem; margin-top: 0.25rem;">Gestiona el catálogo de
                    tu tienda</p>
            </div>
            <a href="{{ route('tenant.products.create') }}" class="btn btn-primary"
                style="box-shadow: 0 4px 6px -1px rgba(var(--primary-rgb), 0.3);">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Nuevo Producto
            </a>
        </div>

        @if($products->count() > 0)
            <div style="overflow-x: auto;">
                <table class="table" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr style="background-color: var(--bg-light);">
                            <th
                                style="padding: 1rem; border-bottom: 2px solid var(--border); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--text-secondary);">
                                Producto</th>
                            <th
                                style="padding: 1rem; border-bottom: 2px solid var(--border); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--text-secondary);">
                                Precio</th>
                            <th
                                style="padding: 1rem; border-bottom: 2px solid var(--border); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--text-secondary);">
                                Estado</th>
                            <th
                                style="padding: 1rem; border-bottom: 2px solid var(--border); font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; color: var(--text-secondary); text-align: right;">
                                Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr style="transition: background-color 0.2s;">
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border); vertical-align: middle;">
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                style="width: 48px; height: 48px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                        @else
                                            <div
                                                style="width: 48px; height: 48px; border-radius: 8px; background: var(--bg-light); display: flex; align-items: center; justify-content: center; color: var(--text-secondary);">
                                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div style="font-weight: 600; color: var(--text-dark);">{{ $product->name }}</div>
                                            @if($product->description)
                                                <div
                                                    style="font-size: 0.75rem; color: var(--text-secondary); max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                    {{ $product->description }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td
                                    style="padding: 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; font-weight: 600; color: var(--text-dark);">
                                    ${{ number_format($product->price, 2) }}
                                </td>
                                <td style="padding: 1rem; border-bottom: 1px solid var(--border); vertical-align: middle;">
                                    <span class="badge {{ $product->active ? 'badge-success' : 'badge-danger' }}"
                                        style="padding: 0.35rem 0.75rem; border-radius: 9999px; font-weight: 600; font-size: 0.75rem;">
                                        {{ $product->active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td
                                    style="padding: 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; text-align: right;">
                                    <div class="actions" style="justify-content: flex-end;">
                                        <a href="{{ route('tenant.products.edit', $product) }}" class="btn btn-secondary btn-sm"
                                            style="border: 1px solid var(--border); background: white;">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                style="margin-right: 4px;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                            Editar
                                        </a>
                                        <form action="{{ route('tenant.products.destroy', $product) }}" method="POST"
                                            style="display: inline;" onsubmit="return confirm('¿Eliminar producto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                style="background: #fee2e2; color: #ef4444; border: 1px solid #fecaca;">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 4rem 2rem; color: var(--text-secondary);">
                <div
                    style="background: var(--bg-light); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <svg width="40" height="40" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="opacity: 0.5;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 style="font-size: 1.125rem; font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem;">Tu catálogo
                    está vacío</h3>
                <p style="margin-bottom: 2rem; max-width: 400px; margin-left: auto; margin-right: auto;">Agrega productos para
                    comenzar a vender en tu tienda.</p>
                <a href="{{ route('tenant.products.create') }}" class="btn btn-primary">Agregar primer producto</a>
            </div>
        @endif
    </div>
@endsection