@extends('tenant.layouts.public')

@section('content')
    <div class="main-content">
        <div style="margin-bottom: 2rem;">
            <a href="{{ route('tenant.home') }}" class="btn-back">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    style="margin-right: 0.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Volver al Catálogo
            </a>
        </div>

        @push('styles')
            <style>
                .btn-back {
                    display: inline-flex;
                    align-items: center;
                    border-radius: 9999px;
                    background: white;
                    color: var(--text-dark);
                    padding: 0.75rem 1.5rem;
                    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                    font-weight: 600;
                    text-decoration: none;
                    border: 1px solid rgba(0, 0, 0, 0.05);
                }

                .btn-back:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                    color: var(--primary);
                }
            </style>
        @endpush


        <div class="product-card"
            style="flex-direction: row; flex-wrap: wrap; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); pointer-events: none;">
            <!-- Resetear pointer-events solo para el contenedor padre si la clase product-card tiene hover effects que no queremos aquí -->

            <div class="product-image-container"
                style="flex: 1 1 400px; padding-top: 0; min-height: 400px; pointer-events: auto;">
                @if ($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                        style="width: 100%; height: 100%; object-fit: contain; background: #fff;">
                @else
                    <div
                        style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #cbd5e1;">
                        <svg style="width: 64px; height: 64px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                @endif
            </div>

            <div class="product-info"
                style="flex: 1 1 400px; padding: 2.5rem; display: flex; flex-direction: column; justify-content: center; background: white; pointer-events: auto;">
                <h1 class="product-name" style="font-size: 2rem; margin-bottom: 1rem; color: var(--text-dark);">
                    {{ $product->name }}
                </h1>

                <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary); margin-bottom: 2rem;">
                    ${{ number_format($product->price, 2) }}
                </div>

                <div style="margin-bottom: 2rem;">
                    <h3
                        style="font-size: 0.875rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-secondary); margin-bottom: 0.75rem; font-weight: 600;">
                        Descripción
                    </h3>
                    <p style="color: #475569; line-height: 1.6; font-size: 1rem;">
                        {{ $product->description ?: 'Sin descripción disponible.' }}
                    </p>
                </div>

                <div style="margin-top: auto;">
                    <button class="btn btn-primary"
                        style="width: 100%; justify-content: center; padding: 1rem; font-size: 1rem; border-radius: 12px;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            style="margin-right: 0.5rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        Añadir al Carrito (Demo)
                    </button>
                    <p style="text-align: center; margin-top: 1rem; font-size: 0.875rem; color: var(--text-secondary);">
                        * Esta es una tienda de demostración
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection