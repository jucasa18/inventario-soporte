@extends('layouts.app')

@section('title', 'Nueva categoría')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Nueva categoría</h1>
            <p class="text-muted mb-0">Registra una categoría para los consumibles.</p>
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
            <form action="{{ route('consumable-categories.store') }}"
                  method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nombre de la categoría <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           maxlength="100"
                           required
                           autofocus
                           placeholder="Ej. Tóner y cartuchos">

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
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Describe los consumibles que pertenecen a esta categoría">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('consumable-categories.index') }}"
                       class="btn btn-light">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Guardar categoría
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection