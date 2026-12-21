@extends('layouts.app')

@section('title', 'Editar categoría')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Editar categoría</h1>
            <p class="text-muted mb-0">
                Modifica la información y el estado de la categoría.
            </p>
        </div>

        <a href="{{ route('consumable-categories.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Volver
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <strong>Información de la categoría</strong>
        </div>

        <div class="card-body">
            <form action="{{ route('consumable-categories.update', $consumableCategory) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nombre de la categoría <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $consumableCategory->name) }}"
                           maxlength="100"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">
                        Descripción
                    </label>

                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $consumableCategory->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="is_active" class="form-label">
                        Estado <span class="text-danger">*</span>
                    </label>

                    <select name="is_active"
                            id="is_active"
                            class="form-select @error('is_active') is-invalid @enderror"
                            required>
                        <option value="1"
                            @selected((string) old('is_active', (int) $consumableCategory->is_active) === '1')>
                            Activa
                        </option>

                        <option value="0"
                            @selected((string) old('is_active', (int) $consumableCategory->is_active) === '0')>
                            Inactiva
                        </option>
                    </select>

                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Las categorías inactivas no estarán disponibles al registrar nuevos consumibles.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('consumable-categories.index') }}"
                       class="btn btn-light">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection