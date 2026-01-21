@extends('central.layouts.app')

@section('page-title', 'Crear Nuevo Tenant')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2 class="card-title" style="margin-bottom: 1.5rem;">Información del Tenant</h2>

        <form action="{{ route('central.tenants.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label" for="name">Nombre del Negocio *</label>
                <input type="text" class="form-input" id="name" name="name" value="{{ old('name') }}"
                    placeholder="Ej: Tienda de Cocina" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="domain">Dominio *</label>
                <input type="text" class="form-input" id="domain" name="domain" value="{{ old('domain') }}"
                    placeholder="Ej: cocina.localhost" required>
                <small style="color: var(--text-secondary); font-size: 0.75rem;">Subdominio o dominio completo para acceder
                    al tenant</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="business_type">Tipo de Negocio *</label>
                <select class="form-select" id="business_type" name="business_type" required
                    onchange="toggleOtherBusinessInput(this)">
                    <option value="">Seleccionar...</option>
                    <option value="Cocina" {{ old('business_type') == 'Cocina' ? 'selected' : '' }}>Productos de Cocina
                    </option>
                    <option value="Ferretería" {{ old('business_type') == 'Ferretería' ? 'selected' : '' }}>Ferretería
                    </option>
                    <option value="Joyería" {{ old('business_type') == 'Joyería' ? 'selected' : '' }}>Joyería</option>
                    <option value="Gamer" {{ old('business_type') == 'Gamer' ? 'selected' : '' }}>Productos Gamer</option>
                    <option value="Papelería" {{ old('business_type') == 'Papelería' ? 'selected' : '' }}>Papelería</option>
                    <option value="Moda" {{ old('business_type') == 'Moda' ? 'selected' : '' }}>Ropa y Moda</option>
                    <option value="Electrónica" {{ old('business_type') == 'Electrónica' ? 'selected' : '' }}>Tecnología y
                        Electrónica</option>
                    <option value="Hogar" {{ old('business_type') == 'Hogar' ? 'selected' : '' }}>Hogar y Decoración</option>
                    <option value="Deportes" {{ old('business_type') == 'Deportes' ? 'selected' : '' }}>Deportes y Fitness
                    </option>
                    <option value="Belleza" {{ old('business_type') == 'Belleza' ? 'selected' : '' }}>Salud y Belleza</option>
                    <option value="Mascotas" {{ old('business_type') == 'Mascotas' ? 'selected' : '' }}>Tienda de Mascotas
                    </option>
                    <option value="Otro" {{ old('business_type') == 'Otro' ? 'selected' : '' }}>Otro (Especificar)</option>
                </select>
            </div>

            <div class="form-group" id="other_business_container"
                style="display: {{ old('business_type') == 'Otro' ? 'block' : 'none' }};">
                <label class="form-label" for="other_business_type">Especifique el Tipo de Negocio *</label>
                <input type="text" class="form-input" id="other_business_type" name="other_business_type"
                    value="{{ old('other_business_type') }}" placeholder="Ej: Venta de Automóviles">
            </div>

            <div class="form-group">
                <label class="form-label" for="banner_color">Color del Banner</label>
                <input type="color" class="form-input" id="banner_color" name="banner_color"
                    value="{{ old('banner_color', '#3B82F6') }}" style="height: 50px; padding: 5px;">
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Crear Tenant</button>
                <a href="{{ route('central.tenants.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            function toggleOtherBusinessInput(select) {
                const container = document.getElementById('other_business_container');
                const input = document.getElementById('other_business_type');

                if (select.value === 'Otro') {
                    container.style.display = 'block';
                    input.required = true;
                    setTimeout(() => input.focus(), 100);
                } else {
                    container.style.display = 'none';
                    input.required = false;
                    input.value = ''; // Limpiar si se oculta
                }
            }
        </script>
    @endpush
@endsection