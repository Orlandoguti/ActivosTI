<template>
    <main class="main"> 
     <section class="full-width header-well">
                    <div class="full-width header-well-icon">
                       <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
                    </div>
                    <div class="full-width header-well-text" style="text-align: center;">
                        <p class="text-GT Eesti Pro Display Bold">
                            INFORMACION DEL PERSONAL
                        </p>
                    </div>
            </section>
        <div class="container-fluid">   
                <div class="row">
                <div class="col-md-12">
                    <div class="main-card mb-3 card"> 
                                                   
                    <template v-if="listado==1">
                    <div class="card-header"> USUARIOS
                        <div class="btn-actions-pane-right"> 
                            <div class="input-group"> 
                            <select class="form-select col-md-3" v-model="criterio">
                                  <option value="nombre">Nombre</option>    
                                  <option value="cargo">Cargo</option>
                                  <option value="nsede">Sede</option>
                                  <option value="jerarquia">Jerarquia</option>
                                  <option value="interno">Interno</option>
                                  <option value="ceco">CeCo</option>
                                  <option value="email">Email</option>
                                  <option value="celular">Celular</option>
                                </select>
                                <input type="text" v-model="buscar" @keyup.enter="listarPersona(1,buscar,criterio)" class="form-control" placeholder="Texto a buscar">
                            <button type="submit" @click="listarPersona(1,buscar,criterio)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button> 
                            <button type="button" @click="abrirModal('usuario','registrar')" class="btn btn-secondary float-right">
                                <i class="fa fa-plus"></i>&nbsp;Nuevo Usuario
                            </button>
                        </div>                        
                        </div>
                    </div>
                    </template>
                    <template v-if="listado==1">
                        <div class="table-responsive" style="text-align: center;">
                            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                <thead>
                                    <tr>                                  
                                        <th>Nombre</th>
                                        <th>Cargo</th>
                                        <th>Sede</th>
                                        <th>CeCo</th>
                                        <th>Jerarquia</th>
                                        <th>Movil</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th class="mdl-data-table__cell--non-numeric">Opciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="persona in personas" :key="persona.id">
                                        <td v-text="persona.nombre"></td>
                                        <td v-text="persona.cargo"></td>
                                        <td v-text="persona.nsede"></td>
                                        <td v-text="persona.ceco"></td>
                                        <td v-text="persona.jerarquia"></td>
                                        <td v-text="persona.celular"></td>
                                        <td v-text="persona.email"></td>
                                        <td v-text="persona.nroles"></td>                                    
                                        <td>
                                            <button type="button" @click="abrirModal('usuario','actualizar',persona)" class="btn btn-warning btn-sm">
                                              <i class="fa fa-pencil"></i>
                                            </button> &nbsp;
                                            <button type="button" @click="verDetalles(persona)" class="btn btn-info btn-sm">
                                              <i class="fa fa-eye"></i>
                                            </button> &nbsp;
                                            <template v-if="persona.condicion">
                                                <button type="button" class="btn btn-danger btn-sm" @click="desactivarUsuario(persona.id)">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </template>
                                            <template v-else>
                                                <button type="button" class="btn btn-success btn-sm" @click="activarUsuario(persona.id)">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                            </template>
                                        </td>
                                    </tr>                                
                                </tbody>
                            </table>
                        </div> 
                        <div class="d-block text-center card-footer">
                        <nav>
                                <ul class="pagination">
                                    <li class="page-item" v-if="pagination.current_page > 1">
                                        <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1,buscar,criterio)">Ant</a>
                                    </li>
                                    <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                                        <a class="page-link" href="#" @click.prevent="cambiarPagina(page,buscar,criterio)" v-text="page"></a>
                                    </li>
                                    <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                                        <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1,buscar,criterio)">Sig</a>
                                    </li>
                                </ul>
                            </nav>  
                    </div>                   
                    </template>
                    <template v-else-if="listado==2">
                        <div class="card-body">
                            <div class="row">
                                <!-- Información Personal -->
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 style="text-align: center; padding: 0.5%; border: double;" class="card-title">Información Personal</h5>
                                            <div class="row">                                                
                                                    <div class="col-md-4 text-center">
                                                        <img
                                                            :src="personaSeleccionada.imagen ? '/imagenes/usuarios/' + personaSeleccionada.imagen : '/imagenes/usuarios/usuario.png'"
                                                            @error="e => e.target.src = '/imagenes/usuarios/usuario.png'"
                                                            class="rounded-circle"
                                                            width="200"
                                                            height="200"
                                                            alt="Foto del usuario"
                                                            />
                                                        <h4 class="mt-3">{{ personaSeleccionada.nombre }}</h4>
                                                        <p class="text-muted">{{ personaSeleccionada.cargo }}</p>
                                                    </div>
                                                    
                                                <div class="col-md-4" style=" align-content: center;">
                                                    <p><strong>Rol:</strong> {{ personaSeleccionada.nroles }}</p>
                                                    <p><strong>Jerarquía:</strong> {{ personaSeleccionada.jerarquia }}</p>                                                    
                                                    <p><strong>Email:</strong> {{ personaSeleccionada.email }}</p>
                                                    <p><strong>Celular:</strong> {{ personaSeleccionada.celular }}</p>
                                                </div>
                                                <div class="col-md-4" style=" align-content: center;">
                                                    <p><strong>Área:</strong> {{ personaSeleccionada.ceco }}</p>
                                                    <p><strong>Interno  :</strong> {{ personaSeleccionada.interno === 'null' || personaSeleccionada.interno === null ? 'Sin Interno' : personaSeleccionada.interno }}</p>
                                                    <p><strong>Sede:</strong> {{ personaSeleccionada.nsede }}</p>
                                                    <p><strong>Fecha de Registro:</strong> {{ personaSeleccionada.fecha_ingreso }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                                
                            <!-- Dispositivos Asignados -->
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 style="text-align: center; padding: 0.5%; border: double;" class="card-title">Dispositivos Asignados</h5>
                                            <div class="row">                                                    
                                                <div class="table-responsive" style="text-align: center;">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Imagen</th>
                                                                <th>Código</th>
                                                                <th>Marca</th>
                                                                <th>Modelo</th>
                                                                <th>Categoría</th>
                                                                <th>Fecha Mantenimiento</th>
                                                                <th>Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="personaSeleccionada.dispositivos.length > 0">
                                                            <tr  v-for="dispositivo in personaSeleccionada.dispositivos" :key="dispositivo.id">
                                                                <td>
                                                                    <img v-if="dispositivo.imagen" :src="'/imagenes/dispositivos/' + dispositivo.imagen" width="50" height="50" alt="Imagen">
                                                                    <span v-else>-</span>
                                                                </td>
                                                                <td>{{ dispositivo.codigo }}</td>
                                                                <td>{{ dispositivo.marca }}</td>
                                                                <td>{{ dispositivo.modelo }}</td>
                                                                <td>{{ dispositivo.categoria }}</td>
                                                                <td style="color: red;">{{ dispositivo.fecha_mantenimiento_proximo }}</td>
                                                                <td>
                                                                    <button class="btn btn-info btn-sm" @click="verDispositivo(dispositivo)">
                                                                        <i class="fa fa-eye"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody v-else>
                                                            <tr>
                                                                <td colspan="7" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay dispositivos asignados</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div> <!-- Herramientas Asignadas -->
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 style="text-align: center; padding: 0.5%; border: double;" class="card-title">Herramientas Asignadas</h5>
                                            <div class="row">                                                    
                                                <div class="table-responsive" style="text-align: center;">
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Link</th>
                                                                <th>Sistema</th>
                                                                <th>Usuario</th>
                                                                <th>Contraseña</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="personaSeleccionada.herramientas.length > 0">
                                                            <tr v-for="herramienta in personaSeleccionada.herramientas" :key="herramienta.id">                                                                
                                                                <td>
                                                                    <span v-for="(link, index) in herramienta.link.split('\n')" :key="index">
                                                                        <a style="text-decoration: underline !important;" :href="link" target="_blank" class="link-subrayado">{{ link }}</a>
                                                                        <br>
                                                                    </span>
                                                                </td>
                                                                <td>{{ herramienta.sistema }}</td>
                                                                <td>{{ herramienta.acceso_user }}</td>
                                                                <td>{{ herramienta.acceso_pass }}</td>                                                                
                                                            </tr>
                                                        </tbody>
                                                        <tbody v-else>
                                                            <tr>
                                                                <td colspan="4" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay herramientas asignadas</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <!-- Accesorios/Asignados -->
                            <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 style="text-align: center; padding: 0.5%; border: double;" class="card-title">Accesorios Asignados</h5>
                                            <div class="row">                                                    
                                                <div class="table-responsive" style="text-align: center;">                                                  
                                                    <table class="table table-hover">
                                                        <thead>
                                                            <tr>
                                                                <th>Imagen</th>
                                                                <th>Nombre</th>
                                                                <th>Codigo</th>
                                                                <th>Descripción</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="personaSeleccionada.accesorios.length > 0">
                                                            <tr v-for="accesorio in personaSeleccionada.accesorios" :key="accesorio.id">
                                                                <td>
                                                                    <img v-if="accesorio.imagen" :src="'/imagenes/accesorios/' + accesorio.imagen" width="50" height="50" alt="Imagen">
                                                                    <span v-else>-</span>
                                                                </td>
                                                                <td>{{ accesorio.nombre }}</td>
                                                                <td>{{ accesorio.codigo }}</td>
                                                                <td>{{ accesorio.descripcion }}</td>
                                                            </tr>
                                                        </tbody>
                                                        <tbody v-else>
                                                            <tr>
                                                                <td colspan="4" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay accesorios asignados</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>
                            <!-- Historial de Mantenimientos -->
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 style="text-align: center; padding: 0.5%; border: double;" class="card-title">Historial de Mantenimientos</h5>
                                    <div class="table-responsive" style="text-align: center;">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>Dispositivo</th>
                                                    <th>Tipo</th>
                                                    <th>Estado Final</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="personaSeleccionada.mantenimientos.length > 0">
                                                <tr v-for="mantenimiento in personaSeleccionada.mantenimientos" :key="mantenimiento.id">
                                                    <td>{{ mantenimiento.fecha_mantenimiento }}</td>
                                                    <td>
                                                        <small style="font-weight: bold;">{{ mantenimiento.codigo }}</small>
                                                        <br>
                                                        <small>{{ mantenimiento.categoria }} - {{ mantenimiento.marca }} {{ mantenimiento.modelo }}</small>
                                                        <br>
                                                        <small>S/N: {{ mantenimiento.serial }} </small>
                                                    </td>
                                                    <td>{{ mantenimiento.tipo_mantenimiento }}</td>
                                                    <td>{{ mantenimiento.estado_final }}</td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm" @click="verMantenimiento(mantenimiento)">
                                                            <i class="fa fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <td colspan="5" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay mantenimientos realizados</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" style="text-align: center;">
                                    <button type="button" @click="ocultarDetalle()" class="btn btn-primary">Cerrar</button>
                                    <button type="button" @click="imprimirPDF" class="btn btn-secondary">
                                        <i class="fa fa-print"></i> Imprimir
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else-if="listado==3">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 text-center mb-4">
                                    <img v-if="dispositivoSeleccionado.imagen" :src="'/imagenes/dispositivos/' + dispositivoSeleccionado.imagen" width="200" height="200" alt="Imagen del dispositivo">
                                    <span v-else>-</span>
                                    <h4 class="mt-3">{{ dispositivoSeleccionado.codigo }}</h4>
                                    <p class="text-muted">{{ dispositivoSeleccionado.marca }} {{ dispositivoSeleccionado.modelo }}</p>
                                </div>
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Información del Dispositivo</h5>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Categoría:</strong> {{ dispositivoSeleccionado.categoria }}</p>
                                                    <p><strong>Estado:</strong> {{ dispositivoSeleccionado.estado }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Serie:</strong> {{ dispositivoSeleccionado.serial }}</p>
                                                    <p><strong>Ubicación:</strong> {{ dispositivoSeleccionado.ubicacion }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12" style="text-align: center;">
                                    <button type="button" @click="ocultarDetalle()" class="btn btn-primary">Volver</button>
                                </div>
                            </div>
                        </div>
                    </template>
                    </div>
                </div>
                          </div>
                <!-- Fin ejemplo de tabla Listado -->  
            <!--Inicio del modal agregar/actualizar-->
            <div ref="modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" @click.self="cerrarModal">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>{{ tituloModal }}</h5>
                            <button type="button" class="close" @click="cerrarModal()">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="main-card mb-3 card">                                
                                <div class="card-body">  
                            <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Nombre:
                                        <input type="text" v-model="nombre" class="form-control" placeholder="Ingrese Nombre del Usuario" :class="{'is-valid': wasValidated && campoValido(nombre), 'is-invalid': wasValidated && !campoValido(nombre)}">
                                    </legend>
                                    </div><div class="col-md-6">
                                        <legend class="text-condensedLight2">
                                            <i class="zmdi zmdi-border-color"></i> &nbsp; Email:
                                            <input
                                                type="email"
                                                v-model="email"
                                                class="form-control"
                                                placeholder="Ingrese Email del Usuario"
                                                :class="{
                                                    'is-valid': wasValidated && campoValido(email, 'email'),
                                                    'is-invalid': wasValidated && !campoValido(email, 'email')
                                                }"
                                            />
                                            <div v-if="wasValidated && !campoValido(email, 'email')" class="invalid-feedback d-block">
                                                Por favor, ingrese un correo electrónico válido.
                                            </div>
                                        </legend>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                        
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Rol:
                                        <select class="form-select" v-model="idrol" :class="{'is-valid': wasValidated && campoValido(idrol), 'is-invalid': wasValidated && !campoValido(idrol)}">
                                            <option value="" disabled selected>Seleccione el Rol</option>
                                            <option v-for="option in arrayRol" :key="option.id" :value="option.id">{{ option.nombre }}</option>
                                        </select>
                                    </legend>
                                    </div>   
                                     <div class="col-md-6">
                                         <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Celular:
                                        <input type="number" v-model="celular" class="form-control" placeholder="Ingrese Celular del Usuario" :class="{'is-valid': wasValidated && campoValido(celular), 'is-invalid': wasValidated && !campoValido(celular)}">
                                    </legend>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Area:
                                        <select class="form-select" v-model="ceco" :class="{'is-valid': wasValidated && campoValido(ceco), 'is-invalid': wasValidated && !campoValido(ceco)}">
                                            <option value="" disabled selected>Seleccione el Area</option>
                                            <option v-for="option in arrayCeco" :key="option.ceco" :value="option.ceco">{{ option.ceco }}</option>
                                        </select>
                                    </legend>
                                    </div>
                                    <div class="col-md-6">
                                        <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Cargo:
                                        <input type="text" v-model="cargo" class="form-control" placeholder="Ingrese Cargo del Usuario" :class="{'is-valid': wasValidated && campoValido(cargo), 'is-invalid': wasValidated && !campoValido(cargo)}">
                                    </legend>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Jerarquia:
                                        <select class="form-select" v-model="jerarquia" :class="{'is-valid': wasValidated && campoValido(jerarquia), 'is-invalid': wasValidated && !campoValido(jerarquia)}">
                                            <option value="" disabled selected>Seleccione la Jerarquia</option>
                                            <option v-for="option in arrayJerarquia" :key="option.jerarquia" :value="option.jerarquia" v-if="option.jerarquia != null">{{ option.jerarquia }}</option>
                                        </select>
                                    </legend>
                                    </div>
                                    <div class="col-md-6">
                                        <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Interno:
                                        <input type="number" v-model="interno" class="form-control" placeholder="Ingrese Interno del Usuario">
                                    </legend>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">                                 
                                    <div class="col-md-12">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Imagen:
                                            <input type="file" class="form-control" @change="obtimage" ref="fileInput">
                                            </legend>
                                    </div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-12">                                          
                                        <figure style="text-align: center; margin-top: 2%;">
                                            <img
                                                class="rounded-circle"
                                                width="200"
                                                height="200"
                                                :src="imagenm"
                                                @error="e => e.target.src = '/imagenes/usuarios/usuario.png'"
                                                alt="Foto del Producto"
                                                />
                                        </figure>
                                    </div>
                                </div>
                                </div>
                                <div class="modal-footer" style="place-content: center;">
                                    <button type="button" class="btn btn-secondary" @click="cerrarModal()">Cerrar</button>
                                    <button type="button" v-if="tipoAccion==1" class="btn btn-primary" @click="registrarPersona()">Guardar</button>
                                    <button type="button" v-if="tipoAccion==2" class="btn btn-primary" @click="actualizarPersona()">Actualizar</button>
                                </div>
                            </form>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Fin del modal-->
            </div>

            <!-- Modal Dispositivo -->
            <div ref="modalDispositivo" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="modalDispositivoLabel" aria-hidden="true" @click.self="cerrarModalDispositivo">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Detalle del Dispositivo</h5>
                            <button type="button" class="close" @click="cerrarModalDispositivo()">&times;</button>
                        </div>
                        <div class="modal-body" v-if="dispositivoSeleccionado">
                            <div class="text-center mb-3">
                                <img :src="dispositivoSeleccionado.imagen ? '/imagenes/dispositivos/' + dispositivoSeleccionado.imagen : '/imagenes/dispositivos/default.png'" width="200" height="200" alt="Imagen del dispositivo">
                            </div>
                            <div class="text-center mb-2">
                                <h4 class="mt-1">{{ dispositivoSeleccionado.codigo }}</h4>
                                <p class="text-muted">{{ dispositivoSeleccionado.marca }} / {{ dispositivoSeleccionado.modelo }}</p>
                            </div>
                            <div style="border: ridge;"><h5 style="font-weight: bold; text-align: center; border-bottom: ridge;">Información del Dispositivo</h5>
                                <div class="row" style="text-align: center;">
                                    <div class="col-md-6" style="padding-left: 3%;">
                                        <p><strong>Categoría:</strong> {{ dispositivoSeleccionado.categoria }}</p>                                        
                                        <p><strong>Serie:</strong> {{ dispositivoSeleccionado.serial }}</p>
                                        <p><strong>Descripción:</strong> {{ dispositivoSeleccionado.descripcion }}</p>
                                    </div>
                                    <div class="col-md-6" style="padding-right: 3%;">
                                        <p><strong>Color:</strong> {{ dispositivoSeleccionado.color }}</p>
                                        <p><strong>Estado:</strong> {{ dispositivoSeleccionado.estado }}</p>
                                        <p><strong>Fecha Mantenimiento:</strong> {{ dispositivoSeleccionado.fecha_mantenimiento_proximo }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal accesorio -->
            <div ref="modalHerramienta" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="modalHerramientaLabel" aria-hidden="true" @click.self="cerrarModalHerramienta">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Detalle del Accesorio</h5>
                            <button type="button" class="close" @click="cerrarModalHerramienta()">&times;</button>
                        </div>
                        <div class="modal-body" v-if="accesorioSeleccionado">
                            <div class="text-center mb-3">
                                <h4 class="mt-1">{{ accesorioSeleccionado.nombre }}</h4>
                                <p class="text-muted">{{ accesorioSeleccionado.descripcion }}</p>
                            </div>
                            <div>
                                <h5>Información del Accesorio</h5>
                                <p><strong>Estado:</strong> {{ accesorioSeleccionado.estado }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Mantenimiento -->
            <div ref="modalMantenimiento" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="modalMantenimientoLabel" aria-hidden="true" @click.self="cerrarModalMantenimiento">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Detalle del Mantenimiento</h5>
                            <button type="button" class="close" @click="cerrarModalMantenimiento()">&times;</button>
                        </div>
                        <div class="modal-body">
                            <template v-if="mantenimientoSeleccionado">
                                <div class="modal-body" style="text-align: center;">
                                    <div class="row" style="border: ridge;">
                                        <div class="col-md-6">
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Dispositivo</h5>
                                        <p><strong>Código:</strong> {{ mantenimientoSeleccionado.codigo }}</p>
                                        <p><strong>Marca:</strong> {{ mantenimientoSeleccionado.marca }}</p>
                                        <p><strong>Modelo:</strong> {{ mantenimientoSeleccionado.modelo }}</p>
                                        <p><strong>Categoría:</strong> {{ mantenimientoSeleccionado.categoria }}</p>
                                        </div>
                                        <div class="col-md-6">
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Mantenimiento</h5>
                                        <p><strong>Tipo:</strong> {{ mantenimientoSeleccionado.tipo_mantenimiento }}</p>
                                        <p><strong>Próximo Mantenimiento:</strong>{{ mantenimientoSeleccionado.fecha_mantenimiento_proximo }}</p>
                                        <p><strong>Estado Inicial:</strong> {{ mantenimientoSeleccionado.estado_inicial }}</p>
                                        <p><strong>Estado Final:</strong> {{ mantenimientoSeleccionado.estado_final }}</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border: ridge;">
                                        <div class="col-md-6">
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Mantenimiento Preventivo</h5>
                                        <div v-if="mantenimientoSeleccionado.mantenimiento_preventivo">
                                            <ul>
                                            <li v-for="(item, index) in JSON.parse(mantenimientoSeleccionado.mantenimiento_preventivo)" :key="index">
                                                {{ item }}
                                            </li>
                                            </ul>
                                        </div>
                                        <p v-else>No se realizó mantenimiento preventivo</p>
                                        </div>                                        
                                        <div class="col-md-6">
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Mantenimiento Correctivo</h5>
                                        <div v-if="mantenimientoSeleccionado.mantenimiento_correctivo">
                                            <ul>
                                            <li v-for="(item, index) in JSON.parse(mantenimientoSeleccionado.mantenimiento_correctivo)" :key="index">
                                                {{ item }}
                                            </li>
                                            </ul>
                                        </div>
                                        <p v-else>No se realizó mantenimiento correctivo</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border: ridge;">
                                        <div class="col-md-12">
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Repuestos Utilizados</h5>
                                        <div v-if="mantenimientoSeleccionado.repuestos && JSON.parse(mantenimientoSeleccionado.repuestos).length > 0">
                                            <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                <th>Componente</th>
                                                <th>Detalle/Código</th>
                                                <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(repuesto, index) in JSON.parse(mantenimientoSeleccionado.repuestos)" :key="index">
                                                <td>{{ repuesto.componente }}</td>
                                                <td>{{ repuesto.detalle_codigo }}</td>
                                                <td>{{ repuesto.estado_componente }}</td>
                                                </tr>
                                            </tbody>
                                            </table>
                                        </div>
                                        <p v-else>No se registraron repuestos en este mantenimiento</p>
                                        </div>
                                    </div>
                                    <div class="row mt-3" style="border: ridge;">
                                        <div class="col-md-12">
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Observaciones Técnicas</h5>
                                        <p>{{ mantenimientoSeleccionado.observaciones_tecnicas }}</p>
                                        </div>
                                    </div>
                                    </div>
                            </template>
                            <template v-else>
                                <div class="alert alert-warning text-center">No hay información de mantenimiento disponible.</div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
            <div ref="modalLoading" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" v-show="loadingPdf">
                <div class="modal-dialog modal-dialog-centered" style="display:flex;align-items:center;justify-content:center; box-shadow: none; border: none;">
                    <div class="modal-content" style="background:transparent !important;box-shadow:none !important;border:none !important;display:flex;align-items:center;justify-content:center;">
                        <div class="spinner-circulo"></div>
                        <div style="color:white;font-size:22px;font-weight:bold;margin-left:30px;">Generando PDF...</div>
                    </div>
                </div>
            </div>
        </main>
</template>

<script>
import $ from 'jquery';

export default {
    data (){
        return {
            loadingPdf: false,
            wasValidated: false,
            listado: 1,
            interno:'',
            personaSeleccionada: null,
            ceco:'',
            jerarquia:'',
            celular:'',
            cargo:'',
            idpersona:0,
            idrol:0,
            nombre:'',
            email:'',
            foto:'',
            imagen:'',
            imagenmin:'',
            personas:[],
            modal:0,
            tituloModal:'',
            tipoAccion:0,
            errorPersona:0,
            errorMostrarMsjPersona:[],
            pagination : {
                'total' : 0,
                'current_page' : 0,
                'per_page' : 0,
                'last_page' : 0,
                'from' : 0,
                'to' : 0,
            },
            offset : 3,
            criterio : 'nombre',
            buscar : '',
            arrayPersona : [],
            arrayCeco : [],
            arrayJerarquia : [],
            arrayCargo : [],
            arrayRol : [],
            dispositivoSeleccionado: null,
            mantenimientoSeleccionado: null,
            accesorioSeleccionado: null,
            modalDispositivoVisible: false,
            modalMantenimientoVisible: false,
        }
    },
    computed:{
        isActived: function(){
            return this.pagination.current_page;
        },
        pagesNumber: function() {
            if(!this.pagination.to) {
                return [];
            }
            
            var from = this.pagination.current_page - this.offset; 
            if(from < 1) {
                from = 1;
            }

            var to = from + (this.offset * 2); 
            if(to >= this.pagination.last_page){
                to = this.pagination.last_page;
            }  

            var pagesArray = [];
            while(from <= to) {
                pagesArray.push(from);
                from++;
            }
            return pagesArray;             
        },
        imagenm(){
            return this.imagenmin;
        }
    },
    methods : {        
        campoValido(valor, tipo = null) {
            if (typeof valor === 'number') return valor > 0;

            const str = valor?.toString().trim();
            if (!str || str.length === 0) return false;

            if (tipo === 'email') {
                const regexEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return regexEmail.test(str);
            }
            return true;
        },
        listarPersona (page,buscar,criterio){
            let me=this;
            var url= '/user?page=' + page + '&buscar='+ buscar + '&criterio='+ criterio;
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.personas = respuesta.personas.data;
                me.pagination = respuesta.pagination;
            })
            .catch(function (error) {
                console.log(error);
            }); 
        },
        selectCeco(){
            let me=this;
            var url= '/ceco/selectCeco';
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.arrayCeco = respuesta.cecos;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        selectJerarquia(){
            let me=this;
            var url= '/jerarquia/selectJerarquia';
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.arrayJerarquia = respuesta.jerarquias;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        
        selectCargo(){
            let me=this;
            var url= '/cargo/selectCargo';
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.arrayCargo = respuesta.cargos;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        
        selectRol(){
            let me=this;
            var url= '/rol/selectRol';
            axios.get(url).then(function (response) {
                var respuesta= response.data;
                me.arrayRol = respuesta.roles;
            })
            .catch(function (error) {
                console.log(error);
            });
        },
        cambiarPagina(page,buscar,criterio){
            let me = this;
            me.pagination.current_page = page;
            me.listarPersona(page,buscar,criterio);
        },
        obtimage(e){
            let file = e.target.files[0];
            this.imagen = file;
            this.cargarImagen(file);
        },
        cargarImagen(file){
            let reader = new FileReader();
            reader.onload = (e) =>{
                this.imagenmin = e.target.result;
            }
            reader.readAsDataURL(file);
        },
        registrarPersona(){
            this.wasValidated = true;
         // Validar campos requeridos
         if (!this.campoValido(this.nombre) || 
                    !this.campoValido(this.email, 'email') || 
                    !this.campoValido(this.ceco) || 
                    !this.campoValido(this.jerarquia) || 
                    !this.campoValido(this.cargo) ||  
                    !this.campoValido(this.idrol)) {
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos Requeridos',
                        text: 'Por favor complete todos los campos obligatorios',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Registrar!',
                    text: "Estás Seguro de Registrar este Usuario?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
            
            let me = this;
            let formData = new FormData();
            formData.append('nombre', this.nombre);
            formData.append('celular', this.celular);
            formData.append('email', this.email);
            formData.append('ceco', this.ceco);
            formData.append('jerarquia', this.jerarquia);
            formData.append('cargo', this.cargo);
            formData.append('interno', this.interno);
            formData.append('idrol', this.idrol);
            formData.append('imagen', this.imagen);

            axios.post('/user/registrar',formData).then(function (response) {
                me.cerrarModal();
                me.listarPersona(1,'','nombre');
                Swal.fire(
                  'Registrado!',
                  'El Usuario ha sido registrado con éxito.',
                  'success'
                  )
            }).catch(function (error) {
                console.log(error);
            }); 
        }
    });
        },
        actualizarPersona(){
           
            this.wasValidated = true;
         // Validar campos requeridos
         if (!this.campoValido(this.nombre) || 
                    !this.campoValido(this.email, 'email') || 
                    !this.campoValido(this.ceco) || 
                    !this.campoValido(this.jerarquia) || 
                    !this.campoValido(this.cargo) || 
                    !this.campoValido(this.idrol)) {
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos Requeridos',
                        text: 'Por favor complete todos los campos obligatorios',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Actualizar!',
                    text: "Estás Seguro de Actualizar este Usuario?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Actualizar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 

            let me = this;
            let formData = new FormData();
            formData.append('id', this.idpersona);
            formData.append('nombre', this.nombre);
            formData.append('celular', this.celular);
            formData.append('email', this.email);
            formData.append('ceco', this.ceco);
            formData.append('jerarquia', this.jerarquia);
            formData.append('cargo', this.cargo);
            formData.append('interno', this.interno);
            formData.append('idrol', this.idrol);
            formData.append('imagen', this.imagen);

            axios.post('/user/actualizar',formData).then(function (response) {
                me.cerrarModal();
                me.listarPersona(1,'','nombre');
                Swal.fire(
                  'Actualizado!',
                  'El Usuario ha sido actualizado con éxito.',
                  'success'
                  )
            }).catch(function (error) {
                console.log(error);
            }); 
        }
    });
        },
        desactivarUsuario(id){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn2 btn-success',
                    cancelButton: 'btn2 btn-danger'
                },
                buttonsStyling: false
            });
            
            swalWithBootstrapButtons.fire({
                title: '¿Está seguro de desactivar este usuario?',
                text: "Si desactiva el usuario, no podrá acceder al sistema",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, desactivar',
                cancelButtonText: 'No, cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    let me = this;
                    axios.put('/user/desactivar',{
                        'id': id
                    }).then(function (response) {
                        me.listarPersona(1,'','nombre');
                        swalWithBootstrapButtons.fire(
                            'Desactivado!',
                            'El registro ha sido desactivado con éxito.',
                            'success'
                        )
                    }).catch(function (error) {
                        console.log(error);
                    });
                } else if (
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    swalWithBootstrapButtons.fire(
                        'Cancelado',
                        'El registro no fue desactivado',
                        'error'
                    )
                }
            }) 
        },
        activarUsuario(id){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn2 btn-success',
                    cancelButton: 'btn2 btn-danger'
                },
                buttonsStyling: false
            });
            
            swalWithBootstrapButtons.fire({
                title: '¿Está seguro de activar este usuario?',
                text: "Si activa el usuario, podrá acceder al sistema",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, activar',
                cancelButtonText: 'No, cancelar',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    let me = this;
                    axios.put('/user/activar',{
                        'id': id
                    }).then(function (response) {
                        me.listarPersona(1,'','nombre');
                        swalWithBootstrapButtons.fire(
                            'Activado!',
                            'El registro ha sido activado con éxito.',
                            'success'
                        )
                    }).catch(function (error) {
                        console.log(error);
                    });
                } else if (
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    swalWithBootstrapButtons.fire(
                        'Cancelado',
                        'El registro no fue activado',
                        'error'
                    )
                }
            }) 
        },
        cerrarModal(){
            const modal = this.$refs.modal;
            modal.classList.remove('mostrar');
            this.tituloModal='';
            this.nombre='';
            this.email='';
            this.celular='';
            this.cargo='';
            this.ceco='';
            this.interno='';
            this.jerarquia='';
            this.idrol='';
            this.imagen='';
            this.imagenmin = '/imagenes/usuarios/usuario.png';
            this.tipoAccion = 1;
            this.wasValidated = false;
          if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
            this.listarPersona(1,'','nombre');
        },
        openModal() {
            const modal = this.$refs.modal;
            document.body.appendChild(modal);
            modal.classList.add('mostrar');
        },
        abrirModal(modelo, accion, data = []){
          switch(modelo){
              case "usuario":
                {                        
                this.selectCeco();
                this.selectJerarquia();
                this.selectRol();
                  switch(accion){
                      case 'registrar':
                      {
                        this.openModal(); 
                          this.tituloModal = 'Registrar Usuario';
                          this.nombre=''; 
                          this.email='';
                          this.celular='';
                          this.cargo='';
                          this.ceco='';
                          this.interno='';
                          this.jerarquia='';
                          this.idrol='';
                          this.imagen = '';
                          this.imagenmin = '/imagenes/usuarios/usuario.png';
                          this.tipoAccion = 1;
                          break;
                      }
                      case 'actualizar':
                      {
                          //console.log(data);
                          this.openModal(); 
                          this.tituloModal='Actualizar Usuario';
                          this.tipoAccion=2;
                          this.idpersona=data['id'];
                          this.nombre=data['nombre'];
                          this.email=data['email'];
                          this.celular=data['celular'];
                          this.cargo=data['cargo'];
                          this.ceco=data['ceco'];   
                          this.interno=data['interno'];
                          this.jerarquia=data['jerarquia'];
                          this.idrol=data['idrol'];
                          this.imagen=data['imagen'];
                          this.imagenmin = data['imagen'] ? '/imagenes/usuarios/' + data['imagen'] : '/imagenes/usuarios/usuario.png';
                          break;
                      }
                  }
              }
          }
        },    

        verDetalles(persona) {
            this.personaSeleccionada = persona;
            axios.get(`/user/${persona.id}/detalles`).then(response => {
                this.personaSeleccionada.dispositivos = response.data.dispositivos;
                this.personaSeleccionada.mantenimientos = response.data.mantenimientos;
                this.personaSeleccionada.herramientas = response.data.herramientas;
                this.personaSeleccionada.accesorios = response.data.accesorios;
                this.listado = 2;
            }).catch(error => {
                console.error('Error al cargar detalles:', error);
            });
        },
        ocultarDetalle() {
            this.listado = 1;
        },
        openModalDispositivo() {
            const modal = this.$refs.modalDispositivo;
            document.body.appendChild(modal);
            modal.classList.add('mostrar');
        },
        cerrarModalDispositivo() {
            const modal = this.$refs.modalDispositivo;
            modal.classList.remove('mostrar');
        },
        openModalHerramienta() {
            const modal = this.$refs.modalHerramienta;
            document.body.appendChild(modal);
            modal.classList.add('mostrar');
        },
        cerrarModalHerramienta() {
            const modal = this.$refs.modalHerramienta;
            modal.classList.remove('mostrar');
        },
        verDispositivo(dispositivo) {
            this.dispositivoSeleccionado = dispositivo && typeof dispositivo === 'object' ? dispositivo : null;
            this.$nextTick(() => {
                this.openModalDispositivo();
            });
        },
        verHerramienta(accesorio) {
            this.accesorioSeleccionado = accesorio && typeof accesorio === 'object' ? accesorio : null;
            this.$nextTick(() => {
                this.openModalHerramienta();
            });
        },
        openModalMantenimiento() {
            const modal = this.$refs.modalMantenimiento;
            document.body.appendChild(modal);
            modal.classList.add('mostrar');
        },
        cerrarModalMantenimiento() {
            const modal = this.$refs.modalMantenimiento;
            modal.classList.remove('mostrar');
        },
        verMantenimiento(mantenimiento) {
            this.mantenimientoSeleccionado = mantenimiento && typeof mantenimiento === 'object' ? mantenimiento : null;
            this.$nextTick(() => {
                this.openModalMantenimiento();
            });
        },
        imprimirPDF() {
            this.loadingPdf = true;
            this.$nextTick(() => {
                const modal = this.$refs.modalLoading;
                if (modal) {
                    document.body.appendChild(modal);
                    modal.classList.add('mostrar');
                }
            });
            const url = `/usuario/pdf/${this.personaSeleccionada.id}`;
            axios.get(url, { responseType: 'blob' })
                .then(response => {
                    const pdfBlob = new Blob([response.data], { type: 'application/pdf' });
                    const pdfUrl = URL.createObjectURL(pdfBlob);
                    window.open(pdfUrl, '_blank');
                })
                .catch(error => {
                    console.error('Error al generar el PDF:', error);
                })
                .finally(() => {
                    const modal = this.$refs.modalLoading;
                    if (modal && modal.parentNode === document.body) {
                        modal.classList.remove('mostrar');
                        document.body.removeChild(modal);
                    }
                    this.loadingPdf = false;
                });
        }
    },
    mounted() {
        this.listarPersona(1, '', 'nombre');
        this.selectCeco();
        this.selectJerarquia();
        this.selectCargo();
        this.selectRol();
    }
}
</script>
<style scoped>      
   .mostrar {
    height: 100% !important;
        display: list-item !important;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        display: block !important;
        opacity: 1 !important;
        background-color: rgba(60, 41, 41, 0.5) !important; /* Fondo semitransparente */
        z-index: 999 !important; /* Asegúrate de que este valor sea alto */
    }

    .modal.fade {
        display: none;
        opacity: 0;
        transition: opacity 0.15s linear;
    }

    .modal-content {
        width: auto !important;
        max-width: 100% !important;
        margin: auto;
        position: relative; /* Deja esto en relative para que esté centrado dentro de .mostrar */
        z-index: 100; /* Más alto que .mostrar para asegurar que el contenido del modal esté visible */
    }
    .div-error{
        display: flex;
        justify-content: center;
    }
    .text-error{
        color: rgb(13, 123, 240) !important;
        font-weight: bold;
    }
    .modal-dialog {
        margin: 0 auto;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) !important;
    }
    .modal-dialog.modal-lg {
        max-width: 600px !important;
        width: 600px !important;
        min-width: 600px !important;
    }
    .modal-dialog.modal-xl {
        max-width: 1200px !important;
    }
    .card {
        margin-bottom: 1rem;
    }
    .table th {
        background-color: #f8f9fa;
    }
    .mi-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        z-index: 200000 !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .mi-modal-zmax {
        z-index: 210000 !important;
    }
    .mi-modal-content {
        background: #fff;
        border-radius: 8px;
        width: 100%;
        box-shadow: 0 2px 16px rgba(0,0,0,0.3);
        padding: 24px 20px 20px 20px;
        position: relative;
    }
    .mi-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #eee;
        margin-bottom: 12px;
    }
    .mi-modal-body {
        padding-top: 10px;
    }
    .close {
        background: none;
        border: none;
        font-size: 2rem;
        line-height: 1;
        cursor: pointer;
    }
    .modal-overlay-bg {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(60, 41, 41, 0.5);
        z-index: 998;
    }
    .spinner-circulo {
    border: 10px solid #f3f3f3;
    border-top: 10px solid #d9534f;
    border-radius: 50%;
    width: 70px;
    height: 70px;
    animation: spin 1s linear infinite;
    }
    @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
    }
</style>
