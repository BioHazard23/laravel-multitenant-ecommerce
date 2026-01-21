@extends('central.layouts.app')

@section('page-title', 'Editar Tenant')

@section('content')
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <h2 class="card-title" style="margin-bottom: 1.5rem;">Editar: {{ $tenant->name }}</h2>

        <form action="{{ route('central.tenants.update', $tenant) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">Nombre del Negocio *</label>
                <input type="text" class="form-input" id="name" name="name" value="{{ old('name', $tenant->name) }}"
                    required>
            </div>

            <div class="form-group">
                <label class="form-label">Dominio</label>
                <input type="text" class="form-input" value="{{ $tenant->domains->first()->domain ?? 'Sin dominio' }}"
                    disabled style="opacity: 0.6;">
                <small style="color: var(--text-secondary); font-size: 0.75rem;">El dominio no puede ser modificado</small>
            </div>

            <div class="form-group">
                <label class="form-label" for="business_type">Tipo de Negocio *</label>
                @php
                    $standardTypes = ['Cocina', 'Ferretería', 'Joyería', 'Gamer', 'Papelería', 'Moda', 'Electrónica', 'Hogar', 'Deportes', 'Belleza', 'Mascotas'];
                    $currentType = old('business_type', $tenant->business_type);
                    $isOther = !in_array($currentType, $standardTypes);
                    $selectValue = $isOther ? 'Otro' : $currentType;
                    $otherValue = $isOther ? $currentType : '';
                @endphp
                <select class="form-select" id="business_type" name="business_type" required
                    onchange="toggleOtherBusinessInput(this)">
                    <option value="Cocina" {{ $selectValue == 'Cocina' ? 'selected' : '' }}>Productos de Cocina</option>
                    <option value="Ferretería" {{ $selectValue == 'Ferretería' ? 'selected' : '' }}>Ferretería</option>
                    <option value="Joyería" {{ $selectValue == 'Joyería' ? 'selected' : '' }}>Joyería</option>
                    <option value="Gamer" {{ $selectValue == 'Gamer' ? 'selected' : '' }}>Productos Gamer</option>
                    <option value="Papelería" {{ $selectValue == 'Papelería' ? 'selected' : '' }}>Papelería</option>
                    <option value="Moda" {{ $selectValue == 'Moda' ? 'selected' : '' }}>Ropa y Moda</option>
                    <option value="Electrónica" {{ $selectValue == 'Electrónica' ? 'selected' : '' }}>Tecnología y Electrónica
                    </option>
                    <option value="Hogar" {{ $selectValue == 'Hogar' ? 'selected' : '' }}>Hogar y Decoración</option>
                    <option value="Deportes" {{ $selectValue == 'Deportes' ? 'selected' : '' }}>Deportes y Fitness</option>
                    <option value="Belleza" {{ $selectValue == 'Belleza' ? 'selected' : '' }}>Salud y Belleza</option>
                    <option value="Mascotas" {{ $selectValue == 'Mascotas' ? 'selected' : '' }}>Tienda de Mascotas</option>
                    <option value="Otro" {{ $selectValue == 'Otro' ? 'selected' : '' }}>Otro (Especificar)</option>
                </select>
            </div>

            <div class="form-group" id="other_business_container" style="display: {{ $isOther ? 'block' : 'none' }};">
                <label class="form-label" for="other_business_type">Especifique el Tipo de Negocio *</label>
                <input type="text" class="form-input" id="other_business_type" name="other_business_type"
                    value="{{ old('other_business_type', $otherValue) }}" placeholder="Ej: Venta de Automóviles">
            </div>

            <div class="form-group">
                <label class="form-label" for="banner_color">Color del Banner</label>
                <input type="color" class="form-input" id="banner_color" name="banner_color"
                    value="{{ old('banner_color', $tenant->banner_color ?? '#3B82F6') }}"
                    style="height: 50px; padding: 5px;">
            </div>

            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="{{ route('central.tenants.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>

        <hr style="border: none; border-top: 1px solid var(--border); margin: 2rem 0;">

        <h3 style="color: var(--danger); margin-bottom: 1rem;">Zona de Peligro</h3>
        <form action="{{ route('central.tenants.destroy', $tenant) }}" method="POST"
            onsubmit="return confirm('¿Estás seguro de eliminar este tenant? Esta acción no se puede deshacer.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar Tenant</button>
        </form>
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
                    // No limpiamos valor aquí por si se arrepiente, a menos que cambie a otro tipo standard
                }
            }
        </script>
    @endpush
@endsection