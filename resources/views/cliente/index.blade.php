@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Mi Información</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <img src="{{ asset('imagenes/usuarios/'.$persona->imagen) }}" 
                                 class="img-fluid rounded-circle" 
                                 style="width: 150px; height: 150px; object-fit: cover;"
                                 alt="Foto de perfil">
                        </div>
                        <div class="col-md-9">
                            <h5>{{ $persona->nombre }}</h5>
                            <p><strong>Cargo:</strong> {{ $persona->cargo }}</p>
                            <p><strong>Área:</strong> {{ $persona->ceco }}</p>
                            <p><strong>Email:</strong> {{ $persona->email }}</p>
                            <p><strong>Sede:</strong> {{ $persona->nsede }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dispositivos -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="mb-0">Mis Dispositivos</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Categoría</th>
                                    <th>Marca</th>
                                    <th>Modelo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dispositivos as $dispositivo)
                                <tr>
                                    <td>{{ $dispositivo->codigo }}</td>
                                    <td>{{ $dispositivo->categoria }}</td>
                                    <td>{{ $dispositivo->marca }}</td>
                                    <td>{{ $dispositivo->modelo }}</td>
                                    <td>{{ $dispositivo->estado }}</td>
                                    <td>
                                        <button class="btn btn-info btn-sm" 
                                                onclick="verDispositivo({{ $dispositivo->id }})">
                                            Ver Detalles
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Mantenimientos -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="mb-0">Mis Mantenimientos</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Dispositivo</th>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($mantenimientos as $mantenimiento)
                                <tr>
                                    <td>
                                        <small class="font-weight-bold">{{ $mantenimiento->codigo }}</small><br>
                                        <small>{{ $mantenimiento->categoria }} - {{ $mantenimiento->marca }} {{ $mantenimiento->modelo }}</small>
                                    </td>
                                    <td>{{ date('d/m/Y', strtotime($mantenimiento->fecha_mantenimiento)) }}</td>
                                    <td>{{ $mantenimiento->tipo_mantenimiento }}</td>
                                    <td>{{ $mantenimiento->estado_final }}</td>
                                    <td>
                                        <button class="btn btn-info btn-sm" 
                                                onclick="verMantenimiento({{ $mantenimiento->id }})">
                                            Ver Detalles
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Herramientas -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="mb-0">Mis Herramientas</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sistema</th>
                                    <th>Usuario</th>
                                    <th>Link de Acceso</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($herramientas as $herramienta)
                                <tr>
                                    <td>{{ $herramienta->sistema }}</td>
                                    <td>{{ $herramienta->usuario }}</td>
                                    <td>
                                        <a href="{{ $herramienta->link }}" target="_blank" class="btn btn-primary btn-sm">
                                            Acceder
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Accesorios -->
            <div class="card mt-4">
                <div class="card-header">
                    <h4 class="mb-0">Mis Accesorios</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Descripción</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($accesorios as $accesorio)
                                <tr>
                                    <td>{{ $accesorio->nombre }}</td>
                                    <td>{{ $accesorio->descripcion }}</td>
                                    <td>{{ $accesorio->estado }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Dispositivo -->
<div class="modal fade" id="modalDispositivo" tabindex="-1" role="dialog" aria-labelledby="modalDispositivoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDispositivoLabel">Detalles del Dispositivo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="dispositivoDetalles">
                <!-- Los detalles se cargarán aquí -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Mantenimiento -->
<div class="modal fade" id="modalMantenimiento" tabindex="-1" role="dialog" aria-labelledby="modalMantenimientoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMantenimientoLabel">Detalles del Mantenimiento</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="mantenimientoDetalles">
                <!-- Los detalles se cargarán aquí -->
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function verDispositivo(id) {
    $.get('/cliente/dispositivo/' + id, function(data) {
        let html = `
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Código:</strong> ${data.codigo}</p>
                    <p><strong>Categoría:</strong> ${data.categoria}</p>
                    <p><strong>Marca:</strong> ${data.marca}</p>
                    <p><strong>Modelo:</strong> ${data.modelo}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Serial:</strong> ${data.serial}</p>
                    <p><strong>Color:</strong> ${data.color}</p>
                    <p><strong>Estado:</strong> ${data.estado}</p>
                </div>
            </div>
        `;
        $('#dispositivoDetalles').html(html);
        $('#modalDispositivo').modal('show');
    });
}

function verMantenimiento(id) {
    $.get('/cliente/mantenimiento/' + id, function(data) {
        let html = `
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Dispositivo:</strong> ${data.codigo}</p>
                    <p><strong>Categoría:</strong> ${data.categoria}</p>
                    <p><strong>Marca/Modelo:</strong> ${data.marca} ${data.modelo}</p>
                    <p><strong>Serial:</strong> ${data.serial}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Fecha:</strong> ${data.fecha_mantenimiento}</p>
                    <p><strong>Tipo:</strong> ${data.tipo_mantenimiento}</p>
                    <p><strong>Estado Inicial:</strong> ${data.estado_inicial}</p>
                    <p><strong>Estado Final:</strong> ${data.estado_final}</p>
                    <p><strong>Técnico:</strong> ${data.tecnico}</p>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <p><strong>Descripción:</strong></p>
                    <p>${data.descripcion}</p>
                </div>
            </div>
        `;
        $('#mantenimientoDetalles').html(html);
        $('#modalMantenimiento').modal('show');
    });
}
</script>
@endsection 