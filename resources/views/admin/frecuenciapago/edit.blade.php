@extends('layouts.app')

@section('title', 'Editar Frecuencia de Pago')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Editar Frecuencia de Pago
                    </h4>
                    <div>
                        <a href="{{ url('/admin/frecuenciapago/'.$frecuencia->id) }}" class="btn btn-info btn-sm">                            
                            <i class="fas fa-eye"></i> Ver
                        </a>
                        <a href="{{ url('/admin/frecuenciapago/'.$frecuencia->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <form action="{{ url('/admin/frecuenciapago/'.$frecuencia->id . '/update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="row">
                            {{-- Nombre --}}
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">
                                    Nombre <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('nombre') is-invalid @enderror" 
                                    id="nombre" 
                                    name="nombre" 
                                    value="{{ old('nombre', $frecuencia->nombre) }}" 
                                    required
                                >
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Código --}}
                            <div class="col-md-6 mb-3">
                                <label for="codigo" class="form-label">
                                    Código <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control @error('codigo') is-invalid @enderror" 
                                    id="codigo" 
                                    name="codigo" 
                                    value="{{ old('codigo', $frecuencia->codigo) }}" 
                                    required
                                    pattern="[a-z_]+"
                                >
                                @error('codigo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Solo letras minúsculas y guión bajo</small>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Días --}}
                            <div class="col-md-4 mb-3">
                                <label for="dias" class="form-label">
                                    <i class="fas fa-calendar-day"></i> Días entre Pagos
                                </label>
                                <input 
                                    type="number" 
                                    class="form-control @error('dias') is-invalid @enderror" 
                                    id="dias" 
                                    name="dias" 
                                    value="{{ old('dias', $frecuencia->dias) }}" 
                                    min="1"
                                    max="365"
                                >
                                @error('dias')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Meses --}}
                            <div class="col-md-4 mb-3">
                                <label for="meses" class="form-label">
                                    <i class="fas fa-calendar"></i> Meses entre Pagos
                                </label>
                                <input 
                                    type="number" 
                                    class="form-control @error('meses') is-invalid @enderror" 
                                    id="meses" 
                                    name="meses" 
                                    value="{{ old('meses', $frecuencia->meses) }}" 
                                    min="1"
                                    max="12"
                                >
                                @error('meses')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Factor Anual --}}
                            <div class="col-md-4 mb-3">
                                <label for="factor_anual" class="form-label">
                                    <i class="fas fa-calculator"></i> Pagos por Año <span class="text-danger">*</span>
                                </label>
                                <input 
                                    type="number" 
                                    class="form-control @error('factor_anual') is-invalid @enderror" 
                                    id="factor_anual" 
                                    name="factor_anual" 
                                    value="{{ old('factor_anual', $frecuencia->factor_anual) }}" 
                                    step="0.0001"
                                    min="0.01"
                                    max="365"
                                    required
                                    readonly
                                >
                                @error('factor_anual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Calculado automáticamente</small>
                            </div>
                        </div>

                        <div class="row">
                            {{-- Orden --}}
                            <div class="col-md-6 mb-3">
                                <label for="orden" class="form-label">
                                    <i class="fas fa-sort-numeric-down"></i> Orden de Visualización
                                </label>
                                <input 
                                    type="number" 
                                    class="form-control @error('orden') is-invalid @enderror" 
                                    id="orden" 
                                    name="orden" 
                                    value="{{ old('orden', $frecuencia->orden) }}" 
                                    min="0"
                                >
                                @error('orden')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Activo --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block">
                                    <i class="fas fa-toggle-on"></i> Estado
                                </label>
                                <div class="form-check form-switch">
                                    <input 
                                        class="form-check-input" 
                                        type="checkbox" 
                                        id="activo" 
                                        name="activo" 
                                        value="1"
                                        {{ old('activo', $frecuencia->activo) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="activo">
                                        Frecuencia Activa
                                    </label>
                                </div>
                            </div>
                        </div>

                        @if($frecuencia->tiposPrestamo->count() > 0)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Atención:</strong> Esta frecuencia está siendo utilizada por 
                                <strong>{{ $frecuencia->tiposPrestamo->count() }}</strong> tipo(s) de préstamo. 
                                Los cambios se reflejarán en todos ellos.
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between">
                        <a href="{{ url('/admin/frecuenciapago/'.$frecuencia->id) }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Actualizar Frecuencia
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Calcular factor anual basado en días
    $('#dias').on('input', function() {
        const dias = parseInt($(this).val());
        if (dias > 0 && dias <= 365) {
            const factor = (365 / dias).toFixed(4);
            $('#factor_anual').val(factor);
        }
    });

    // Calcular factor anual basado en meses
    $('#meses').on('input', function() {
        const meses = parseInt($(this).val());
        if (meses > 0 && meses <= 12) {
            const factor = (12 / meses).toFixed(4);
            $('#factor_anual').val(factor);
        }
    });
});
</script>
@endpush