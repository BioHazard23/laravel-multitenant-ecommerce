@extends('tenant.layouts.admin')

@section('page-title', 'Nuevo Producto')

@section('content')
<div class="card" style="border: none; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);">
    <div class="card-header" style="border-bottom: 1px solid var(--border); padding-bottom: 1rem; margin-bottom: 2rem;">
        <h2 class="card-title" style="font-size: 1.5rem; color: var(--text-dark);">Agregar Nuevo Producto</h2>
        <p style="color: var(--text-secondary); margin-top: 0.25rem;">Ingresa los detalles del nuevo producto para tu catálogo</p>
    </div>

    <form action="{{ route('tenant.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 2rem;">
            <!-- Columna Izquierda: Datos principales -->
            <div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="name" style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Nombre del Producto <span style="color: #ef4444;">*</span></label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;" placeholder="Ej: Camiseta de Algodón">
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="price" style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Precio <span style="color: #ef4444;">*</span></label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 1rem; top: 0.75rem; color: var(--text-secondary);">$</span>
                        <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" step="0.01" min="0" required
                            style="width: 100%; padding: 0.75rem; padding-left: 2rem; border: 1px solid var(--border); border-radius: 0.5rem;" placeholder="0.00">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="description" style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Descripción</label>
                    <textarea class="form-control" id="description" name="description" rows="4"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;" placeholder="Describe las características principales del producto..."></textarea>
                </div>
            </div>

            <!-- Columna Derecha: Imagen y Estado -->
            <div>
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <label class="form-label" for="image" style="font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; display: block;">Imagen del Producto</label>
                    
                    <!-- Placeholder de subida -->
                    <div id="upload-placeholder" 
                         style="border: 2px dashed var(--border); border-radius: 0.5rem; padding: 2rem; text-align: center; background: var(--bg-light); transition: all 0.2s; cursor: pointer; display: block;"
                         onclick="document.getElementById('image').click();"
                         onmouseover="this.style.borderColor='var(--primary)'; this.style.backgroundColor='#f0f9ff';"
                         onmouseout="this.style.borderColor='var(--border)'; this.style.backgroundColor='var(--bg-light)';">
                        
                        <svg style="width: 48px; height: 48px; margin: 0 auto 1rem; color: var(--text-secondary);" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <p style="color: var(--text-dark); font-weight: 500; margin-bottom: 0.25rem;">Haz clic para subir una imagen</p>
                        <p style="color: var(--text-secondary); font-size: 0.75rem;">PNG, JPG, WebP hasta 2MB</p>
                    </div>

                    <!-- Contenedor de Previsualización (Oculto por defecto) -->
                    <div id="image-preview-container" style="display: none; position: relative; border-radius: 0.5rem; overflow: hidden; border: 1px solid var(--border);">
                        <img id="preview-image" src="" alt="Preview" style="width: 100%; height: 250px; object-fit: contain; background: #f8fafc;">
                        <button type="button" onclick="removeImage()" 
                                style="position: absolute; top: 0.5rem; right: 0.5rem; background: rgba(239, 68, 68, 0.9); color: white; border: none; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s;"
                                title="Eliminar imagen seleccionada">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <input type="file" id="image" name="image" accept="image/*" style="display: none;" onchange="previewFile(this)">
                </div>

                <div class="form-group" style="padding: 1rem; background: var(--bg-light); border-radius: 0.5rem; display: flex; align-items: center;">
                    <input type="checkbox" id="active" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}
                        style="width: 1.25rem; height: 1.25rem; margin-right: 0.75rem; cursor: pointer;">
                    <label for="active" style="cursor: pointer; font-weight: 500; color: var(--text-dark); user-select: none;">
                        Producto activo (visible en catálogo)
                    </label>
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid var(--border); padding-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
            <a href="{{ route('tenant.products.index') }}" class="btn btn-secondary" style="display: flex; align-items: center; color: var(--text-secondary); font-weight: 500;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 0.5rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Cancelar
            </a>

            <button type="submit" class="btn btn-primary" style="display: flex; align-items: center; padding: 0.75rem 1.5rem;">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 0.5rem;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Crear Producto
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function previewFile(input) {
        const previewContainer = document.getElementById('image-preview-container');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const previewImage = document.getElementById('preview-image');
        
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.style.display = 'block';
                uploadPlaceholder.style.display = 'none';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removeImage() {
        const input = document.getElementById('image');
        const previewContainer = document.getElementById('image-preview-container');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        
        input.value = ''; // Limpiar input file
        previewContainer.style.display = 'none';
        uploadPlaceholder.style.display = 'block';
    }
</script>
@endpush
@endsection