@extends('adminlte::page')

@section('content_header')
    <h4>Nuevo Préstamo</h4>
@stop

@section('content')

            <form action="{{ url('admin/clientes/create') }}" method="POST" enctype="multipart/form-data">
                @csrf

<div class="row">
    <div class="col-md-12">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Datos del cliente</h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->

            {{-- Buscador Cliente --}}
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        <label for="">Búsqueda del cliente</label><b> (*)</b>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                            </div>
                            <select name="cliente_id" id="" class="form-control select2">
                                <option value="">Busque cliente...</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{$cliente->id}}">{{$cliente->nro_documento.' - '.$cliente->apellido.', '.$cliente->nombre}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                

                <hr>

                {{-- Muestra la Información del Cliente --}}

                <div class="" id="contenido_cliente" style="display: none;">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Nro de Documento del cliente</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id="nro_documento" name="nro_documento" placeholder="Escriba aquí..." disabled="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Nombres del cliente</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Escriba aquí..." disabled="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Apellidos del cliente</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Escriba aquí..." disabled="">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Email del cliente</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Escriba aquí..." disabled="">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>



            </form>


@stop


@section('css')
    <style>
        .select2-container .select2-selection--single {
            height: 40px !important; /* Ajusta la altura total del select */
        }
    </style>
@stop

@section('js')
    <script>
        $('.select2').select2({});
        
        $('.select2').on('change', function () {
            var id = $(this).val();
            //alert(cliente_id);
            if(id){
                $.ajax({
                    url: "{{url('/admin/prestamos/clientes/')}}"+'/'+id,
                    type: 'GET',
                    success: function (cliente) {
                        $('#contenido_cliente').css('display','block');
                        $('#nro_documento').val(cliente.nro_documento);
                        $('#nombre').val(cliente.nombre);
                        $('#apellido').val(cliente.apellido);
                        $('#email').val(cliente.email);
                    },
                    error:function () {
                        alert('No pude obtener la información del cliente');
                    }
                });
            }
        });


    function calcularPrestamo() {
        // Obtener valores
        const montoPrestado = parseFloat(document.getElementById('monto_prestado').value);
        const tasaInteres = parseFloat(document.getElementById('tasa_interes').value) / 100;
        const modalidad = document.getElementById('modalidad').value;
        const nroCuotas = parseFloat(document.getElementById('nro_cuotas').value);

        if (isNaN(montoPrestado) || isNaN(tasaInteres) || isNaN(nroCuotas) || montoPrestado <= 0 || tasaInteres <= 0 || nroCuotas <= 0) {
            alert('Por favor ingresa valores válidos.');
            return;
        }

        // Ajustar la tasa de interés según la modalidad
        let tasaInteresAjustada = 0;

        switch (modalidad) {
            case 'Diario':
                tasaInteresAjustada = tasaInteres / 365; // Suponiendo 30 días en un mes
                break;
            case 'Semanal':
                tasaInteresAjustada = tasaInteres / 4; // Suponiendo 4 semanas en un mes
                break;
            case 'Quincenal':
                tasaInteresAjustada = tasaInteres / 2; // Suponiendo 2 quincenas en un mes
                break;
            case 'Mensual':
                tasaInteresAjustada = tasaInteres; // Tasa mensual directa
                break;
            case 'Anual':
                tasaInteresAjustada = tasaInteres / 12; // Multiplicar por 12 para convertir a mensual
                break;
            default:
                alert('Modalidad no válida.');
                return;
        }

        // Cálculo del interés total
        const interesTotal = montoPrestado * tasaInteresAjustada * nroCuotas;

        // Cálculo del total a pagar
        const totalAPagar = montoPrestado + interesTotal;

        // Cálculo de la cuota fija
        const cuota = totalAPagar / nroCuotas;

        $('#monto_cuota').val(cuota.toFixed(2));
        $('#monto_final').val(totalAPagar.toFixed(2));

        // Mostrar los resultados en el HTML
        /* alert('Resultado del Préstamo:
                Monto Prestado: $'+montoPrestado+
                Modalidad: '+modalidad+
                Número de Cuotas: '+nroCuotas+
                Tasa de Interés Ajustada: $'+(tasaInteresAjustada * 100).toFixed(2))+%
                Cuota por Pagar: $'+(cuota.toFixed(2))+
                Total a Pagar: $'+(totalAPagar.toFixed(2)) */
    }
</script>
@stop