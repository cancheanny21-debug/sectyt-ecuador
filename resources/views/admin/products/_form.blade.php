@php
    $active = (string) old('is_active', $product->exists ? (int) $product->is_active : 1);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nombre</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="brand" class="form-label">Marca</label>
        <input id="brand" name="brand" type="text" value="{{ old('brand', $product->brand ?? '') }}" class="form-control @error('brand') is-invalid @enderror" required>
        @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="model" class="form-label">Modelo</label>
        <input id="model" name="model" type="text" value="{{ old('model', $product->model ?? '') }}" class="form-control @error('model') is-invalid @enderror" required>
        @error('model')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="category_id" class="form-label">Categoría</label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Seleccione</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="price" class="form-label">Precio (USD)</label>
        <input id="price" name="price" type="number" min="0.01" step="0.01" value="{{ old('price', $product->price ?? '') }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label for="stock" class="form-label">Stock</label>
        <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" class="form-control @error('stock') is-invalid @enderror" required>
        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-2">
        <label for="is_active" class="form-label">Estado</label>
        <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
            <option value="1" @selected($active === '1')>Activo</option>
            <option value="0" @selected($active === '0')>Inactivo</option>
        </select>
        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Descripción</label>
        <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-3">
        <label for="scale" class="form-label">Escala</label>
        <input id="scale" name="scale" type="text" value="{{ old('scale', $product->scale ?? '') }}" class="form-control @error('scale') is-invalid @enderror">
        @error('scale')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="material" class="form-label">Material</label>
        <input id="material" name="material" type="text" value="{{ old('material', $product->material ?? '') }}" class="form-control @error('material') is-invalid @enderror">
        @error('material')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="frequency" class="form-label">Frecuencia</label>
        <input id="frequency" name="frequency" type="text" value="{{ old('frequency', $product->frequency ?? '') }}" class="form-control @error('frequency') is-invalid @enderror">
        @error('frequency')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label for="control_range" class="form-label">Alcance del control</label>
        <input id="control_range" name="control_range" type="text" value="{{ old('control_range', $product->control_range ?? '') }}" class="form-control @error('control_range') is-invalid @enderror">
        @error('control_range')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="features" class="form-label">Características adicionales</label>
        <textarea id="features" name="features" rows="2" class="form-control @error('features') is-invalid @enderror">{{ old('features', $product->features ?? '') }}</textarea>
        @error('features')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="image" class="form-label">Imagen</label>
        <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">JPG, JPEG, PNG o WEBP. Máximo 5 MB.</div>
        <img id="imagePreview" class="img-thumbnail mt-3 d-none" alt="Vista previa de la imagen" style="max-height: 180px;">
        @if (! empty($product?->image))
            <img src="{{ $product->imageUrl() }}" alt="Imagen actual de {{ $product->name }}" class="img-thumbnail mt-3" id="currentImage" style="max-height: 180px;">
        @endif
    </div>
</div>

<script>
    document.getElementById('image').addEventListener('change', function (event) {
        const file = event.target.files && event.target.files[0];
        const preview = document.getElementById('imagePreview');
        if (!file) {
            return;
        }
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
</script>
