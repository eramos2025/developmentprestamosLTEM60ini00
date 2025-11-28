@extends('adminlte::page')

@section('content_header')
    <h4>Editar Rol</h4>
@stop

@section('content')

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            {{-- Mensajes --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-edit"></i> Editar Tipo de Préstamo: {{ $tipoPrestamo->nombre }}
                    </h4>
                    <div>
                        <a href="{{ route('tipo-prestamo.show', $tipoPrestamo->id) }}" class="btn btn-info">
                            <i class="fas fa-eye"></i> Ver Detalle
                        </a>
                        <a href="{{ route('tipo-prestamo.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    {{-- Tabs de Navegación --}}
                    <ul class="nav nav-tabs mb-4" id="tipoPrestamoTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button">
                                <i class="fas fa-info-circle"></i> Información Básica
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="frecuencias-tab" data-bs-toggle="tab" data-bs-target="#frecuencias" type="button">
                                <i class="fas fa-calendar-alt"></i> Frecuencias de Pago
                                <span class="badge bg-primary" id="countFrecuencias">{{ $tipoPrestamo->frecuenciasHabilitadas->count() }}</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="cuotas-tab" data-bs-toggle="tab" data-bs-target="#cuotas" type="button">
                                <i class="fas fa-list-ol"></i> Opciones de Cuotas
                                <span class="badge bg-primary" id="countCuotas">{{ $tipoPrestamo->cuotasHabilitadas->count() }}</span>
                            </button>
                        </li>
                    </ul>

                    {{-- Contenido de Tabs --}}
                    <div class="tab-content" id="tipoPrestamoTabsContent">
                        {{-- TAB: Información Básica --}}
                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                            <form action="{{ route('tipo-prestamo.update', $tipoPrestamo->id) }}" method="POST" id="formActualizarTipoPrestamo">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 class="mb-3 border-bottom pb-2">
                                            <i class="fas fa-info-circle text-primary"></i> Información Básica
                                        </h5>

                                        <div class="mb-3">
                                            <label for="nombre" class="form-label">
                                                Nombre <span class="text-danger">*</span>
                                            </label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('nombre') is-invalid @enderror" 
                                                id="nombre" 
                                                name="nombre" 
                                                value="{{ old('nombre', $tipoPrestamo->nombre) }}" 
                                                required
                                            >
                                            @error('nombre')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="descripcion" class="form-label">Descripción</label>
                                            <textarea 
                                                class="form-control @error('descripcion') is-invalid @enderror" 
                                                id="descripcion" 
                                                name="descripcion" 
                                                rows="3"
                                            >{{ old('descripcion', $tipoPrestamo->descripcion) }}</textarea>
                                            @error('descripcion')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="metodo_calculo" class="form-label">
                                                Método de Cálculo <span class="text-danger">*</span>
                                            </label>
                                            <select 
                                                class="form-select @error('metodo_calculo') is-invalid @enderror" 
                                                id="metodo_calculo" 
                                                name="metodo_calculo" 
                                                required
                                            >
                                                @foreach($metodosCalculo as $metodo)
                                                    <option value="{{ $metodo }}" {{ old('metodo_calculo', $tipoPrestamo->metodo_calculo) == $metodo ? 'selected' : '' }}>
                                                        {{ $metodo }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('metodo_calculo')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h5 class="mb-3 border-bottom pb-2">
                                            <i class="fas fa-percentage text-success"></i> Tasas y Cargos
                                        </h5>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="tasa_anual" class="form-label">
                                                    Tasa Anual (%) <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <input 
                                                        type="number" 
                                                        class="form-control @error('tasa_anual') is-invalid @enderror" 
                                                        id="tasa_anual" 
                                                        name="tasa_anual" 
                                                        value="{{ old('tasa_anual', $tipoPrestamo->tasa_anual) }}" 
                                                        step="0.01" 
                                                        min="0" 
                                                        max="100"
                                                        required
                                                    >
                                                    <span class="input-group-text">%</span>
                                                    @error('tasa_anual')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="tasa_mensual" class="form-label">Tasa Mensual (%)</label>
                                                <div class="input-group">
                                                    <input 
                                                        type="number" 
                                                        class="form-control" 
                                                        id="tasa_mensual" 
                                                        name="tasa_mensual" 
                                                        value="{{ old('tasa_mensual', $tipoPrestamo->tasa_mensual) }}" 
                                                        step="0.01" 
                                                        readonly
                                                    >
                                                    <span class="input-group-text">%</span>
                                                </div>
                                                <small class="text-muted">Calculada automáticamente</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="cargo_admin" class="form-label">Cargo Admin.</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input 
                                                        type="number" 
                                                        class="form-control" 
                                                        id="cargo_admin" 
                                                        name="cargo_admin" 
                                                        value="{{ old('cargo_admin', $tipoPrestamo->cargo_admin) }}" 
                                                        step="0.01" 
                                                        min="0"
                                                    >
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="gastos" class="form-label">Gastos</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input 
                                                        type="number" 
                                                        class="form-control" 
                                                        id="gastos" 
                                                        name="gastos" 
                                                        value="{{ old('gastos', $tipoPrestamo->gastos) }}" 
                                                        step="0.01" 
                                                        min="0"
                                                    >
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label for="comision" class="form-label">Comisión</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">$</span>
                                                    <input 
                                                        type="number" 
                                                        class="form-control" 
                                                        id="comision" 
                                                        name="comision" 
                                                        value="{{ old('comision', $tipoPrestamo->comision) }}" 
                                                        step="0.01" 
                                                        min="0"
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-4">
                                    <a href="{{ route('tipo-prestamo.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Guardar Cambios
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- TAB: Frecuencias de Pago --}}
                        <div class="tab-pane fade" id="frecuencias" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="mb-3">
                                        <i class="fas fa-calendar-alt"></i> Configurar Frecuencias de Pago
                                    </h5>
                                    <p class="text-muted">Seleccione las frecuencias de pago que estarán disponibles para este tipo de préstamo.</p>

                                    <div id="frecuenciasList">
                                        @foreach($todasFrecuencias as $frecuencia)
                                            @php
                                                $pivotData = $tipoPrestamo->frecuenciasPago->firstWhere('id', $frecuencia->id);
                                                $habilitado = $pivotData ? $pivotData->pivot->habilitado : false;
                                            @endphp
                                            <div class="card mb-2 frecuencia-item" data-frecuencia-id="{{ $frecuencia->id }}">
                                                <div class="card-body py-2">
                                                    <div class="row align-items-center">
                                                        <div class="col-md-1">
                                                            <div class="form-check">
                                                                <input 
                                                                    class="form-check-input frecuencia-checkbox" 
                                                                    type="checkbox" 
                                                                    id="frec_{{ $frecuencia->id }}"
                                                                    {{ $habilitado ? 'checked' : '' }}
                                                                >
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <label class="form-check-label mb-0 cursor-pointer" for="frec_{{ $frecuencia->id }}">
                                                                <strong>{{ $frecuencia->nombre }}</strong>
                                                                <br>
                                                                <small class="text-muted">
                                                                    {{ $frecuencia->factor_anual }} pagos al año
                                                                    @if($frecuencia->dias)
                                                                        • Cada {{ $frecuencia->dias }} días
                                                                    @endif
                                                                </small>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-3 text-end">
                                                            <span class="badge badge-estado {{ $habilitado ? 'bg-success' : 'bg-secondary' }}">
                                                                {{ $habilitado ? 'Habilitado' : 'Deshabilitado' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <button type="button" class="btn btn-primary mt-3" id="btnGuardarFrecuencias">
                                        <i class="fas fa-save"></i> Guardar Frecuencias
                                    </button>
                                </div>

                                {{-- Vista Previa --}}
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-header bg-info text-white">
                                            <h6 class="mb-0">
                                                <i class="fas fa-eye"></i> Vista Previa
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="small text-muted">Así se verá el selector al crear un préstamo:</p>
                                            
                                            <label class="form-label">Frecuencia de Pago</label>
                                            <select class="form-select" id="previewSelectFrecuencias">
                                                <option value="">Seleccione...</option>
                                            </select>

                                            <div class="alert alert-info mt-3 small">
                                                <i class="fas fa-info-circle"></i>
                                                Solo las frecuencias habilitadas aparecerán en este selector.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- TAB: Cuotas --}}
                        <div class="tab-pane fade" id="cuotas" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8">
                                    <h5 class="mb-3">
                                        <i class="fas fa-list-ol"></i> Configurar Opciones de Cuotas
                                    </h5>
                                    <p class="text-muted">Seleccione las opciones de cuotas que estarán disponibles para este tipo de préstamo.</p>

                                    <div id="cuotasList">
                                        @foreach($cuotasPorGrupo as $grupo => $cuotasGrupo)
                                            <div class="grupo-cuotas mb-4">
                                                <h6 class="text-primary mb-3">
                                                    <i class="fas fa-folder"></i>
                                                    {{ $cuotasGrupo->first()->grupo_formateado }}
                                                </h6>
                                                
                                                @foreach($cuotasGrupo as $cuota)
                                                    @php
                                                        $pivotData = $tipoPrestamo->cuotas->firstWhere('id', $cuota->id);
                                                        $habilitado = $pivotData ? $pivotData->pivot->habilitado : false;
                                                    @endphp
                                                    <div class="card mb-2 cuota-item" data-cuota-id="{{ $cuota->id }}">
                                                        <div class="card-body py-2">
                                                            <div class="row align-items-center">
                                                                <div class="col-md-1">
                                                                    <div class="form-check">
                                                                        <input 
                                                                            class="form-check-input cuota-checkbox" 
                                                                            type="checkbox" 
                                                                            id="cuota_{{ $cuota->id }}"
                                                                            {{ $habilitado ? 'checked' : '' }}
                                                                        >
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-8">
                                                                    <label class="form-check-label mb-0 cursor-pointer" for="cuota_{{ $cuota->id }}">
                                                                        <strong>{{ $cuota->numero_cuotas }} cuotas</strong>
                                                                        @if($cuota->descripcion)
                                                                            <span class="text-muted">({{ $cuota->descripcion }})</span>
                                                                        @endif
                                                                    </label>
                                                                </div>
                                                                <div class="col-md-3 text-end">
                                                                    <span class="badge badge-estado {{ $habilitado ? 'bg-success' : 'bg-secondary' }}">
                                                                        {{ $habilitado ? 'Habilitado' : 'Deshabilitado' }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>

                                    <button type="button" class="btn btn-primary mt-3" id="btnGuardarCuotas">
                                        <i class="fas fa-save"></i> Guardar Cuotas
                                    </button>
                                </div>

                                {{-- Vista Previa --}}
                                <div class="col-md-4">
                                    <div class="card bg-light">
                                        <div class="card-header bg-warning text-dark">
                                            <h6 class="mb-0">
                                                <i class="fas fa-eye"></i> Vista Previa
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="small text-muted">Así se verá el selector al crear un préstamo:</p>
                                            
                                            <label class="form-label">Número de Cuotas</label>
                                            <select class="form-select" id="previewSelectCuotas">
                                                <option value="">Seleccione...</option>
                                            </select>

                                            <div class="alert alert-info mt-3 small">
                                                <i class="fas fa-info-circle"></i>
                                                Solo las cuotas habilitadas aparecerán en este selector.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop

@push('css')
<style>
.frecuencia-item, .cuota-item {
    transition: all 0.3s ease;
}

.frecuencia-item:hover, .cuota-item:hover {
    background-color: #f8f9fa;
    transform: translateX(5px);
}

.tab-content {
    min-height: 400px;
}

.grupo-cuotas {
    border-left: 3px solid #0d6efd;
    padding-left: 15px;
    margin-bottom: 20px;
}
</style>
@endpush

@push('js')

<script>
$(document).ready(function() {
    const tipoPrestamoId = {{ $tipoPrestamo->id }};

    // ============================================
    // CÁLCULO DE TASA MENSUAL
    // ============================================
    $('#tasa_anual').on('input', function() {
        const tasaAnual = parseFloat($(this).val()) || 0;
        const tasaMensual = (tasaAnual / 12).toFixed(2);
        $('#tasa_mensual').val(tasaMensual);
    });

    // ============================================
    // GESTIÓN DE FRECUENCIAS
    // ============================================
    
    // Actualizar vista previa de frecuencias
    function actualizarVistaPreviewFrecuencias() {
        const $preview = $('#previewSelectFrecuencias');
        $preview.empty();
        $preview.append('<option value="">Seleccione una frecuencia...</option>');
        
        let count = 0;
        $('.frecuencia-checkbox:checked').each(function() {
            const $item = $(this).closest('.frecuencia-item');
            const frecuenciaId = $item.data('frecuencia-id');
            const frecuenciaNombre = $item.find('strong').text();
            
            $preview.append(`<option value="${frecuenciaId}">${frecuenciaNombre}</option>`);
            count++;
        });

        $('#countFrecuencias').text(count);
    }

    // Cambiar estado de frecuencias
    $('.frecuencia-checkbox').on('change', function() {
        const $badge = $(this).closest('.card-body').find('.badge-estado');
        
        if ($(this).is(':checked')) {
            $badge.removeClass('bg-secondary').addClass('bg-success').text('Habilitado');
        } else {
            $badge.removeClass('bg-success').addClass('bg-secondary').text('Deshabilitado');
        }
        
        actualizarVistaPreviewFrecuencias();
    });

    // Guardar frecuencias
    $('#btnGuardarFrecuencias').on('click', function() {
        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        const frecuenciasSeleccionadas = {};
        let orden = 1;
        
        $('.frecuencia-checkbox').each(function() {
            const frecuenciaId = $(this).closest('.frecuencia-item').data('frecuencia-id');
            const habilitado = $(this).is(':checked');
            
            if (habilitado) {
                frecuenciasSeleccionadas[frecuenciaId] = {
                    habilitado: true,
                    orden: orden++
                };
            }
        });

        $.ajax({
            url: `/api/tipo-prestamo/${tipoPrestamoId}/frecuencias`,
            method: 'POST',
            data: {
                frecuencias: frecuenciasSeleccionadas,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                toastr.success('Frecuencias actualizadas correctamente');
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Frecuencias');
            },
            error: function(xhr) {
                toastr.error('Error al actualizar frecuencias');
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Frecuencias');
            }
        });
    });

    // Inicializar vista previa
    actualizarVistaPreviewFrecuencias();

    // ============================================
    // GESTIÓN DE CUOTAS
    // ============================================
    
    // Actualizar vista previa de cuotas
    function actualizarVistaPreviewCuotas() {
        const $preview = $('#previewSelectCuotas');
        $preview.empty();
        $preview.append('<option value="">Seleccione número de cuotas...</option>');
        
        let count = 0;
        $('.cuota-checkbox:checked').each(function() {
            const $item = $(this).closest('.cuota-item');
            const cuotaId = $item.data('cuota-id');
            const cuotaLabel = $item.find('label strong').text();
            
            $preview.append(`<option value="${cuotaId}">${cuotaLabel}</option>`);
            count++;
        });

        $('#countCuotas').text(count);
    }

    // Cambiar estado de cuotas
    $('.cuota-checkbox').on('change', function() {
        const $badge = $(this).closest('.card-body').find('.badge-estado');
        
        if ($(this).is(':checked')) {
            $badge.removeClass('bg-secondary').addClass('bg-success').text('Habilitado');
        } else {
            $badge.removeClass('bg-success').addClass('bg-secondary').text('Deshabilitado');
        }
        
        actualizarVistaPreviewCuotas();
    });

    // Guardar cuotas
    $('#btnGuardarCuotas').on('click', function() {
        const $btn = $(this);
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Guardando...');

        const cuotasSeleccionadas = {};
        let orden = 1;
        
        $('.cuota-checkbox').each(function() {
            const cuotaId = $(this).closest('.cuota-item').data('cuota-id');
            const habilitado = $(this).is(':checked');
            
            if (habilitado) {
                cuotasSeleccionadas[cuotaId] = {
                    habilitado: true,
                    orden: orden++
                };
            }
        });

        $.ajax({
            url: `/api/tipo-prestamo/${tipoPrestamoId}/cuotas`,
            method: 'POST',
            data: {
                cuotas: cuotasSeleccionadas,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                toastr.success('Cuotas actualizadas correctamente');
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Cuotas');
            },
            error: function(xhr) {
                toastr.error('Error al actualizar cuotas');
                $btn.prop('disabled', false).html('<i class="fas fa-save"></i> Guardar Cuotas');
            }
        });
    });

    // Inicializar vista previa
    actualizarVistaPreviewCuotas();
});

@endpush