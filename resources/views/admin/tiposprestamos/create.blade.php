{{-- Formulario para habilitar/deshabilitar frecuencias en un tipo de préstamo --}}
<form id="formFrecuencias">
    <h3>Frecuencias de Pago Disponibles</h3>
    
    @foreach($frecuencias as $frecuencia)
    <div class="form-check">
        <input 
            class="form-check-input" 
            type="checkbox" 
            name="frecuencias[{{ $frecuencia->id }}][habilitado]"
            id="frecuencia_{{ $frecuencia->id }}"
            value="1"
            {{ $frecuencia->pivot && $frecuencia->pivot->habilitado ? 'checked' : '' }}
        >
        <label class="form-check-label" for="frecuencia_{{ $frecuencia->id }}">
            {{ $frecuencia->nombre }}
            <small class="text-muted">
                ({{ $frecuencia->factor_anual }} pagos/año)
            </small>
        </label>
    </div>
    @endforeach
    
    <button type="submit" class="btn btn-primary mt-3">Guardar Frecuencias</button>
</form>
