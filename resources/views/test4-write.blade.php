@extends('adminlte::page')

@section('content_header')
    <h4>Nuevo</h4>
@stop

@section('content')

<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Datos del préstamo</h5>
    </div>
    <div class="card-body">
        <form id="formPrestamo">
            <div class="row">
                <!-- Tipo de Préstamo -->
                <div class="col-md-3 mb-3">
                    <label for="tipo_prestamo_id" class="form-label">
                        Tipo de Préstamo <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-file-alt"></i>
                        </span>
                        <select class="form-select" id="tipo_prestamo_id" name="tipo_prestamo_id" required>
                            <option value="">Seleccione tipo...</option>
                            <!-- Opciones dinámicas -->
                        </select>
                    </div>
                </div>

                <!-- Tipo de Periodo -->
                <div class="col-md-3 mb-3">
                    <label for="tipo_periodo_id" class="form-label">
                        Tipo de Periodo <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        <select class="form-select" id="tipo_periodo_id" name="tipo_periodo_id" required>
                            <option value="">Seleccione primero un tipo de préstamo</option>
                            <!-- Opciones dinámicas -->
                        </select>
                    </div>
                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle"></i> Las opciones dependen del tipo de préstamo seleccionado
                    </small>
                </div>

                <!-- Monto del Préstamo -->
                <div class="col-md-2 mb-3">
                    <label for="monto" class="form-label">
                        Monto del Préstamo <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-dollar-sign"></i>
                        </span>
                        <input type="number" class="form-control text-end" id="monto" name="monto" 
                               value="0.00" step="0.01" min="0" required>
                    </div>
                </div>

                <!-- % Tasa -->
                <div class="col-md-2 mb-3">
                    <label for="tasa" class="form-label">
                        % Tasa <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="number" class="form-control text-end" id="tasa" name="tasa" 
                               value="0.00" step="0.01" min="0" max="100" required>
                        <span class="input-group-text bg-light">
                            <i class="fas fa-percentage"></i>
                        </span>
                    </div>
                </div>

                <!-- Número de Cuotas -->
                <div class="col-md-2 mb-3">
                    <label for="numero_cuotas" class="form-label">
                        Número de Cuotas <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-list-ol"></i>
                        </span>
                        <input type="number" class="form-control text-end" id="numero_cuotas" 
                               name="numero_cuotas" placeholder="Ej: 12" min="1" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Observaciones -->
                <div class="col-md-6 mb-3">
                    <label for="observaciones" class="form-label">Observaciones</label>
                    <textarea class="form-control" id="observaciones" name="observaciones" 
                              rows="4" placeholder="Ingrese observaciones adicionales..."></textarea>
                </div>

                <!-- Fecha del Préstamo -->
                <div class="col-md-2 mb-3">
                    <label for="fecha_prestamo" class="form-label">
                        Fecha del Préstamo <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="fas fa-calendar"></i>
                        </span>
                        <input type="date" class="form-control" id="fecha_prestamo" 
                               name="fecha_prestamo" value="2025-11-27" required>
                    </div>
                </div>

                <!-- % Ganancia Inversionista -->
                <div class="col-md-2 mb-3">
                    <label for="ganancia_inversionista" class="form-label">
                        % Ganancia Inversionista <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="number" class="form-control text-end" 
                               id="ganancia_inversionista" name="ganancia_inversionista" 
                               value="0.00" step="0.01" min="0" max="100" required>
                        <span class="input-group-text bg-light">
                            <i class="fas fa-percentage"></i>
                        </span>
                    </div>
                </div>

                <!-- % Residual -->
                <div class="col-md-2 mb-3">
                    <label for="residual" class="form-label">
                        % Residual <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="number" class="form-control text-end" id="residual" 
                               name="residual" value="0.00" step="0.01" min="0" max="100" required>
                        <span class="input-group-text bg-light">
                            <i class="fas fa-percentage"></i>
                        </span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <button type="button" class="btn btn-info px-5" id="btnCalcular">
                        <i class="fas fa-calculator"></i> Calcular Préstamo
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@stop

@section('css')
<style>
    .card-header.bg-success {
        background-color: #28a745 !important;
    }
    
    .input-group-text {
        border-right: none;
    }
    
    .input-group .form-control,
    .input-group .form-select {
        border-left: none;
    }
    
    .input-group-text.bg-light {
        background-color: #f8f9fa !important;
        color: #6c757d;
    }
    
    input[type="number"].text-end,
    .text-end {
        text-align: right;
    }
    
    .form-text.text-muted {
        font-size: 0.75rem;
        margin-top: 0.25rem;
    }
    
    .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }
    
    .btn-info:hover {
        background-color: #138496;
        border-color: #117a8b;
    }
</style>
@stop


@section('js')

@stop