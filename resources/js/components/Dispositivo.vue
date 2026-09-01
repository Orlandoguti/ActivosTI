<template>
    <main class="main">        
            <section class="full-width header-well">
                    <div class="full-width header-well-icon">
                       <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
                    </div>
                    <div class="full-width header-well-text" style="text-align: center;">
                        <p class="text-GT Eesti Pro Display Bold">
                           ALMACEN DE DISPOSITIVOS
                        </p>
                    </div>
            </section>
            <div class="container-fluid">
                <!-- Alerta de dispositivos con mantenimiento próximo -->
            <div v-if="estadisticas.dispositivos_con_mantenimiento_proximo > 0" class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa fa-wrench"></i>
                <strong>Mantenimiento:</strong> Hay {{ estadisticas.dispositivos_con_mantenimiento_proximo }} dispositivo(s) con mantenimiento próximo. 
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
                <!-- Ejemplo de tabla Listado -->
                <template v-if="listado==1">	
                 <div class="row">
                            <div class="col-md-12">
                                <div class="main-card mb-3 card">
                                    <div class="card-header">DISPOSITIVOS 
                                    <div class="btn-actions-pane-right">
                                        <div class="input-group">
                                                <select v-model="condicion" @change="listarDispositivo(1,buscar,condicion,estado)" class="form-select">
                                                    <option value="" disabled>Seleccione la Opcion</option>
                                                    <option value="">Todos</option>
                                                    <option value="1">Asignados</option>
                                                    <option value="0">No Asignados</option>                                              
                                                </select> 
                                                <select v-model="estado" @change="listarDispositivo(1,buscar,condicion,estado)" class="form-select">
                                                    <option value="" disabled>Seleccione la Opcion</option>
                                                    <option value="">Todos</option>
                                                    <option value="0">Desactivados</option>
                                                    <option value="1">Activados</option>                                              
                                                </select> 
                                            <input type="text" v-model="buscar" @keyup="listarDispositivo(1,buscar,condicion,estado)" class="form-control" placeholder="Texto a buscar">
                                            <button type="submit" @click="listarDispositivo(1,buscar,condicion,estado)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                                            <button type="button" @click="abrirModal('dispositivo','registrar')" class="btn btn-secondary float-right">
                                                <i class="fa fa-plus" aria-hidden="true"></i>&nbsp;Dispositivo
                                            </button>
                                            <button type="button" @click="GenerarPdf(buscar,condicion,estado)" class="btn btn-danger float-right">
                                                <i class="fa fa-file-pdf"></i>
                                            </button>
                                            <button type="button" @click="modalPrint('dispositivo','print')" class="btn btn-success float-right">
                                                <i class="fa fa-print"></i>
                                            </button>                                                                                  
                                            <button v-if="cantidadParpadeantes > 0" type="button" @click="filtrarParpadeantes" class="btn btn-warning float-right" aria-label="Dispositivos próximos a mantenimiento" title="Dispositivos próximos a mantenimiento" data-bs-toggle="tooltip">
                                                <i class="fa fa-exclamation-triangle"></i>
                                                <span class="notification-count">{{ cantidadParpadeantes }}</span>
                                            </button>
                                        </div>
                                </div>
                            </div>
                        <div class="table-responsive">
                            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
						<thead>
							<tr >
								<th class="text-center">N°</th>
								<th class="text-center">Imagen</th>
                                    <th class="text-center">Categoría</th>								    
                                    <th class="text-center">Marca</th>                                   
                                    <th class="text-center">Código</th>
                                    <th class="text-center">Estado Dispositivo</th>
                                    <th class="text-center">Dispositivo</th>                                   
                                    <th class="text-center">Opciones</th>
							</tr>
						</thead>
						  <tbody v-if="dispositivosFiltrados.length > 0">
                                <tr v-for="(dispositivo, index) in dispositivosFiltrados" :key="dispositivo.id" :class="{'blink-warning': isNearMaintenance(dispositivo.fecha_mantenimiento_proximo) && blinkOn}">
                                    <td class="text-center text-muted" v-text="numeroRegistro(index)"></td>
                                    <td class="text-center text-muted"><img class = "rounded-circle" :src="dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png'" width="70" height="70" @click="verDispositivo(dispositivo.id)"></td>
                                    <td class="text-center text-muted">
                                        <span>{{dispositivo.ncategoria}}</span><br>
                                        <span style="font-weight: bold;">{{dispositivo.codigo}}</span>
                                    </td>
                                    <td class="text-center text-muted" v-text="dispositivo.marca"></td>                                    
                                    <td class="text-center text-muted">
                                        <!-- Celda para mostrar el código QR -->
                                        <img  v-if="dispositivo.codigoQR" :src="dispositivo.codigoQR"  alt="Código QR"  width="70" height="70" style="border-radius: 0px;"
                                        @click="abrirCodigoQR(dispositivo.codigoQR)">                                      
                                    </td>
                                    <td class="text-center text-muted" v-text="dispositivo.nestado"></td>                                    
                                    <td class="text-center text-muted">
                                        <div v-if="dispositivo.condicion == 1">
                                            <span class="badge bg-success">Asignado</span>
                                            <br>
                                            <span class="badge bg-info" style="color: white;"  >{{dispositivo.asignado}}</span>
                                        </div>
                                        <div v-else>
                                            <span class="badge bg-danger">No Asignado</span>
                                        </div>   
                                    </td>   
                                    <td class="text-center text-muted">
                                        <div v-if="dispositivo.estado == 1">    
                                        <button type="button" @click="modalAsignar('dispositivo','asignar',dispositivo)" class="btn btn-secondary btn-sm">
                                            <i class="fa fa-solid fa-user"></i>
                                            </button>
                                        <button type="button" @click="verDispositivo(dispositivo.id)" class="btn btn-success btn-sm">
                                            <i class="fa fa-eye"></i>
                                            </button>
                                        <button style="color: white;" type="button" @click="abrirModal('dispositivo','actualizar',dispositivo)" class="btn btn-warning btn-sm">
                                          <i class="fa fa-pencil"></i>
                                        </button>                                                                                    
                                        <button type="button" @click="openModalmantenimiento(dispositivo.id,dispositivo.idpersona)" class="btn btn-primary btn-sm">
                                                <i class="fa fa-wrench"></i>
                                        </button>
                                        <button type="button" @click="desactivar(dispositivo.id)" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-x"></i>
                                        </button>
                                        </div>
                                        <div v-else>
                                            <div class="d-flex flex-column align-items-center">
                                                <button type="button" @click="activar(dispositivo.id)" class="btn btn-success btn-sm mb-1"  title="Activar dispositivo" aria-details="Activar Dispositivo">
                                                <i class="fa-solid fa-check"></i>
                                                </button>
                                                <span class="badge bg-danger">Desactivado</span>
                                            </div>
                                            </div>
                                    </td>
                                </tr>                                
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <td colspan="8" style="text-align: center;"><i class="fa fa-info-circle"></i>No hay dispositivos registrados</td>
                                </tr>
                            </tbody>
					</table>                    
				</div>
                <div class="d-block text-center card-footer" style="position: relative; min-height: 56px;">
                 <button type="button" @click="abrirModalEliminarDispositivos" class="btn btn-danger" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);">
                    <i class="fa fa-trash"></i>&nbsp; Eliminar múltiples
                 </button>
                 <nav style="display:flex; justify-content:center;">
                            <ul class="pagination">
                                <li class="page-item" v-if="pagination.current_page > 1">
                                    <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1,buscar,condicion,estado)">Ant</a>
                                </li>
                                <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                                    <a class="page-link" href="#" @click.prevent="cambiarPagina(page,buscar,condicion,estado)" v-text="page"></a>
                                </li>
                                <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                                    <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1,buscar,condicion,estado)">Sig</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                            </div>
                            </div>
                        </div>
                </template>
                 <template v-else-if="listado==2">
                 <div class="card-header" style="place-content: center;">Dispositivo
                    </div>
                    <div class="table-responsive">
                        <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Categoria</th>
                                            <th>Marca</th>
                                            <th>Modelo</th>
                                            <th>Serie</th>
                                            <th>Color</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivo.length">
                                         <tr v-for="dispositivo in arrayDispositivo"  :key="dispositivo.id">
                                            <td v-text="dispositivo.ncategoria"></td>
                                            <td v-text="dispositivo.marca"></td>
                                            <td v-text="dispositivo.modelo"></td>                                   
                                            <td v-text="dispositivo.serial"></td>          
                                            <td v-text="dispositivo.color"></td>                                   
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="5" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay dispositivos registrados</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive">
                                <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Fecha Compra</th>
                                            <th>Estado</th>
                                            <th>Asigando a: </th>
                                             <th>Área</th>
                                            <th>Fecha de Asignación</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivo.length">
                                         <tr v-for="dispositivo in arrayDispositivo"  :key="dispositivo.id">
                                            <td v-text="dispositivo.fecha_compra"></td>
                                            <td v-text="dispositivo.nestado"></td>                                   
                                            <td v-text="dispositivo.asignado ? dispositivo.asignado : 'Sin Asignar'"></td>
                                            <td v-text="dispositivo.area ? dispositivo.area : 'Sin Asignar'"></td> 
                                            <td style="color: coral;" v-text="dispositivo.fecha_asignacion ? dispositivo.fecha_asignacion : 'Sin Asignar'"></td>                                             
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="6" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay dispositivos registrados</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive">
                                <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr> 
                                            <th>Descripción</th>
                                            <th>IP Red</th>   
                                            <th>Fecha Mantenimiento</th>  
                                            <th>Fecha Registro</th>                                          
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivo.length">
                                         <tr v-for="dispositivo in arrayDispositivo"  :key="dispositivo.id">
                                            <td v-text="dispositivo.descripcion"></td>
                                            <td v-text="dispositivo.ipred"></td>
                                            <td style="color: red;" v-text="dispositivo.fecha_mantenimiento_proximo ? dispositivo.fecha_mantenimiento_proximo : 'Sin Fecha de Mantenimiento'"></td>                                             
                                            <td v-text="formatDate(dispositivo.created_at)"></td>                                             
                                        </tr>
                                    </tbody>
                                    <tbody v-for="dispositivo in arrayDispositivo" :key="dispositivo.id" v-if="dispositivo.estado == 0" style="font-size: large; text-align: center; color: red;">
                                        <tr>
                                            <td colspan="4" style="border: 1px solid red; background-color: red; color: white; text-align: center;"> Desactivado el: {{ dispositivo.fecha_baja }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        <div class="card-body">
                            <div class="row" style="text-align: center;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div v-for="dispositivo in arrayDispositivo" :key="dispositivo.id">
                                             <img class="rounded-circle" :src="dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png'" width="150" height="150">
                                        </div>
                                     </div>
                                </div>
                               <div class="col-md-6">
                                <div v-for="dispositivo in arrayDispositivo" :key="dispositivo.id">                                    
                                    <img v-if="dispositivo.codigoQR" :src="dispositivo.codigoQR" width="150" height="150" style="border-radius: 0px;">
                               </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12" style="text-align: center;">
                                <button type="button" @click="ocultarDetalle()" class="btn btn-primary" >Cerrar</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            <div ref="modalEliminarDispositivos" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <i class="zmdi zmdi-delete"></i>
                            <h4 class="modal-title">Eliminar dispositivos</h4>
                            <button type="button" @click="cerrarModalEliminarDispositivos()" style="margin: 0;" class="btn-close" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="input-group mb-3">
                                <select v-model="condicionEliminar" @change="listarDispositivosEliminar(1)" class="form-select">
                                    <option value="">Todos</option>
                                    <option value="1">Asignados</option>
                                    <option value="0">No Asignados</option>
                                </select>
                                <select v-model="estadoEliminar" @change="listarDispositivosEliminar(1)" class="form-select">
                                    <option value="">Todos</option>
                                    <option value="0">Desactivados</option>
                                    <option value="1">Activados</option>
                                </select>
                                <input type="text" v-model="buscarEliminar" @keyup.enter="listarDispositivosEliminar(1)" class="form-control" placeholder="Texto a buscar">
                                <button type="button" @click="listarDispositivosEliminar(1)" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Buscar
                                </button>
                                <button v-if="selectedDispositivos.length > 0" type="button" @click="eliminarDispositivosSeleccionados" class="btn btn-danger">
                                    <i class="fa fa-trash"></i> Eliminar ({{ selectedDispositivos.length }})
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center">
                                                <input type="checkbox" :checked="todosDispositivosVisiblesSeleccionados" @change="toggleSeleccionDispositivosVisibles">
                                            </th>
                                            <th class="text-center">Imagen</th>
                                            <th class="text-center">Categoría</th>
                                            <th class="text-center">Descripción</th>
                                            <th class="text-center">Estado</th>
                                            <th class="text-center">Asignación</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivoEliminar.length > 0">
                                        <tr v-for="dispositivo in arrayDispositivoEliminar" :key="dispositivo.id">
                                            <td class="text-center"><input type="checkbox" :value="dispositivo.id" v-model="selectedDispositivos"></td>
                                            <td class="text-center"><img class="rounded-circle" :src="dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png'" width="50" height="50"></td>
                                            <td class="text-center">{{ dispositivo.ncategoria }}<br><strong>{{ dispositivo.codigo }}</strong></td>
                                            <td class="text-center" v-text="dispositivo.descripcion"></td>
                                            <td class="text-center" v-text="dispositivo.nestado"></td>
                                            <td class="text-center">
                                                <div v-if="dispositivo.condicion == 1">
                                                    <span class="badge bg-success">Asignado</span><br>
                                                    <span class="badge bg-info" style="color: white;">{{ dispositivo.asignado }}</span>
                                                </div>
                                                <span v-else class="badge bg-danger">No Asignado</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="6" class="text-center"><i class="fa fa-info-circle"></i> No hay dispositivos para eliminar</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-block text-center card-footer">
                                <nav style="display:flex; justify-content:center;">
                                    <ul class="pagination">
                                        <li class="page-item" v-if="paginationEliminar.current_page > 1">
                                            <a class="page-link" href="#" @click.prevent="cambiarPaginaEliminarDispositivos(paginationEliminar.current_page - 1)">Ant</a>
                                        </li>
                                        <li class="page-item" v-for="page in pagesNumberEliminar" :key="page" :class="[page == paginationEliminar.current_page ? 'active' : '']">
                                            <a class="page-link" href="#" @click.prevent="cambiarPaginaEliminarDispositivos(page)" v-text="page"></a>
                                        </li>
                                        <li class="page-item" v-if="paginationEliminar.current_page < paginationEliminar.last_page">
                                            <a class="page-link" href="#" @click.prevent="cambiarPaginaEliminarDispositivos(paginationEliminar.current_page + 1)">Sig</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="modal-footer" style="place-content: center;">
                            <button type="button" @click="cerrarModalEliminarDispositivos()" class="btn btn-secondary">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div ref="modalDetalle" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <i class="zmdi zmdi-washing-machine"></i>
                            <h4 class="modal-title">Detalle del Dispositivo</h4>
                            <button type="button" @click="cerrarModalDetalle()" style="margin: 0;" class="btn-close" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Imagen</th>
                                            <th>Categoría</th>
                                            <th>Marca</th>
                                            <th>Modelo</th>
                                            <th>Serie</th>
                                            <th>Color</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivoDetalle.length">
                                        <tr v-for="dispositivo in arrayDispositivoDetalle" :key="dispositivo.id">
                                            <td><img class="rounded-circle" :src="dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png'" width="90" height="90" style="cursor: pointer;" @click="abrirImagenGrande(dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png')"></td>
                                            <td v-text="dispositivo.ncategoria"></td>
                                            <td v-text="dispositivo.marca"></td>
                                            <td v-text="dispositivo.modelo"></td>
                                            <td v-text="dispositivo.serial"></td>
                                            <td v-text="dispositivo.color"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive mt-3">
                                <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Fecha Compra</th>
                                            <th>Estado</th>
                                            <th>Asignado a</th>
                                            <th>Área</th>
                                            <th>Fecha Asignación</th>
                                            <th>Fecha Próximo Mantenimiento</th>
                                            <th>Fecha Registro</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivoDetalle.length">
                                        <tr v-for="dispositivo in arrayDispositivoDetalle" :key="dispositivo.id">
                                            <td v-text="dispositivo.fecha_compra"></td>
                                            <td v-text="dispositivo.nestado"></td>
                                            <td v-text="dispositivo.asignado ? dispositivo.asignado : 'Sin Asignar'"></td>
                                            <td v-text="dispositivo.area ? dispositivo.area : 'Sin Asignar'"></td>
                                            <td v-text="dispositivo.fecha_asignacion ? dispositivo.fecha_asignacion : 'Sin Asignar'"></td>
                                            <td style="color: red;" v-text="dispositivo.fecha_mantenimiento_proximo ? dispositivo.fecha_mantenimiento_proximo : 'Sin Fecha de Mantenimiento'"></td>
                                            <td v-text="formatDate(dispositivo.created_at)"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="table-responsive mt-3">
                                <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Descripción</th>
                                            <th>IP Red</th>
                                            <th>Código QR</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDispositivoDetalle.length">
                                        <tr v-for="dispositivo in arrayDispositivoDetalle" :key="dispositivo.id">
                                            <td v-text="dispositivo.descripcion"></td>
                                            <td v-text="dispositivo.ipred"></td>
                                            <td>
                                                <img v-if="dispositivo.codigoQR" :src="dispositivo.codigoQR" width="90" height="90" style="border-radius: 0px;">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer" style="place-content: center;">
                            <button type="button" @click="cerrarModalDetalle()" class="btn btn-primary">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div ref="modalImagenGrande" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5% !important;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Imagen del Dispositivo</h4>
                            <button type="button" @click="cerrarImagenGrande()" style="margin: 0;" class="btn-close" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img :src="imagenGrande" class="img-fluid" style="max-height: 75vh;" @error="imagenGrande = '/imagenes/dispositivos/producto.png'">
                        </div>
                        <div class="modal-footer" style="place-content: center;">
                            <button type="button" @click="cerrarImagenGrande()" class="btn btn-primary">Cerrar imagen</button>
                        </div>
                    </div>
                </div>
            </div>
            <div ref="modalrep" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5% !important;">
                    <div class="modal-content">
                      <div class="modal-header">
                            <i class="zmdi zmdi-washing-machine"></i>
                            <h4 class="modal-title" v-text="tituloModal"></h4>
                            <button type="button" @click="cerrarModalrep()" style="margin: 0;" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                          <div class="col-md-12">
                            <div class="table-responsive" style="align-items: center; display: flex; justify-content: center; flex-direction: column;">
                            <table style="width: 100%;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                            <thead>
                                                    <tr>
                                                        <th class="text-center">Imagen</th>
                                                        <th class="text-center">Categoría</th>
                                                        <th class="text-center">Marca</th>
                                                        <th class="text-center">Modelo</th>
                                                        <th class="text-center">Serie</th>
                                                    </tr>
                                                </thead>
                                                <tbody v-if="arrayDispositivo.length">
                                                     <tr v-for="dispositivo in arrayDispositivo"  :key="dispositivo.id" v-if="dispositivo.id == id">
                                                        <td class="text-center text-muted"><img class = "rounded-circle" :src="dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png'" width="50" height="50" @click="verDispositivo(dispositivo.id)"></td>
                                                        <td class="text-center text-muted" v-text="dispositivo.ncategoria"></td>
                                                        <td class="text-center text-muted" v-text="dispositivo.marca"></td>
                                                        <td class="text-center text-muted" v-text="dispositivo.modelo"></td>                                   
                                                        <td class="text-center text-muted" v-text="dispositivo.serial"></td>                                            
                                                    </tr>
                                                </tbody>
                                                <tbody v-else>
                                                    <tr>
                                                        <td colspan="5" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay dispositivos registrados</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>                                        
                                    <div class="col-md-12" style="margin-top: 2%;">
                                        <select class="form-select" v-model="idpersona">
                                            <option value=null disabled>Seleccione la Persona a Asignar</option>
                                            <option value=''>Ninguno</option>
                                            <option v-for="persona in arrayPersona" :key="persona.id" :value="persona.id" v-text="persona.nombre"></option>
                                        </select> 
                                    </div>                                    
                                    <div class="modal-footer" style="place-content: center;">
                                        <button type="button" class="btn btn-primary" @click="asignarDispositivo()">Asignar</button>
                                        <button type="button" class="btn btn-secondary" @click="cerrarModalrep()">Cerrar</button>
                                    </div>
                                </div>
                    </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div> 
                
                <div ref="modalprint" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" style="margin-top: 5%;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <i class="zmdi zmdi-washing-machine"></i>
                                <h4 class="modal-title" v-text="tituloModal"></h4>
                                <button type="button" @click="cerrarModalprint()" style="margin: 0;" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="btn-actions-pane-right">
                                    <div class="input-group">                                 
                                        <input type="text" v-model="buscarprint" @keyup="listarDispositivoPrint(buscarprint)" class="form-control" placeholder="Texto a buscar">
                                        <button type="submit" @click="listarDispositivoPrint(buscarprint)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="table-responsive" style="align-items: center; display: flex; justify-content: center; flex-direction: column;">
                                        <table style="width: 100%;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="text-center">Seleccionar</th>
                                                    <th class="text-center">Imagen</th>
                                                    <th class="text-center">Código</th>
                                                    <th class="text-center">Marca</th>
                                                    <th class="text-center">Modelo</th>
                                                    <th class="text-center">Serie</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="arrayDispositivoPrint.length">
                                                <tr v-for="dispositivo in arrayDispositivoPrint" :key="dispositivo.id">
                                                    <td class="text-center">
                                                        <input style="width: 20px; height: 20px;"type="checkbox" v-model="selectedDevices" :value="dispositivo" />
                                                    </td>
                                                    <td class="text-center text-muted"><img class="rounded-circle" :src="dispositivo.imagen ? '/imagenes/dispositivos/' + dispositivo.imagen : '/imagenes/dispositivos/producto.png'" width="50" height="50" @click="verDispositivo(dispositivo.id)"></td>
                                                    <td class="text-center text-muted" v-text="dispositivo.codigo"></td>
                                                    <td class="text-center text-muted" v-text="dispositivo.marca"></td>
                                                    <td class="text-center text-muted" v-text="dispositivo.modelo"></td>                                   
                                                    <td class="text-center text-muted" v-text="dispositivo.serial"></td>                                            
                                                </tr>
                                            </tbody>
                                            <tbody v-else>
                                                <tr>
                                                    <td colspan="6" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay dispositivos registrados</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>                                              
                                    <div class="modal-footer" style="place-content: center;">
                                        <span v-if="selectedDevices.length > 0">Dispositivos seleccionados: {{ selectedDevices.length }}</span>
                                        <button type="button" class="btn btn-primary" @click="GenerarPrint()">Generar QR y Imprimir</button>
                                        <button type="button" class="btn btn-secondary" @click="cerrarModalprint()">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!--Inicio del modal agregar/actualizar-->
            
            <div ref="modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5%;">
                    <div class="modal-content">
                      <div class="modal-header">
                            <i class="zmdi zmdi-washing-machine"></i>
                            <h4 class="modal-title" v-text="tituloModal"></h4>
                            <button type="button" @click="cerrarModal()" style="margin: 0;" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="main-card mb-3 card">                                
                                <div class="card-body">                        
                                    <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                                   <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-6">
                                        <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Categoria:
                                        <select class="form-select" v-model="idcategoria" :class="{'is-valid': wasValidated && campoValido(idcategoria), 'is-invalid': wasValidated && !campoValido(idcategoria)}">
                                            <option value="0" disabled>Seleccione la categoría</option>
                                            <option v-for="categoria in arrayCategoria" :key="categoria.id" :value="categoria.id" v-text="categoria.nombre"></option>
                                        </select>
                                    </legend>
                                    </div>
                                     <div class="col-md-6">
                                         <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Marca:
                                        <input type="text" v-model="marca" class="form-control" placeholder="Ingrese Marca del Dispositivo" :class="{'is-valid': wasValidated && campoValido(marca), 'is-invalid': wasValidated && !campoValido(marca)}">
                                    </legend></div>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12" style="display: flex;">
                                    <div class="col-md-6">
                                        <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Modelo:
                                        <input type="text" v-model="modelo" class="form-control" placeholder="Ingrese el modelo del equipo" :class="{'is-valid': wasValidated && campoValido(modelo), 'is-invalid': wasValidated && !campoValido(modelo)}">
                                    </legend>
                                </div>
                                     <div class="col-md-6">
                                         <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Serial:
                                        <input type="text" v-model="serial" class="form-control" placeholder="Ingrese el N° serial de equipo" :class="{'is-valid': wasValidated && campoValido(serial), 'is-invalid': wasValidated && !campoValido(serial)}">
                                    </legend>
                                </div>
                                </div>
                                </div>
                                <div>  
                            </div>
                                <div>
                                    <div class="row">
                                      <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-6">
                                         <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Color:
                                        <input type="text" v-model="color" class="form-control" placeholder="Ingrese el Color" :class="{'is-valid': wasValidated && campoValido(color), 'is-invalid': wasValidated && !campoValido(color)}">
                                    </legend>    
                                    </div>
                                        <div class="col-md-6">
                                        <legend class="text-condensedLight2">
                                            <i class="zmdi zmdi-border-color"></i> &nbsp; Código:
                                            <input type="text" :value="codigoCompleto" readonly class="form-control">
                                        </legend>
                                        </div>
                                      </div>
                                    </div>
                                
                                    <div class="form-group row">
                                      <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-12" style="text-align: center;">
                                          <img
                                            v-if="codigoQR"
                                            :src="codigoQR"
                                            alt="Código QR"
                                            style="border-radius: 0px;max-width: 100%;"
                                          />
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                  
                                <div class="form-group row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-12">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Descripcion:
                                            <textarea type="text" v-model="descripcion" class="form-control" placeholder="Ingrese la Descripccion..." :class="{'is-valid': wasValidated && campoValido(descripcion), 'is-invalid': wasValidated && !campoValido(descripcion)}"></textarea>
                                        </legend>
                                        </div>
                                </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12" style="display: flex;">
                                     <div class="col-md-6">
                                         <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Fecha Compra:
                                        <input type="date" v-model="fecha_compra" class="form-control">
                                    </legend>
                                    </div>
                                    <div class="col-md-6">
                                        <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Fecha Asignacion:
                                        <input type="date" v-model="fecha_asignacion" class="form-control">
                                    </legend>
                                    </div>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12" style="display: flex;">
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Estado:
                                            <select class="form-select" v-model="idestado" :class="{'is-valid': wasValidated && campoValido(idestado), 'is-invalid': wasValidated && !campoValido(idestado)}">
                                                <option value="0" disabled>Seleccione Estado</option>
                                                <option v-for="estado in arrayEstado" :key="estado.id" :value="estado.id" v-text="estado.nombre" ></option>
                                            </select>
                                            </legend>
                                        </div>
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Próximo Mantenimiento (Opcional):
                                            <input type="date" v-model="fecha_mantenimiento_proximo" class="form-control">
                                        </legend>
                                        </div>                                   
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12" style="display: flex; flex-wrap: wrap;">                                        
                                        <div class="col-md-6">
                                            <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; IpRed:
                                            <input type="text" v-model="ipred" class="form-control" placeholder="Ingrese la IpRed...">
                                        </legend>
                                        </div>                                        
                                    <div class="col-md-6">
                                        <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Seleccione la Imagen:
                                            <input type="file" class="form-control" @change="obtimage" ref="fileInput">
                                        </legend>
                                    </div>  
                                    <div class="col-md-12">
                                        <figure style="text-align: center; margin-top: 2%;">
                                            <img class="rounded-circle" width="200" height="200" :src="imagenmin" alt="Foto del Dispositivo">
                                        </figure>
                                    </div>                                  
                                    
                                </div>
                                </div>                              
                                <div v-show="errorDispositivo" class="form-group row div-error">
                                    <div class="text-center text-error">
                                        <div v-for="error in errorMostrarMsjDispositivo" :key="error" v-text="error">

                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>  
                        </div>
                        </div>
                        <div class="modal-footer" style="place-content: center;">
                            <button type="button" class="btn btn-secondary" @click="cerrarModal()">Cerrar</button>                            
                            <button type="button" v-if="tipoAccion==1" class="btn btn-primary" @click="registrarDispositivo()" :disabled="loadingGuardar">
                              <span v-if="loadingGuardar" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                              <span v-else>Guardar</span>
                            </button>
                            <button type="button" v-if="tipoAccion==2" class="btn btn-primary" @click="actualizarDispositivo()" :disabled="loadingGuardar">
                              <span v-if="loadingGuardar" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                              <span v-else>Actualizar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>  
            
            <div ref="modalmantenimiento" class="modalmantenimiento fade" tabindex="-1" :class="{'mostrarmantenimiento' : modalmantenimiento}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-body">    
                    <div class="timeline"> 
                        <div
                        v-for="(step, index) in pasos"
                        :key="index"
                        class="timeline-step"
                        :class="{ active: pasoActual === index }"
                        >
                        <div class="step-circle">{{ index + 1 }}</div>
                        <div class="step-label">{{ step }}</div>
                        </div>
                    </div>
                    <div class="step-form">
                        <div v-if="pasoActual === 0">                      
                                <div class="form-group d-flex flex-column align-items-center text-center">
                                <div style="width: -webkit-fill-available;padding: 1%;margin: 0.8%;border: ridge;"><label style="font-weight: bold;font-size: larger;">Estado Inicial</label></div>
                                <div class="d-flex justify-content-center gap-3">
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoInicialFunciona" name="estadoInicial" value="Funciona" v-model="estadoInicial">
                                    <label class="form-check-label" for="estadoInicialFunciona">Funciona</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoInicialFallas" name="estadoInicial" value="Presenta Fallas" v-model="estadoInicial">
                                    <label class="form-check-label" for="estadoInicialFallas">Presenta Fallas</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoInicialNoFunciona" name="estadoInicial" value="No Funciona" v-model="estadoInicial">
                                    <label class="form-check-label" for="estadoInicialNoFunciona">No Funciona</label>
                                    </div>
                                </div>
                                </div>

                        </div>  
                        <div v-else-if="pasoActual === 1">
                                <div class="form-group d-flex flex-column align-items-center text-center">
                                <div style="border: ridge;width: -webkit-fill-available;padding-top: 1%;"><label style="font-weight: bold;font-size: larger;" class="mb-3">🔧 Mantenimiento Preventivo (marcar lo realizado)</label></div>
                                <div class="d-flex justify-content-center flex-column gap-3">
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="limpieza" value="limpieza" v-model="mdato1">
                                    <label class="form-check-label" for="limpieza">Limpieza física externa e interna	
                                    </label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Actualización" value="Actualización" v-model="mdato2">
                                    <label class="form-check-label" for="Actualización">Actualización de software / sistema operativo</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Revisión" value="Revisión" v-model="mdato3">
                                    <label class="form-check-label" for="Revisión">Revisión y ajuste de cables y puertos</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Verificación" value="Verificación" v-model="mdato4">
                                    <label class="form-check-label" for="Verificación">Verificación de antivirus y parches de seguridad</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Revisiónd" value="Revisiónd" v-model="mdato5">
                                    <label class="form-check-label" for="Revisiónd">Revisión de discos duros y uso de recursos</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Pruebas" value="Pruebas" v-model="mdato6">
                                    <label class="form-check-label" for="Pruebas">Pruebas de red y conectividad</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="LimpiezaArchivos" value="LimpiezaArchivos" v-model="mdato8">
                                    <label class="form-check-label" for="LimpiezaArchivos">Limpieza de archivos temporales / optimización</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Otro2" value="Otro2" v-model="mdato7">
                                    <label class="form-check-label" for="Otro2">Otro:</label>                          
                                    </div>
                                    <div v-if="mdato7 == true" class="form-check form-check-inline custom-checkbox">
                                        <textarea style="align-content: center; text-align: center;" v-model="otromdato7" type="text" class="form-control" placeholder="Ingrese el texto aquí"></textarea>
                                    </div> 
                                </div>
                                </div>
                                
                        <div class="form-group d-flex flex-column align-items-center text-center" >
                                <div style="margin-top: 1.5%; border: ridge;width: -webkit-fill-available;padding-top: 1%;"><label style="font-weight: bold;font-size: larger;" class="mb-3">🛠️ Mantenimiento Correctivo (marcar lo realizado)</label></div>
                                <div class="d-flex justify-content-center flex-column gap-3">
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Diagnóstico" value="Diagnóstico" v-model="cdato1">
                                    <label class="form-check-label" for="Diagnóstico">Diagnóstico de fallas</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Reemplazo" value="Reemplazo" v-model="cdato2">
                                    <label class="form-check-label" for="Reemplazo">Reemplazo de piezas (especificar abajo)</label>
                                    </div>                                                                       
                                    <div v-if="cdato2 == true" style="display: flex; text-align-last: center;" class="form-check form-check-inline custom-checkbox">
                                        <textarea style="margin: 0.5%;" v-model="otrocdato2" type="text" class="form-control" placeholder="Componenente"></textarea>
                                        <textarea style="margin: 0.5%;" v-model="otrocdato3" type="text" class="form-control" placeholder="Detalle/Codigo"></textarea>
                                        <textarea style="margin: 0.5%;" v-model="otrocdato4" type="text" class="form-control" placeholder="Nuevo/SemiNuevo/Reparado "></textarea>
                                    </div> 
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Reparación" value="Reparación" v-model="cdato3">
                                    <label class="form-check-label" for="Reparación">Reparación de hardware (pantalla, teclado, fuente, etc.)</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Formateo" value="Formateo" v-model="cdato4">
                                    <label class="form-check-label" for="Formateo">Formateo y reinstalación del sistema</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Eliminación" value="Eliminación" v-model="cdato5">
                                    <label class="form-check-label" for="Eliminación">Eliminación de virus / malware</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Configuración" value="Configuración" v-model="cdato6">
                                    <label class="form-check-label" for="Configuración">Configuración de red o periféricos</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="checkbox" id="Otro" value="Otro" v-model="cdato7">
                                    <label class="form-check-label" for="Otro">Otro:</label>                          
                                    </div>
                                    <div v-if="cdato7 == true" class="form-check form-check-inline custom-checkbox">   
                                        <textarea style="align-content: center; text-align: center;" v-model="otrocdato7" type="text" class="form-control" placeholder="Ingrese el texto aquí">
                                        </textarea></div>                      
                                </div>
                                </div>                   
                        </div>  
                        <div v-else-if="pasoActual === 2">
                        <div class="form-group d-flex flex-column align-items-center text-center">
                                <div style="width: -webkit-fill-available;padding: 1%;margin: 0.8%;border: ridge;"><label style="font-weight: bold;font-size: larger;">Observaciones Tecnicas</label></div>
                                <div style="width: -webkit-fill-available;" class="d-flex justify-content-center gap-3">
                                    <div style="margin-bottom: 1.5%; width: 100%" class="form-check form-check-inline custom-checkbox">
                                    <textarea style="align-content: center; text-align: center;" v-model="observaciones" type="text" class="form-control" placeholder="Ingrese el texto aquí">
                                    </textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group d-flex flex-column align-items-center text-center">
                                <div style="width: -webkit-fill-available;padding: 1%;margin: 0.8%;border: ridge;"><label style="font-weight: bold;font-size: larger;">Recomendaciones</label></div>
                                <div style="width: -webkit-fill-available;" class="d-flex justify-content-center gap-3">
                                    <div style="margin-bottom: 1.5%; width: 100%" class="form-check form-check-inline custom-checkbox">
                                    <textarea style="align-content: center; text-align: center;" v-model="recomendaciones" type="text" class="form-control" placeholder="Ingrese el texto aquí">
                                    </textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group d-flex flex-column align-items-center text-center">
                                <div style="width: -webkit-fill-available;padding: 1%;margin: 0.8%;border: ridge;"><label style="font-weight: bold;font-size: larger;">Estado Final del Equipo</label></div>
                                <div class="d-flex justify-content-center gap-3">
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoFinalOperativo" name="estadoFinal" value="Operativo" v-model="estadoFinal">
                                    <label class="form-check-label" for="estadoFinalOperativo">Operativo</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoFinalObservaciones" name="estadoFinal" value="Operativo con Observaciones" v-model="estadoFinal">
                                    <label class="form-check-label" for="estadoFinalObservaciones">Operativo con Observaciones</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoFinalSeguimiento" name="estadoFinal" value="Requiere Seguimiento" v-model="estadoFinal">
                                    <label class="form-check-label" for="estadoFinalSeguimiento">Requiere Seguimiento</label>
                                    </div>
                                    <div class="form-check form-check-inline custom-checkbox">
                                    <input class="form-check-input" type="radio" id="estadoFinalFueraServicio" name="estadoFinal" value="Fuera de Servicio" v-model="estadoFinal">
                                    <label class="form-check-label" for="estadoFinalFueraServicio">Fuera de Servicio</label>
                                    </div>
                                </div>
                                </div>
                                <div class="form-group d-flex flex-column align-items-center text-center">
                                <div style="margin-top: 2%;margin-right: 0.8%;margin-bottom: 0.8%;margin-left: 0.8%;width: -webkit-fill-available;padding: 1%;border: ridge;"><label style="font-weight: bold;font-size: larger;">Fecha Próximo Mantenimiento (Opcional)</label></div>
                                <div style="width: -webkit-fill-available;" class="d-flex justify-content-center gap-3">
                                    <div style="margin-bottom: 1.5%; width: 50%" class="form-check form-check-inline custom-checkbox">
                                    <input type="date" v-model="fecha_mantenimiento_proximo" class="form-control" style="text-align: center;">
                                    </div>
                                </div>
                                </div>
                        </div>
                    </div>  
                    </div>  
                    <div class="modal-footer" style="margin-right: 3%; margin-bottom: 3%; margin-left: 3%;">
                    <button type="button" class="btn btn-secondary" @click="cerrarModalmantenimiento">Cancelar</button>
                    <button v-if="pasoActual > 0" type="button" class="btn btn-warning" @click="pasoActual--">Anterior</button>
                    <button v-if="pasoActual < pasos.length - 1" type="button" class="btn btn-primary" @click="siguientePaso">Siguiente</button>
                    <button v-if="pasoActual === pasos.length - 1" type="button" class="btn btn-success" @click="confirmarRegistro">Guardar</button>
                    </div>
                </div>
                </div>
            </div>
            
        <div ref="modalLoading" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" v-show="loadingPdf">
        <div class="modal-dialog modal-dialog-centered" style="display:flex;align-items:center;justify-content:center; box-shadow: none; border: none;">
            <div class="modal-content" style="background:transparent;box-shadow:none;border:none;display:flex;align-items:center;justify-content:center;">
            <div class="spinner-circulo"></div>
            <div style="color:white;font-size:22px;font-weight:bold;margin-left:30px;">Generando PDF...</div>
            </div>
        </div>
        </div>
        </main>
</template>
<script>

    import axios from 'axios';
    import moment from 'moment';
    export default {   
        props: ['ruta'],
        data (){
            return {   
                estado: '',
                loadingGuardar: false,
                loadingPdf: false,
                ipred: '',
                idusuario: '',
                buscarprint: '',
                selectedDevices: [],
                modal: null,
                id:'',  
                codigoQR: null,          
                idcategoria : 0,
                idpersona :null,
                idestado : 0,
                codigo : '',
                condicion : '',
                modalrep : null,
                modalprint : null,
                modelo : '',
                serial : '',
                color : '',
                descripcion : '',
                marca : '',
                fecha_compra : '',
                fecha_asignacion : '',
                imagenmin:'',
                imagen:'',
                imagenGrande: '/imagenes/dispositivos/producto.png',
                arrayDispositivo : [],
                arrayDispositivoDetalle : [],
                arrayDispositivoEliminar: [],
                selectedDispositivos: [],
                arrayDispositivoPrint : [],
                listado: 1,
                tituloModal : '',
                tipoAccion : 0,
                errorDispositivo : 0,
                errorMostrarMsjDispositivo : [],
                pagination : {
                    'total' : 0,
                    'current_page' : 0,
                    'per_page' : 0,
                    'last_page' : 0,
                    'from' : 0,
                    'to' : 0,
                },
                paginationEliminar : {
                    'total' : 0,
                    'current_page' : 0,
                    'per_page' : 0,
                    'last_page' : 0,
                    'from' : 0,
                    'to' : 0,
                },
                arrayCategoria :[],
                arrayEstado :[],
                arrayPersona :[],
                offset : 3,
                buscar : '',
                buscarEliminar : '',
                condicionEliminar : '',
                estadoEliminar : '',
                fecha_mantenimiento_proximo : '',
                blinkOn: false,
                cantidadParpadeantes: 0,
                mostrarSoloParpadeantes: false,
                filtroMantenimiento: false,
                wasValidated: false,
                estadisticas: {
                    total_dispositivos: 0,
                    dispositivos_con_mantenimiento_proximo: 0,
                    dispositivos_activos: 0,
                    dispositivos_inactivos: 0
                },

                registros: [],
                modalmantenimiento: 0,
                dispositivoSeleccionado: null,
                estadoInicial: '',
                estadoFinal: '',
                observaciones: '',
                recomendaciones: '',
                mantenimiento: null,
                // Propiedades para mantenimiento preventivo
                mdato1: false,
                mdato2: false,
                mdato3: false,
                mdato4: false,
                mdato5: false,
                mdato6: false,
                mdato7: false,
                mdato8: false,
                otromdato7: '',
                // Propiedades para mantenimiento correctivo
                cdato1: false,
                cdato2: false,
                cdato3: false,
                cdato4: false,
                cdato5: false,
                cdato6: false,
                cdato7: false,
                otrocdato2: '',
                otrocdato3: '',
                otrocdato4: '',
                otrocdato7: '',
                pasoActual: 0,
                pasos: ['Tipo Mantenimiento', 'Mantenimiento', 'Observaciones/Recomendaciones'],
                // Inicialización de arrayRepuestos
                arrayRepuestos: [],
                codigoOriginal: '',
                todosLosCodigos: [] // Array para almacenar todos los códigos de la BD
            }
           
        },
        watch: {
            marca: 'generarCodigoQR',
            serial: 'generarCodigoQR',
            codigo: 'generarCodigoQR',
            arrayDispositivo: {
                deep: true, // Observar cambios profundos en el array
                handler: function () {
                    // Cuando el arrayDispositivo cambie, actualizar los códigos QR
                    this.arrayDispositivo.forEach((dispositivo) => {
                    const textoCodificado = encodeURIComponent(
                        `Marca=${dispositivo.marca} Serial=${dispositivo.serial} Codigo=${dispositivo.codigo}`
                    );
                    dispositivo.codigoQR = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${textoCodificado}`;
                    });
                },
            },
              // Cuando cualquiera de estos campos cambie, actualizamos el código
            idcategoria(newVal) {
            this.actualizarCodigo();
            },
            modelo(newVal) {
            this.actualizarCodigo();
            },
            marca(newVal) {
            this.actualizarCodigo();
            },
            color(newVal) {
            this.actualizarCodigo();
            }
        },
        computed:{
            imagenm(){
                return this.imagenmin;
            },
            isActived: function(){
                return this.pagination.current_page;
            },
            //Calcula los elementos de la paginación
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
            dispositivosFiltrados() {
                if (this.mostrarSoloParpadeantes) {
                    return this.arrayDispositivo.filter(dispositivo => 
                        this.isNearMaintenance(dispositivo.fecha_mantenimiento_proximo)
                    );
                }
                return this.arrayDispositivo;
            },
            todosDispositivosVisiblesSeleccionados() {
                return this.arrayDispositivoEliminar.length > 0 && this.arrayDispositivoEliminar.every(dispositivo =>
                    this.selectedDispositivos.includes(dispositivo.id)
                );
            },
            pagesNumberEliminar: function() {
                if(!this.paginationEliminar.to) {
                    return [];
                }
                
                var from = this.paginationEliminar.current_page - this.offset; 
                if(from < 1) {
                    from = 1;
                }

                var to = from + (this.offset * 2); 
                if(to >= this.paginationEliminar.last_page){
                    to = this.paginationEliminar.last_page;
                }  

                var pagesArray = [];
                while(from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;             
            },
            codigoCompleto() {
                const base = this.codigo || '';
                if (!base) return '';
                
                // Si estamos editando, verificamos si los datos han cambiado
                if (this.editando && this.codigoOriginal) {
                    // Extraer la base del código original para comparar
                    const baseOriginal = this.codigoOriginal.substring(0, this.codigoOriginal.lastIndexOf('-'));
                    
                    // Si la base del código no ha cambiado, mantenemos el código original
                    if (base === baseOriginal) {
                        // Verificar si el código original sigue siendo único
                        const codigoOriginalExiste = this.arrayDispositivo.some(d => 
                            d.id !== this.articulo_id && d.codigo === this.codigoOriginal
                        );
                        
                        // Si el código original es único, lo mantenemos
                        if (!codigoOriginalExiste) {
                            return this.codigoOriginal;
                        }
                    }
                    // Si la base ha cambiado, continuamos para generar un nuevo código
                }
                
                // Excluye el dispositivo actual (si se está editando) para no contarlo como usado
                const otrosDispositivos = this.editando 
                    ? this.arrayDispositivo.filter(d => d.id !== this.articulo_id)
                    : this.arrayDispositivo;

                // Filtra los dispositivos con el mismo código base y sufijo
                let usados = otrosDispositivos.filter(d => d.codigo && d.codigo.startsWith(base + '-'));
                
                // Si tenemos todos los códigos cargados, usarlos para verificar duplicados
                if (this.todosLosCodigos.length > 0) {
                    const codigosBD = this.todosLosCodigos.filter(codigo => 
                        codigo.startsWith(base + '-') && 
                        (this.editando ? codigo !== this.codigoOriginal : true)
                    );
                    // Combinar con los códigos de la página actual
                    const codigosCombinados = [...new Set([...usados.map(d => d.codigo), ...codigosBD])];
                    usados = codigosCombinados.map(codigo => ({ codigo }));
                }
                
                let siguiente = 0;
                if (usados.length > 0) {
                    const sufijos = usados.map(d => {
                        const partes = d.codigo.split('-');
                        return parseInt(partes[partes.length - 1], 10);
                    }).filter(n => !isNaN(n));
                    
                    while (sufijos.includes(siguiente)) {
                        siguiente++;
                    }
                }
                
                const codigoFinal = `${base}-${String(siguiente).padStart(2, '0')}`;
                console.log('Generando código:', {
                    base,
                    editando: this.editando,
                    codigoOriginal: this.codigoOriginal,
                    usados: usados.length,
                    siguiente,
                    codigoFinal
                });
                
                return codigoFinal;
            }
        },

        methods : {
            numeroRegistro(index) {
                return (this.pagination.from || 1) + index;
            },
            abrirModalEliminarDispositivos() {
                const modalEliminar = this.$refs.modalEliminarDispositivos;
                document.body.appendChild(modalEliminar);
                modalEliminar.classList.add('mostrar');
                this.buscarEliminar = this.buscar;
                this.condicionEliminar = this.condicion;
                this.estadoEliminar = this.estado;
                this.listarDispositivosEliminar(1);
            },
            cerrarModalEliminarDispositivos() {
                const modalEliminar = this.$refs.modalEliminarDispositivos;
                modalEliminar.classList.remove('mostrar');
                this.arrayDispositivoEliminar = [];
                this.selectedDispositivos = [];
            },
            listarDispositivosEliminar(page) {
                let url = '/dispositivo?page=' + page + '&buscar=' + encodeURIComponent(this.buscarEliminar || '') + '&condicion=' + encodeURIComponent(this.condicionEliminar || '') + '&estado=' + encodeURIComponent(this.estadoEliminar || '');
                axios.get(url).then((response) => {
                    let respuesta = response.data;
                    this.arrayDispositivoEliminar = respuesta.dispositivos.data;
                    this.paginationEliminar = respuesta.pagination;
                    this.selectedDispositivos = [];
                }).catch((error) => {
                    console.log(error);
                });
            },
            cambiarPaginaEliminarDispositivos(page) {
                this.paginationEliminar.current_page = page;
                this.listarDispositivosEliminar(page);
            },
            toggleSeleccionDispositivosVisibles() {
                const idsVisibles = this.arrayDispositivoEliminar.map(dispositivo => dispositivo.id);

                if (this.todosDispositivosVisiblesSeleccionados) {
                    this.selectedDispositivos = this.selectedDispositivos.filter(id => !idsVisibles.includes(id));
                    return;
                }

                idsVisibles.forEach(id => {
                    if (!this.selectedDispositivos.includes(id)) {
                        this.selectedDispositivos.push(id);
                    }
                });
            },
            formatearListaEquiposEliminar(equipos) {
                if (!equipos || equipos.length === 0) {
                    return '';
                }

                return '<ul style="text-align:left; margin: 8px 0 0 18px; padding: 0;">' +
                    equipos.map((equipo) => {
                        const descripcion = equipo.descripcion ? ' - ' + equipo.descripcion : '';
                        return '<li><strong>' + equipo.codigo + '</strong>' + descripcion + '</li>';
                    }).join('') +
                    '</ul>';
            },
            eliminarDispositivosSeleccionados() {
                if (this.selectedDispositivos.length === 0) {
                    return;
                }

                axios.post('/dispositivo/verificar-eliminacion-multiple', {
                    ids: this.selectedDispositivos
                }).then((response) => {
                    const data = response.data;
                    let html = '';

                    if (data.total_eliminar > 0) {
                        html += '<p><strong>Se eliminarán ' + data.total_eliminar + ' equipo(s):</strong></p>';
                        html += this.formatearListaEquiposEliminar(data.eliminar);
                    }

                    if (data.total_bloqueados > 0) {
                        html += '<p style="margin-top: 12px; color: #dc3545;"><strong>' + data.total_bloqueados + ' equipo(s) no se eliminarán</strong> (tienen mantenimientos registrados):</p>';
                        html += this.formatearListaEquiposEliminar(data.bloqueados);
                    }

                    if (data.total_eliminar === 0) {
                        Swal.fire({
                            title: 'Atención',
                            html: html,
                            icon: 'warning',
                            confirmButtonText: 'Entendido'
                        });
                        return;
                    }

                    html += '<p style="margin-top: 14px;">¿Desea continuar con la eliminación?</p>';

                    Swal.fire({
                        title: 'Confirmar eliminación',
                        html: html,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Continuar',
                        cancelButtonText: 'Cancelar',
                        width: 650
                    }).then((result) => {
                        if (!result.isConfirmed) return;

                        axios.delete('/dispositivo/eliminar-multiple', {
                            data: { ids: data.ids_eliminar }
                        }).then((deleteResponse) => {
                            this.selectedDispositivos = [];
                            this.listarDispositivo(this.pagination.current_page, this.buscar, this.condicion, this.estado);
                            this.listarDispositivosEliminar(this.paginationEliminar.current_page || 1);

                            let mensajeFinal = deleteResponse.data.message || 'Dispositivos eliminados correctamente.';
                            if (data.total_bloqueados > 0) {
                                mensajeFinal += ' ' + data.total_bloqueados + ' equipo(s) no se eliminaron por tener mantenimientos.';
                            }

                            Swal.fire('Eliminado', mensajeFinal, 'success');
                        }).catch((error) => {
                            let mensaje = 'No se pudieron eliminar los dispositivos.';
                            if (error.response && error.response.data && error.response.data.message) {
                                mensaje = error.response.data.message;
                            }
                            Swal.fire('Error', mensaje, 'error');
                        });
                    });
                }).catch((error) => {
                    let mensaje = 'No se pudo verificar la eliminación de los dispositivos.';
                    if (error.response && error.response.data && error.response.data.message) {
                        mensaje = error.response.data.message;
                    }
                    Swal.fire('Error', mensaje, 'error');
                });
            },
            activar(id) {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: 'Esta acción activará el dispositivo',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, activar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.post('/dispositivo/activar', { id: id })
                            .then(response => {
                                Swal.fire({ 
                                    icon: 'success',
                                    title: 'Activado!',
                                    text: 'El dispositivo ha sido activado con éxito.',
                                    confirmButtonText: 'Entendido'
                                });
                                this.listarDispositivo(this.pagination.current_page,this.buscar,this.condicion,this.estado); 
                                if (window.actualizarAlertaMantenimiento) {
                                    window.actualizarAlertaMantenimiento();
                                }
                                this.actualizarConteoParpadeantes();
                                this.cargarEstadisticas();
                            })
                            .catch(error => {
                                console.error('Error al activar el dispositivo:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Hubo un error al activar el dispositivo: ' + (error.response?.data?.message || 'Error desconocido'),
                                    confirmButtonText: 'Entendido'
                                });
                            });
                    }
                });
            },
            desactivar(id) {
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: 'Esta acción desactivará el dispositivo',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, desactivar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.post('/dispositivo/desactivar', { id: id })
                            .then(response => {
                                Swal.fire({ 
                                    icon: 'success',
                                    title: 'Desactivado!',
                                    text: 'El dispositivo ha sido desactivado con éxito.',
                                    confirmButtonText: 'Entendido'
                                });
                                this.listarDispositivo(this.pagination.current_page,this.buscar,this.condicion,this.estado);
                                if (window.actualizarAlertaMantenimiento) {
                                    window.actualizarAlertaMantenimiento();
                                }   
                                this.actualizarConteoParpadeantes();
                                this.cargarEstadisticas();
                            })
                            .catch(error => {
                                console.error('Error al desactivar el dispositivo:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',    
                                    text: 'Hubo un error al desactivar el dispositivo: ' + (error.response?.data?.message || 'Error desconocido'),
                                    confirmButtonText: 'Entendido'
                                });
                            });
                    }
                });
            },
            limpiarFormulario() {
                this.dispositivoSeleccionado = '';
                this.idusuario = '';
                this.tipo_mantenimiento = '';
                this.estadoInicial = '';
                this.estadoFinal = '';
                this.observaciones = '';
                this.recomendaciones = 'Se recomienda mantener los dispositivos limpios, evitar el consumo de alimentos o bebidas cerca, y manipularlos con cuidado para prevenir daños físicos. También se sugiere no instalar programas sin autorización, realizar las actualizaciones del sistema operativo cuando se indique y utilizar los equipos únicamente para fines laborales. El uso responsable y consciente de los equipos no solo prolonga su vida útil, sino que también previene pérdidas de información y asegura la continuidad operativa de los procesos institucionales.';
                this.fecha_mantenimiento_proximo = '';
                // Limpiar mantenimiento preventivo
                this.mdato1 = false;
                this.mdato2 = false;
                this.mdato3 = false;
                this.mdato4 = false;
                this.mdato5 = false;
                this.mdato6 = false;
                this.mdato7 = false;
                this.mdato8 = false;
                this.otromdato7 = '';
                // Limpiar mantenimiento correctivo
                this.cdato1 = false;
                this.cdato2 = false;
                this.cdato3 = false;
                this.cdato4 = false;
                this.cdato5 = false;
                this.cdato6 = false;
                this.cdato7 = false;
                this.otrocdato2 = '';
                this.otrocdato3 = '';
                this.otrocdato4 = '';
                this.otrocdato7 = '';
                this.errorDispositivo = 0;
                this.errorMostrarMsjDispositivo = [];
                this.fecha_mantenimiento = null;
                // Limpiar repuestos utilizados/cambios realizados
                this.arrayRepuestos = [];
            },

            getMantenimientoPreventivo() {
                let mantenimientos = [];
                if (this.mdato1) mantenimientos.push('Limpieza física externa e interna');
                if (this.mdato2) mantenimientos.push('Actualización de software / sistema operativo');
                if (this.mdato3) mantenimientos.push('Revisión y ajuste de cables y puertos');
                if (this.mdato4) mantenimientos.push('Verificación de antivirus y parches de seguridad');
                if (this.mdato5) mantenimientos.push('Revisión de discos duros y uso de recursos');
                if (this.mdato6) mantenimientos.push('Pruebas de red y conectividad');
                if (this.mdato8) mantenimientos.push('Limpieza de archivos temporales / optimización');
                if (this.mdato7 && this.otromdato7) mantenimientos.push('Otro: ' + this.otromdato7);
                return mantenimientos;
            },

            getMantenimientoCorrectivo() {
                let mantenimientos = [];
                if (this.cdato1) mantenimientos.push('Diagnóstico de fallas');
                if (this.cdato2) {
                let reemplazo = 'Reemplazo de piezas';
                if (this.otrocdato2 || this.otrocdato3 || this.otrocdato4) {
                    reemplazo += ' - Componente: ' + (this.otrocdato2 || 'No especificado');
                    reemplazo += ', Detalle/Código: ' + (this.otrocdato3 || 'No especificado');
                    reemplazo += ', Estado: ' + (this.otrocdato4 || 'No especificado');
                }
                mantenimientos.push(reemplazo);
                }
                if (this.cdato3) mantenimientos.push('Reparación de hardware (pantalla, teclado, fuente, etc.)');
                if (this.cdato4) mantenimientos.push('Formateo y reinstalación del sistema');
                if (this.cdato5) mantenimientos.push('Eliminación de virus / malware');
                if (this.cdato6) mantenimientos.push('Configuración de red o periféricos');
                if (this.cdato7 && this.otrocdato7) mantenimientos.push('Otro: ' + this.otrocdato7);
                return mantenimientos;
            },

            getEstadoInicial() {
                return this.estadoInicial;
            },

            getEstadoFinal() {
                return this.estadoFinal;
            },

            determinarTipoMantenimiento() {
                const tienePreventivo = this.mdato1 || this.mdato2 || this.mdato3 || this.mdato4 || this.mdato5 || this.mdato6 || (this.mdato7 && this.otromdato7);
                const tieneCorrectivo = this.cdato1 || 
                                    (this.cdato2 && (this.otrocdato2 || this.otrocdato3 || this.otrocdato4)) || 
                                    this.cdato3 || 
                                    this.cdato4 || 
                                    this.cdato5 || 
                                    this.cdato6 || 
                                    (this.cdato7 && this.otrocdato7);

                if (tienePreventivo && tieneCorrectivo) {
                return 'Preventivo y Correctivo';
                } else if (tienePreventivo) {
                return 'Preventivo';
                } else if (tieneCorrectivo) {
                return 'Correctivo';
                }
                return '';
            },

            cerrarModalmantenimiento() {
                const modalmantenimiento = this.$refs.modalmantenimiento;
                modalmantenimiento.classList.remove('mostrarmantenimiento');
                this.modalmantenimiento = 0;
                this.pasoActual = 0;
                this.limpiarFormulario && this.limpiarFormulario();
            },
            guardar() {
                this.confirmarRegistro();
            },
            confirmarRegistro() {
                if (!this.estadoInicial) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe seleccionar el estado inicial del dispositivo',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                const tipoMantenimiento = this.determinarTipoMantenimiento();
                if (!tipoMantenimiento) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe seleccionar al menos un tipo de mantenimiento (Preventivo o Correctivo)',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                if (!this.estadoFinal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe seleccionar el estado final del dispositivo',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                if (!this.observaciones.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe ingresar las observaciones técnicas',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                if (!this.recomendaciones.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe ingresar las recomendaciones',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                // Si hay datos de repuesto en los campos individuales, agrégalos al arrayRepuestos antes de guardar
                if (this.cdato2 && (this.otrocdato2 || this.otrocdato3 || this.otrocdato4)) {
                // Evita duplicados si ya existe uno igual
                const existe = this.arrayRepuestos.some(r => r.componente === this.otrocdato2 && r.detalle_codigo === this.otrocdato3 && r.estado_componente === this.otrocdato4);
                if (!existe) {
                    this.arrayRepuestos.push({
                    componente: this.otrocdato2 || '',
                    detalle_codigo: this.otrocdato3 || '',
                    estado_componente: this.otrocdato4 || ''
                    });
                }
                }

                // Si todo está validado, mostrar confirmación
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Registrar!',
                    text: "¿Estás Seguro de Registrar este Mantenimiento?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
                        let me = this;
                        const mantenimientoData = {
                            'iddispositivo': this.dispositivoSeleccionado,
                            'idusuario': this.idusuario,
                            'tipo_mantenimiento': tipoMantenimiento,
                            'estado_inicial': this.estadoInicial,
                            'mantenimiento_preventivo': (this.mdato1 || this.mdato2 || this.mdato3 || this.mdato4 || this.mdato5 || this.mdato6 || (this.mdato7 && this.otromdato7)) ? JSON.stringify(this.getMantenimientoPreventivo()) : null,
                            'mantenimiento_correctivo': (this.cdato1 || this.cdato2 || this.cdato3 || this.cdato4 || this.cdato5 || this.cdato6 || (this.cdato7 && this.otrocdato7)) ? JSON.stringify(this.getMantenimientoCorrectivo()) : null,
                            'observaciones_tecnicas': this.observaciones,
                            'recomendaciones': this.recomendaciones,
                            'estado_final': this.estadoFinal,
                            'fecha_mantenimiento_proximo': this.fecha_mantenimiento_proximo,
                            'estado': 1,
                            'repuestos': JSON.stringify(this.arrayRepuestos)
                        };
                        axios.post('/mantenimiento/registrar', mantenimientoData)
                            .then(function (response) {
                                console.log('Respuesta completa:', response.data); 
                                // Para debug                               
                                // Primero abrimos el PDF
                                if (response.data && response.data.id) {
                                    const url = `/mantenimientos/${response.data.id}/boleta-conformidad`;
                                    me.loadingPdf = true;
                                    me.$nextTick(() => {
                                        const modal = me.$refs.modalLoading;
                                        if (modal && modal.parentNode === document.body) {
                                            modal.classList.remove('mostrar');
                                            document.body.removeChild(modal);
                                        }
                                    });
                                    axios.get(url, { responseType: 'blob' })
                                        .then(response => {
                                            const pdfBlob = new Blob([response.data], { type: 'application/pdf' });
                                            const pdfUrl = URL.createObjectURL(pdfBlob);
                                            window.open(pdfUrl, '_blank');
                                        })
                                        .catch(error => {
                                            console.error('Error al generar el PDF:', error);
                                        })                          
                                }
                                me.loadingPdf = false;
                                Swal.fire({
                                                icon: 'success',
                                                title: 'Registrado!',
                                                text: 'El Mantenimiento ha sido registrado con éxito.',
                                                confirmButtonText: 'Entendido'
                                            });
                                me.cerrarModalmantenimiento();
                                me.actualizarConteoParpadeantes();                                
                                me.listarDispositivo(me.pagination.current_page,me.buscar,me.condicion,me.estado);
                                if (window.actualizarAlertaMantenimiento) {
                                    window.actualizarAlertaMantenimiento();
                                }
                            })
                            .catch(function (error) {
                                console.log('Error completo:', error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Hubo un error al registrar el mantenimiento: ' + (error.response?.data?.message || 'Error desconocido'),
                                    confirmButtonText: 'Entendido'
                                });
                            });
                    }
                });
            },

            siguientePaso() {
            // Validación del primer paso
            if (this.pasoActual === 0) {
                if (!this.estadoInicial) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe seleccionar el estado inicial del dispositivo',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            }

            // Validación del segundo paso
            if (this.pasoActual === 1) {
                const tienePreventivo = this.mdato1 || this.mdato2 || this.mdato3 || this.mdato4 || this.mdato5 || this.mdato6 || (this.mdato7 && this.otromdato7);
                const tieneCorrectivo = this.cdato1 || 
                                    (this.cdato2 && (this.otrocdato2 || this.otrocdato3 || this.otrocdato4)) || 
                                    this.cdato3 || 
                                    this.cdato4 || 
                                    this.cdato5 || 
                                    this.cdato6 || 
                                    (this.cdato7 && this.otrocdato7);

                if (!tienePreventivo && !tieneCorrectivo) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe seleccionar al menos un tipo de mantenimiento (Preventivo o Correctivo)',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                // Validación específica para reemplazo de piezas
                if (this.cdato2 && (!this.otrocdato2 || !this.otrocdato3 || !this.otrocdato4)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Si selecciona Reemplazo de piezas, debe completar todos los campos (Componente, Detalle/Código y Estado)',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                // Validación para campos "Otro" en ambos tipos de mantenimiento
                if (this.mdato7 && !this.otromdato7.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Si selecciona "Otro" en mantenimiento preventivo, debe especificar el detalle',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                if (this.cdato7 && !this.otrocdato7.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Si selecciona "Otro" en mantenimiento correctivo, debe especificar el detalle',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            }

            // Validación del tercer paso
            if (this.pasoActual === 2) {
                if (!this.estadoFinal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe seleccionar el estado final del dispositivo',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                if (!this.observaciones.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe ingresar las observaciones técnicas',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }

                if (!this.recomendaciones.trim()) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Debe ingresar las recomendaciones',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            }

            this.pasoActual++;
        },


            actualizarCodigo() {
            // Asegurarse de que los valores no sean undefined o null
            const categoriaSeleccionada = this.arrayCategoria.find(c => c.id === this.idcategoria);
            // Extraer las primeras dos letras de la categoria seleccionada
            const categoriaCode = categoriaSeleccionada ? categoriaSeleccionada.nombre.slice(0, 2).toUpperCase() : '';
            const modeloCode = (this.modelo && this.modelo.slice(0, 2).toUpperCase()) || '';
            const marcaCode = (this.marca && this.marca.slice(0, 2).toUpperCase()) || '';
            const colorCode = (this.color && this.color.slice(0, 2).toUpperCase()) || '';

            // Generamos el código concatenado
            this.codigo = `${categoriaCode}-${modeloCode}-${marcaCode}-${colorCode}`;
            
            console.log('actualizarCodigo ejecutado:', {
                idcategoria: this.idcategoria,
                categoriaSeleccionada: categoriaSeleccionada?.nombre,
                categoriaCode,
                modelo: this.modelo,
                modeloCode,
                marca: this.marca,
                marcaCode,
                color: this.color,
                colorCode,
                codigoGenerado: this.codigo
            });
        },
            formatDate(date) {
                return moment(date).format('YYYY-MM-DD HH:mm:ss');  // El formato que prefieras
            },

            GenerarPrint() {
            // Llamada a la función para generar las etiquetas y enviarlas a la impresora
            this.imprimirEtiquetas();
            },
            imprimirEtiquetas() {
                const dispositivosParaImprimir = this.selectedDevices;

                // Promesa para cargar una imagen
                function loadImage(src) {
                    return new Promise((resolve, reject) => {
                        const img = new Image();
                        img.onload = () => resolve(img);
                        img.onerror = () => reject(new Error('Failed to load image: ' + src));
                        img.src = src;
                    });
                }

                // Crear el contenido de las etiquetas y asegurarnos de que todas las imágenes estén cargadas
                let imagePromises = [];

                dispositivosParaImprimir.forEach(dispositivo => {
                    let logoSrc = "/imagenes/logo-qr.png"; // Logo
                    let qrData = `Codigo: ${dispositivo.codigo} Serial: ${dispositivo.serial} Marca: ${dispositivo.marca}`;
                    let qrSrc = `https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=${encodeURIComponent(qrData)}`; // QR

                    // Cargar imágenes (logo y QR) como promesas
                    imagePromises.push(Promise.all([loadImage(logoSrc), loadImage(qrSrc)]).then(([logoImage, qrImage]) => {
                        return {
                            logoImage,
                            qrImage,
                            codigo: dispositivo.codigo
                        };
                    }));
                });

                // Una vez que todas las imágenes estén cargadas, proceder con la impresión
                Promise.all(imagePromises).then((imagenesCargadas) => {
                    // Crear el HTML de la impresión después de que todas las imágenes se hayan cargado
                    let printContent = "<html><head><style>";
                    printContent += "body { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; margin: 0; padding: 0; }"; // Ajustar etiquetas en la página
                    printContent += ".etiqueta { width: 29mm; height: 62mm; display: flex; flex-direction: column; justify-content: center; align-items: center; page-break-inside: avoid;  font-size: 12px; transform: rotate(180deg); transform-origin: center center; }"; // Ajustes generales
                    printContent += ".codigo { font-size: 12px; font-weight: bold; text-align: center; margin-top: 4mm; padding: 1mm; transform: rotate(90deg); transform-origin: center center; word-break: break-word; white-space: pre-wrap; max-width: 29mm; }"; // Código con ajuste automático
                    printContent += ".qrimg { width: 22mm; height: 22mm; text-align: center; transform: rotate(90deg); transform-origin: center center;}"; // QR ajustado
                    printContent += ".imagen { width: 18mm; height: 15mm; text-align: center; margin-bottom: 3mm; transform: rotate(90deg); transform-origin: center center; }"; // Logo ajustado
                    printContent += "</style></head><body>";

                    // Crear el HTML de la etiqueta con las imágenes cargadas
                    imagenesCargadas.forEach(imagen => {
                        let codigoConSaltos = imagen.codigo.replace(/(.{6})/g, "$1<br>"); // Agregar salto de línea cada 10 caracteres

                        printContent += `<div class="etiqueta">`;
                        printContent += `<img class="imagen" src="${imagen.logoImage.src}" alt="Logo">`;
                        printContent += `<img class="qrimg" src="${imagen.qrImage.src}" alt="QR">`;
                        printContent += `<span class="codigo">${codigoConSaltos}</span>`; // Código con saltos de línea automáticos
                        printContent += `</div>`;
                    });

                    printContent += "</body></html>";

                    // Abrir la ventana de impresión
                    let printWindow = window.open('', '', 'height=550,width=750');
                    printWindow.document.write(printContent);
                    printWindow.document.close();

                    // Agregar un retraso para asegurarse de que la ventana se haya cargado completamente
                    setTimeout(function() {
                        printWindow.print(); // Llamar a la función de impresión después del retraso
                        printWindow.close(); // Cerrar la ventana de impresión después de imprimir
                    }, 500); // Retraso de 500 milisegundos (0.5 segundo)

                    // Cerrar el modal después de la impresión utilizando el evento onafterprint
                    printWindow.onafterprint = () => {
                        this.cerrarModalprint(); // Llamar a la función que cierra el modal
                    };
                }).catch(error => {
                    console.error("Error al cargar imágenes:", error);
                });
            },            
            openModal() {
                const modal = this.$refs.modal;
                document.body.appendChild(modal);  // Moverlo al body
                modal.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                }, 
            openModalmantenimiento(id,idpersona) {
                const modalmantenimiento = this.$refs.modalmantenimiento;
                document.body.appendChild(modalmantenimiento);  // Moverlo al body
                modalmantenimiento.classList.add('mostrarmantenimiento');  
                this.recomendaciones = 'Se recomienda mantener los dispositivos limpios, evitar el consumo de alimentos o bebidas cerca, y manipularlos con cuidado para prevenir daños físicos. También se sugiere no instalar programas sin autorización, realizar las actualizaciones del sistema operativo cuando se indique y utilizar los equipos únicamente para fines laborales. El uso responsable y consciente de los equipos no solo prolonga su vida útil, sino que también previene pérdidas de información y asegura la continuidad operativa de los procesos institucionales.';
                this.dispositivoSeleccionado = id;  // Mostrarlo con la clase 'mostrar'
                this.idusuario = idpersona;
                }, 
            openModalrep() {
                const modalrep = this.$refs.modalrep;
                document.body.appendChild(modalrep);  // Moverlo al body
                modalrep.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                },
            openModalPrint() {
                const modalprint = this.$refs.modalprint;
                document.body.appendChild(modalprint);  // Moverlo al body
                modalprint.classList.add('mostrar');
                this.listarDispositivoPrint(this.buscarprint='');    // Mostrarlo con la clase 'mostrar'
                },
            GenerarPdf(buscar,condicion,estado){                
                this.loadingPdf = true;
                this.$nextTick(() => {
                    const modal = this.$refs.modalLoading;
                    if (modal) {
                        document.body.appendChild(modal);
                        modal.classList.add('mostrar');
                    }
                });
                
                const url = `/dispositivo/pdf?buscar=${encodeURIComponent(buscar || '')}&condicion=${encodeURIComponent(condicion || '')}&estado=${encodeURIComponent(estado || '')}&mantenimiento=${this.filtroMantenimiento}`;
                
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
            },
            selectPersona(){
                let me=this;
                var url= '/persona/selectPersona';
                axios.get(url).then(function (response) {
                    //console.log(response);
                    var respuesta= response.data;
                    me.arrayPersona = respuesta.personas;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            generarCodigoQR() {
                // Solo generar QR si hay datos en los campos requeridos
                if (this.campoValido(this.marca) && 
                    this.campoValido(this.serial) && 
                    this.campoValido(this.codigo)) {
                    const textoCodificado = encodeURIComponent(`Marca=${this.marca} Serial=${this.serial} Codigo=${this.codigo}`);
                    this.codigoQR = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${textoCodificado}`;
                } else {
                    this.codigoQR = null;
                }
            },
            abrirCodigoQR(codigoQRUrl) {
                if (codigoQRUrl) {
                    // Abre el código QR en una nueva ventana o pestaña
                    window.open(codigoQRUrl, '_blank');
                }
            },

            ocultarDetalle(){
              this.listado=1;
              this.listarDispositivo(this.pagination.current_page,this.buscar,this.condicion,this.estado);
            },

               verDispositivo(id){
                let me=this;
                me.arrayDispositivoDetalle = [];
                var arrayDispositivo=[];
                var url= '/dispositivo/obtenerCabecera?id=' + id;

                axios.get(url).then(function (response) {
                    var respuesta= response.data;
                    arrayDispositivo = respuesta.dispositivos;
                    
                    me.nombre = arrayDispositivo[0]['nombre'];
                    me.codigo = arrayDispositivo[0]['codigo'];
                    me.modelo = arrayDispositivo[0]['modelo'];
                    me.serie = arrayDispositivo[0]['serie'];

                })
                .catch(function (error) {
                    console.log(error);
                });
                //obtener datos de los detalles
                 var url= '/dispositivo/obtenerDetalles?id=' + id;

                axios.get(url).then(function (response) {
                    console.log(response);
                    var respuesta= response.data;
                    me.arrayDispositivoDetalle = respuesta.dispositivos;
                    me.openModalDetalle();

                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            openModalDetalle() {
                const modalDetalle = this.$refs.modalDetalle;
                document.body.appendChild(modalDetalle);
                modalDetalle.classList.add('mostrar');
            },
            cerrarModalDetalle() {
                const modalDetalle = this.$refs.modalDetalle;
                modalDetalle.classList.remove('mostrar');
                this.arrayDispositivoDetalle = [];
            },
            abrirImagenGrande(imagen) {
                this.imagenGrande = imagen || '/imagenes/dispositivos/producto.png';
                const modalImagenGrande = this.$refs.modalImagenGrande;
                document.body.appendChild(modalImagenGrande);
                modalImagenGrande.classList.add('mostrar');
            },
            cerrarImagenGrande() {
                const modalImagenGrande = this.$refs.modalImagenGrande;
                modalImagenGrande.classList.remove('mostrar');
                this.imagenGrande = '/imagenes/dispositivos/producto.png';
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
            listarDispositivo(page, buscar, condicion, estado) {
                let me = this;
                let url = '/dispositivo?page=' + page + '&buscar=' + encodeURIComponent(buscar || '') + '&condicion=' + encodeURIComponent(condicion || '') + '&estado=' + encodeURIComponent(estado || '');
                
                // Si estamos filtrando por mantenimiento, agregamos el parámetro
                if (this.filtroMantenimiento) {
                    url += '&mantenimiento=1';
                }
                
                axios.get(url).then(function (response) {
                    var respuesta = response.data;
                    me.arrayDispositivo = respuesta.dispositivos.data;
                    me.pagination = respuesta.pagination;
                    me.selectedDispositivos = [];
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            listarDispositivoPrint(buscarprint){
                let me=this;
                var url= '/dispositivo/print?buscarprint='+ encodeURIComponent(buscarprint || '');
                axios.get(url).then(function (response) {
                    var respuesta= response.data;
                    me.arrayDispositivoPrint = respuesta.dispositivos.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
           
            selectCategoria(){
                let me=this;
                var url= '/categoria/selectCategoria';
                axios.get(url).then(function (response) {
                    //console.log(response);
                    var respuesta= response.data;
                    me.arrayCategoria = respuesta.categorias;
                    me.actualizarCodigo();
                })
                .catch(function (error) {
                    console.log(error);
                });
            },     
            selectEstado(){
                let me=this;
                var url= '/estado/selectEstado';
                axios.get(url).then(function (response) {
                    //console.log(response);
                    var respuesta= response.data;
                    me.arrayEstado = respuesta.estados;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            cambiarPagina(page,buscar,condicion,estado){
                let me = this;
                //Actualiza la página actual
                me.pagination.current_page = page;
                //Envia la petición para visualizar la data de esa página
                me.listarDispositivo(page,buscar,condicion,estado);
            },
            registrarDispositivo(){               
                // Activar validación
                this.wasValidated = true;
                
                // Validar campos requeridos
                if (!this.campoValido(this.idcategoria) || 
                    !this.campoValido(this.marca) || 
                    !this.campoValido(this.modelo) || 
                    !this.campoValido(this.serial) || 
                    !this.campoValido(this.color) || 
                    !this.campoValido(this.descripcion) ||
                    !this.campoValido(this.idestado)) {
                    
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
                    text: "Estás Seguro de Registrar esta Dispositivo?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
                        this.loadingGuardar = true;
                        let me = this;
                        let formData = new FormData();
                        formData.append('idcategoria', this.idcategoria);
                        formData.append('idestado', this.idestado);
                        formData.append('fecha_mantenimiento_proximo', this.fecha_mantenimiento_proximo);
                        formData.append('marca', this.marca);
                        formData.append('modelo', this.modelo);
                        formData.append('serial', this.serial);
                        formData.append('color', this.color);
                        formData.append('codigo', this.codigoCompleto);
                        formData.append('descripcion', this.descripcion);
                        formData.append('ipred', this.ipred);
                        formData.append('fecha_compra', this.fecha_compra);
                        formData.append('fecha_asignacion', this.fecha_asignacion);
                        formData.append('imagen', this.imagen);

                        axios.post('/dispositivo/registrar',formData).then(function (response) {
                            Swal.fire(
                                'Registrado!',
                                'El Dispositivo ha sido registrado con éxito.',
                                'success'
                            )
                            me.cerrarModal();
                            me.listarDispositivo(1,me.buscar,me.condicion,me.estado);
                        }).catch(function (error) {
                            console.log(error);
                        }).finally(() => {
                            me.loadingGuardar = false;
                        });
                    }
                }) 
            },
            asignarDispositivo(){
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Registrar!',
                    text: "Estás Seguro de Asignar esta Dispositivo?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
                let me = this;
                let formData = new FormData();
                formData.append('id', this.id);
                formData.append('idpersona', this.idpersona);              

                axios.post('/dispositivo/asignar',formData).then(function (response) {
                    me.cerrarModalrep();
                    Swal.fire(
                        'Asignado!',
                        'El Dispositivo ha sido asignado con éxito.',
                        'success'
                        )
                    }).catch(function (error) {
                        console.log(error);
                    });
                } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                }
                }) 
            },
            actualizarDispositivo(){
                this.wasValidated = true;
                
                // Validar campos requeridos
                if (!this.campoValido(this.idcategoria) || 
                    !this.campoValido(this.marca) || 
                    !this.campoValido(this.modelo) || 
                    !this.campoValido(this.serial) || 
                    !this.campoValido(this.color) || 
                    !this.campoValido(this.descripcion) ||
                    !this.campoValido(this.idestado)) {
                    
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
                    text: "Estás Seguro de Actualizar este Dispositivo?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Actualizar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
                        this.loadingGuardar = true;
                        let me = this;
                        let formData = new FormData();
                        formData.append('id', this.articulo_id);
                        formData.append('idcategoria', this.idcategoria);                
                        formData.append('idestado', this.idestado);
                        formData.append('fecha_mantenimiento_proximo', this.fecha_mantenimiento_proximo);
                        formData.append('codigo', this.codigoCompleto);            
                        formData.append('marca', this.marca);
                        formData.append('color', this.color);
                        formData.append('modelo', this.modelo);
                        formData.append('serial', this.serial);                
                        formData.append('fecha_compra', this.fecha_compra); 
                        formData.append('fecha_asignacion', this.fecha_asignacion);
                        formData.append('descripcion', this.descripcion);
                        formData.append('ipred', this.ipred);
                        formData.append('imagen', this.imagen);
                        axios.post('/dispositivo/actualizar',formData).then(function (response) {
                            Swal.fire(
                                'Actualizado!',
                                'El Dispositivo se ha sido actualizado con éxito.',
                                'success'
                                )
                            me.cerrarModal();
                            me.actualizarConteoParpadeantes();
                            me.listarDispositivo(this.pagination.current_page, this.buscar, this.condicion, this.estado);
                        }).catch(function (error) {
                            console.log(error);
                        }).finally(() => {
                            me.loadingGuardar = false;
                        });
                    }
                }) 
            },
            cerrarModal(){
                const modal = this.$refs.modal;
                modal.classList.remove('mostrar');
                this.tituloModal='';
                this.idcategoria= 0;
                this.nombre_categoria = '';
                this.ipred = '';
                this.fecha_compra = '';
                this.fecha_asignacion = '';
                this.color = '';
                this.descripcion = '';
                this.marca = '';
                this.modelo = '';
                this.serial = '';
                this.imagen = '';
                this.imagenmin = '/imagenes/dispositivos/producto.png';
                this.codigoOriginal = '';
                this.idestado= 0;
                this.nombre_estado = '';
                this.fecha_mantenimiento_proximo = '';
                this.errorArticulo=0;
                this.wasValidated = false;
                // Limpiar el input de imagen
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
                this.listarDispositivo(this.pagination.current_page,this.buscar,this.condicion,this.estado);
            },
             cerrarModalrep(){                
                const modalrep = this.$refs.modalrep;
                modalrep.classList.remove('mostrar');
                this.tituloModal='';                
                this.listarDispositivo(this.pagination.current_page,this.buscar,this.condicion,this.estado);
            },

            cerrarModalprint(){                
                const modalprint = this.$refs.modalprint;
                this.selectedDevices = [];
                modalprint.classList.remove('mostrar');
                this.tituloModal='';                
                this.listarDispositivoPrint(this.pagination.current_page,this.buscar);
            },
              modalAsignar(modelo, accion, data = []){
                switch(modelo){
                    case "dispositivo":
                    {
                        this.selectPersona();
                        switch(accion){
                            case 'asignar':
                            {
                                this.openModalrep(); 
                                this.id=data['id'];
                                this.idpersona=data['idpersona'];
                                this.tituloModal = 'Asignar Dispositivo';
                                this.tipoAccion = 3;
                                break;
                            }
                        }
                    }
                }
            },

            modalPrint(modelo, accion, data = []){
                switch(modelo){
                    case "dispositivo":
                    {
                        switch(accion){
                            case 'print':
                            {
                                this.openModalPrint(); 
                                this.tituloModal = 'Imprimir QR';
                                this.idcategoria=0;
                                this.marca = '';
                                this.modelo = '';
                                this.serial = '';
                                this.color = '';
                                this.codigo = '';
                                this.descripcion = '';
                                this.fecha_compra = '';
                                this.fecha_asignacion = '';
                                this.idestado=0;
                                this.fecha_mantenimiento_proximo = '';
                                this.imagen = '';
                                this.imagenmin = '';
                                this.exp ='0';
                                this.tipoAccion = 1;
                                break;
                            }
                        }
                    }
                }
            },
            abrirModal(modelo, accion, data = []){
                switch(modelo){
                    case "dispositivo":
                    {                       
                    this.selectCategoria();
                    this.selectEstado();
                        switch(accion){
                            case 'registrar':
                            {
                                this.openModal(); 
                                this.tituloModal = 'Registrar Dispositivo';
                                this.idcategoria=0;
                                this.marca = '';
                                this.modelo = '';
                                this.serial = '';
                                this.color = '';
                                this.codigo = '';
                                this.descripcion = '';
                                this.fecha_compra = '';
                                this.fecha_asignacion = '';
                                this.ipred = '';                                
                                this.idestado=0;
                                this.fecha_mantenimiento_proximo = '';
                                this.imagen = '';
                                this.imagenmin = '/imagenes/dispositivos/producto.png';
                                this.exp ='0';
                                this.tipoAccion = 1;
                                this.editando = false;
                                
                                // Cargar todos los códigos de la BD para verificar duplicados al registrar
                                this.cargarTodosLosCodigos();
                                
                                if (this.$refs.fileInput) {
                                    this.$refs.fileInput.value = '';
                                }
                                break;
                            }
                            case 'actualizar':
                            {
                                this.editando = true;
                                this.openModal();
                                this.tituloModal = 'Actualizar Dispositivo';
                                this.tipoAccion = 2;
                                
                                // Cargar todos los códigos de la BD para verificar duplicados
                                this.cargarTodosLosCodigos();
                                
                                // Asignar todos los datos, incluido el 'articulo_id', antes de manipular el código
                                this.articulo_id = data['id'];
                                this.idcategoria = data['idcategoria'];
                                this.marca = data['marca'];
                                this.modelo = data['modelo'];
                                this.serial = data['serial'];
                                this.color = data['color'];
                                this.descripcion = data['descripcion'];
                                this.fecha_compra = data['fecha_compra'];
                                this.fecha_asignacion = data['fecha_asignacion'];
                                this.ipred = data['ipred'];
                                this.idestado = data['idestado'];
                                this.fecha_mantenimiento_proximo = data['fecha_mantenimiento_proximo'];
                                this.imagen = data['imagen'];
                                this.imagenmin = data['imagen'] ? '/imagenes/dispositivos/' + data['imagen'] : '/imagenes/dispositivos/producto.png';
                                this.exp = data['exp'] || '0';
                                
                                // Preservar el código original para que codigoCompleto pueda validarlo
                                // Los watchers se activarán después y regenerarán el código base si es necesario
                                this.codigoOriginal = data['codigo'];
                                
                                break;
                            }
                        }
                    }
                }
            },
            isNearMaintenance(fecha) {
                if (!fecha) return false;
                const hoy = new Date();
                const fechaMantenimiento = new Date(fecha);
                const diasDiferencia = Math.ceil((fechaMantenimiento - hoy) / (1000 * 60 * 60 * 24));
                return diasDiferencia <= 7; // Parpadea si está dentro de los próximos 7 días
            },
            actualizarConteoParpadeantes() {
                let me = this;
                axios.get('/dispositivo/proximos-mantenimientos').then(function (response) {
                    me.cantidadParpadeantes = response.data.total;
                    if (me.cantidadParpadeantes === 0) {
                        me.mostrarSoloParpadeantes = false;
                        me.filtroMantenimiento = false;
                        if(me.listado==2){                            
                        }else{
                            me.listarDispositivo(me.pagination.current_page, me.buscar, me.condicion, me.estado);
                        }
                    }
                    if (window.actualizarAlertaMantenimiento) {
                        window.actualizarAlertaMantenimiento();
                        window.cargarMantenimientos();
                    }
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            filtrarParpadeantes() {
                if (this.cantidadParpadeantes > 0) {
                    this.filtroMantenimiento = !this.filtroMantenimiento;
                    console.log("Filtro de mantenimiento (filtrarParpadeantes):", this.filtroMantenimiento, "buscar:", this.buscar, "condicion:", this.condicion, "estado:", this.estado);
                    this.listarDispositivo(1, this.buscar, this.condicion, this.estado);
                }
            },
            campoValido(valor) {
                if (typeof valor === 'number') return valor > 0;
                return valor && valor.toString().trim().length > 0;
            },
            cargarTodosLosCodigos() {
                let me = this;
                axios.get('/dispositivo/todos-los-codigos').then(function (response) {
                    me.todosLosCodigos = response.data.codigos || [];
                    console.log('Códigos cargados:', me.todosLosCodigos);
                }).catch(function (error) {
                    console.log('Error al cargar códigos:', error);
                    me.todosLosCodigos = [];
                });
            },
            cargarEstadisticas() {
                axios.get('/dispositivo/estadisticas').then(response => {
                    this.estadisticas = response.data;
                }).catch(error => {
                    console.error('Error al cargar estadísticas:', error);
                });
            },
        },
        mounted() {
            this.listarDispositivo(1, '', '', '');
            this.cargarEstadisticas();
            this.actualizarConteoParpadeantes();
            setInterval(() => {
                this.blinkOn = !this.blinkOn;
            }, 1000);
            // Actualizar el conteo cada minuto
            setInterval(() => {
                this.actualizarConteoParpadeantes();
            }, 60000);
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
        z-index: 99 !important; /* Asegúrate de que este valor sea alto */
    }

    .modal-content {
        width: 100%; /* Ajusta el ancho según necesites */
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
    .orders-component-title {
    margin: 40px 0px;
    font-weight: bold;
    line-height: 24px;
    text-decoration: underline;
    }

    .black-color {
    color: black;
    }
    .fa-2xd {
    font-size: 31px;
}

.blink-warning {
    background-color: #ff0000ea !important;
}

.blink-warning td {
    color: #fff !important;
}

/* Restaurar el color y fondo de badges y botones */
.blink-warning td .badge,
.blink-warning td .btn {
    color: #fff !important;
    background-color: revert !important;
    border-color: revert !important;
    box-shadow: revert !important;
}

/* Forzar colores de Bootstrap en botones dentro de filas parpadeantes */
.blink-warning td .btn-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
}
.blink-warning td .btn-danger {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
}
.blink-warning td .btn-warning {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
    color: #ffffff !important;
}
.blink-warning td .btn-info {
    background-color: #17a2b8 !important;
    border-color: #17a2b8 !important;
}
.blink-warning td .btn-primary {
    background-color: #007bff !important;
    border-color: #007bff !important;
}
.blink-warning td .btn-secondary {
    background-color: #6c757d !important;
    border-color: #6c757d !important;
}

/* Forzar colores de Bootstrap en badges dentro de filas parpadeantes */
.blink-warning td .badge.bg-success {
    background-color: #3ac47d !important;
}
.blink-warning td .badge.bg-danger {
    background-color: #dc3545 !important;
}
.blink-warning td .badge.bg-warning {
    background-color: #ffc107 !important;
    color: #212529 !important;
}
.blink-warning td .badge.bg-info {
    background-color: #17a2b8 !important;
}
.blink-warning td .badge.bg-primary {
    background-color: #007bff !important;
}

/* Deshabilita el hover en toda la fila y sus celdas cuando parpadea */
tbody tr.blink-warning:hover,
tbody tr.blink-warning:hover td,
tbody tr.blink-warning td:hover,
.table-hover tbody tr.blink-warning:hover,
.table-hover tbody tr.blink-warning:hover td,
.table-hover tbody tr.blink-warning td:hover,
.table-striped tbody tr.blink-warning:hover,
.table-striped tbody tr.blink-warning:hover td,
.table-striped tbody tr.blink-warning td:hover {
  background-color: #ff0000 !important;
  cursor: default !important;
  box-shadow: none !important;
  filter: none !important;
}

@keyframes blink {
    0% {
        background-color: transparent;
    }
    33% {
        background-color: transparent;
    }
    33.1% {
        background-color: #ff0000;
    }
    66% {
        background-color: #ff0000;
    }
    66.1% {
        background-color: transparent;
    }
    100% {
        background-color: transparent;
    }
}

@keyframes textColor {
    0% {
        color: #000 !important;
    }
    33% {
        color: #000 !important;
    }
    33.1% {
        color: #fff !important;
    }
    66% {
        color: #fff !important;
    }
    66.1% {
        color: #000 !important;
    }
    100% {
        color: #000 !important;
    }
}

.btn-warning .badge {
    margin-left: 5px;
    font-size: 0.8em;
    padding: 3px 6px;
    border-radius: 10px;
}

.btn-warning:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-warning:not(:disabled):hover .badge {
    background-color: #dc3545;
}

.btn-warning.active {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #000;
}

.btn-warning.active .badge {
    background-color: #dc3545;
}

.btn-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.notification-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: #dc3545;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.btn-circle:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-circle:not(:disabled):hover {
    background-color: #ffc107;
    border-color: #ffc107;
}

.btn-circle.active {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #000;
}

     /* Estilos para el modal */
     .modalmantenimiento.mostrarmantenimiento {
        height: 100% !important;
        display: block !important;
        top: 0;
        left: 0;
        width: 100%;
        opacity: 1 !important;
        background-color: rgba(60, 41, 41, 0.5) !important;
        z-index: 99 !important;
    }

    .modalmantenimiento.modalmantenimiento .modal-content {
        background-color: rgb(0, 0, 0) !important;
        color: white;
        width: 100%;
        margin: auto;
        position: relative;
        z-index: 100;
    }
    
    /* Estilos para el timeline */
    .modalmantenimiento.mostrarmantenimiento .timeline {
        flex-wrap: wrap;
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
  
    .modalmantenimiento.mostrarmantenimiento .timeline-step {
        text-align: center;
        flex: 1;
        position: relative;
    }
  
    .modalmantenimiento.mostrarmantenimiento .step-circle {
        width: 30px;
        height: 30px;
        margin: 0 auto;
        border: 2px solid white;
        border-radius: 50%;
        line-height: 28px;
        font-size: 14px;
    }
  
    .modalmantenimiento.mostrarmantenimiento .timeline-step.active .step-circle {
        border-color: #ff6f00;
        background-color: #ff6f00;
        color: rgb(255, 255, 255);
    }
  
    .modalmantenimiento.mostrarmantenimiento .step-label {
        margin-top: 0.3rem;
        font-size: initial;
        font-weight: bold;
    }

    /* Estilos para todos los checkboxes y radio buttons */
    .modalmantenimiento.mostrarmantenimiento .form-check-input {
        width: 1.5em;
        height: 1.5em;
        margin-right: 0.5em;
        cursor: pointer;
        background-color: #000;
        border: 2px solid #fff;
        border-radius: 50%; /* Hace que todos sean redondos */
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .modalmantenimiento.mostrarmantenimiento .form-check-input:checked {
        background-color: #ff6f00;
        border-color: #ff6f00;
    }

    .modalmantenimiento.mostrarmantenimiento .form-check-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 111, 0, 0.25);
        border-color: #ff6f00;
    }

    .modalmantenimiento.mostrarmantenimiento .form-check-label {
        font-size: 1.1em;
        cursor: pointer;
        color: #fff;
    }

    /* Estilos para los botones */
    .modalmantenimiento.mostrarmantenimiento .btn {
        padding: 0.5rem 1.5rem;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
    }
  
    .modalmantenimiento.mostrarmantenimiento .btn-primary {
        background: #ff6f00;
        color: white;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-secondary {
        background: #999;
        color: white;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-warning {
        background: cornflowerblue;
        color: white;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-success {
        background: green;
        color: white;
    }

    /* Estilos para los grupos de formulario */
    .modalmantenimiento.mostrarmantenimiento .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
  
    .modalmantenimiento.mostrarmantenimiento .modal-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 0.5rem;
        border: dotted;
        background: #0a0d1000;
    }

    /* Estilos base para el modal de mantenimiento */
    .modalmantenimiento {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        overflow-y: auto;
    }

    .modalmantenimiento.mostrarmantenimiento {
        display: block !important;
        opacity: 1 !important;
    }

    .modalmantenimiento.mostrarmantenimiento .modal-content {
        background-color: #000;
        color: white;
        width: 100%;
        max-width: 1200px;
        margin: 5% auto;
        position: relative;
        z-index: 1001;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }


    .modalmantenimiento.modalmantenimiento .modal-footer {
        display: flex;
        justify-content: space-between;
        margin-top: 0.5rem;
        border: dotted;
        background: #0a0d1000;
    }

    /* Estilos para el timeline */
    .modalmantenimiento.mostrarmantenimiento .timeline {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
    }

    .modalmantenimiento.mostrarmantenimiento .timeline-step {
        text-align: center;
        flex: 1;
        position: relative;
    }

    .modalmantenimiento.mostrarmantenimiento .step-circle {
        width: 30px;
        height: 30px;
        margin: 0 auto;
        border: 2px solid white;
        border-radius: 50%;
        line-height: 28px;
        font-size: 14px;
    }

    .modalmantenimiento.mostrarmantenimiento .timeline-step.active .step-circle {
        border-color: #ff6f00;
        background-color: #ff6f00;
        color: rgb(255, 255, 255);
    }

    .modalmantenimiento.mostrarmantenimiento .step-label {
        margin-top: 0.3rem;
        font-size: initial;
        font-weight: bold;
    }

    /* Estilos para los checkboxes y radio buttons */
    .modalmantenimiento.mostrarmantenimiento .form-check-input {
        width: 1.5em;
        height: 1.5em;
        margin-right: 0.5em;
        cursor: pointer;
        background-color: #000;
        border: 2px solid #fff;
        border-radius: 50%;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
    }

    .modalmantenimiento.mostrarmantenimiento .form-check-input:checked {
        background-color: #ff6f00;
        border-color: #ff6f00;
    }

    .modalmantenimiento.mostrarmantenimiento .form-check-input:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 111, 0, 0.25);
        border-color: #ff6f00;
    }

    .modalmantenimiento.mostrarmantenimiento .form-check-label {
        font-size: 1.1em;
        cursor: pointer;
        color: #fff;
    }

    /* Estilos para los botones */
    .modalmantenimiento.mostrarmantenimiento .btn {
        padding: 0.5rem 1.5rem;
        border-radius: 5px;
        font-weight: bold;
        cursor: pointer;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-primary {
        background: #ff6f00;
        color: white;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-secondary {
        background: #999;
        color: white;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-warning {
        background: cornflowerblue;
        color: white;
    }

    .modalmantenimiento.mostrarmantenimiento .btn-success {
        background: green;
        color: white;
    }

    /* Estilos para los grupos de formulario */
    .modalmantenimiento.mostrarmantenimiento .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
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
