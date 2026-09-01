<template>
    <main class="main">         
        <section class="full-width header-well">
                    <div class="full-width header-well-icon">
                       <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
                    </div>
                    <div class="full-width header-well-text" style="text-align: center;">
                        <p class="text-GT Eesti Pro Display Bold">
                            ACCESORIOS UNIFRANZ
                        </p>
                    </div>
            </section>
          <!-- Ejemplo de tabla Listado -->                           
          <div class="container-fluid">  
          <template v-if="listado==1">     
                <div class="row">
                <div class="col-md-12">
                    <div class="main-card mb-3 card">             
              <div class="card-header"> ACCESORIOS
                <div class="btn-actions-pane-right">
                    <div class="input-group"> 
                        <select v-model="condicion" @click="listarAccesorio(1,buscar,condicion)" class="form-select col-md-4">
                                <option value="" disabled>Seleccione la Opcion</option>
                                <option value="">Todos</option>
                                <option value="1">Asignados</option>
                                <option value="0">No Asignados</option>                                              
                            </select>   
                              <input type="text" v-model="buscar" @keyup.enter="listarAccesorio(1,buscar,condicion)" class="form-control" placeholder="Texto a buscar">
                              <button type="submit" @click="listarAccesorio(1,buscar,condicion)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                                            
                  <button type="button" @click="abrirModal('accesorio','registrar')" class="btn btn-secondary float-right">
                      <i class="fa fa-plus"></i>&nbsp; Registrar Accesorios
                  </button>
                  <button type="button" @click="GenerarPdf(buscar,condicion)" class="btn btn-danger float-right">
                    <i class="fa fa-file-pdf"></i>&nbsp;
                </button>
                <button type="button" @click="modalPrint('dispositivo','print')" class="btn btn-success float-right">
                                                <i class="fa fa-print"></i>
                                            </button>
                    </div>
                </div>
              </div>
              <div class="table-responsive" style="text-align: center;">
                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                  <thead>
                      <tr >
                          <th class="mdl-data-table__cell--non-numeric">Imagen</th>
                              <th>Accesorio</th>	
                              <th>Código</th>                                    
                              <th>Fecha Compra</th>
                              <th>Fecha Garantía</th>
                              <th>Descripción</th>
                              <th>Detalle</th>
                              <th>Fecha Asignación</th>
                              <th>Fecha Registro</th>                       
                              <th>Opciones</th>
                      </tr>
                  </thead>
                    <tbody v-if="arrayAccesorio.length > 0">
                          <tr v-for="accesorio in arrayAccesorio"  :key="accesorio.id">
                              <td class="text-center text-muted"><img class = "rounded-circle" :src="'/imagenes/accesorios/' + accesorio.imagen" width="70" height="70" @click="verArticulo(accesorio.id)"></td>
                              <td v-text="accesorio.ncategoria"></td>
                              <td>
                                <!-- Celda para mostrar el código QR -->
                                <img  v-if="accesorio.codigoQR" :src="accesorio.codigoQR"  alt="Código QR"  width="70" height="70" style="border-radius: 0px;"
                                @click="abrirCodigoQR(accesorio.codigoQR)">                                      
                            </td>                            
                              <td v-text="accesorio.fecha_compra"></td>                                    
                              <td v-text="accesorio.fecha_garantia ? accesorio.fecha_garantia : 'Sin Garantía'"></td>
                              <td v-text="accesorio.descripcion"></td>
                              <td>
                                <div v-if="accesorio.condicion == 1">
                                    <span class="badge bg-success">Asignado</span><br>
                                    <span class="badge bg-info" style="color: white;"  >{{accesorio.asignado}}</span>
                                </div>
                                <div v-else>
                                    <span class="badge bg-danger">No Asignado</span>
                                </div>   
                            </td> 
                            <td>
                                <div v-if="accesorio.fecha_asignacion == null">
                                    <span>Sin Asignacion</span>
                                </div>
                                <div v-else>
                                    <span style="color: coral;" v-text="accesorio.fecha_asignacion"></span>  
                                </div>
                            </td>
                            <td v-text="formatDate(accesorio.created_at)"></td>                            
                              <td>
                                <button type="button" @click="modalAsignar('accesorio','asignar',accesorio)" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-solid fa-user"></i>
                                    </button>
                                  <button style="color: white;" type="button" @click="abrirModal('accesorio','actualizar',accesorio)" class="btn btn-warning btn-sm">
                                    <i class="fa fa-pencil"></i>
                                  </button> &nbsp;
                              </td>
                          </tr>                                
                      </tbody>
                      <tbody v-else>
                        <tr>
                            <td colspan="10" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay accesorios registrados</td>
                        </tr>
                    </tbody>
              </table>
          </div>
          <div class="d-block text-center card-footer" style="position: relative; min-height: 56px;">          
                    <button type="button" @click="abrirModalEliminarAccesorios" class="btn btn-danger" style="position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);">
                        <i class="fa fa-trash"></i>&nbsp; Eliminar múltiples
                    </button>
                    <nav>
                      <ul class="pagination">
                          <li class="page-item" v-if="pagination.current_page > 1">
                              <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1,buscar,condicion)">Ant</a>
                          </li>
                          <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                              <a class="page-link" href="#" @click.prevent="cambiarPagina(page,buscar,condicion)" v-text="page"></a>
                          </li>
                          <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                              <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1,buscar,condicion)">Sig</a>
                          </li>
                      </ul>
                  </nav>
                </div>
               </div>
            </div>
          </div>
          </template>

           <template v-else-if="listado==2">
            <div class="card-header">
                  <i class="fa fa-align-justify"></i> Accesorios
              </div>
                    <div class="mdl-cell mdl-cell--4-col-phone mdl-cell--8-col-tablet mdl-cell--12-col-desktop">
                        <div class="form-group row border">
                      <div class="table-responsive col-md-12">
                          <table class="table">
                              <thead>
                                  <tr>
                                      <th>Nombre del Accesorio</th>
                                      <th>Área</th>
                                      <th>Estado del Accesorio</th>
                                      <th>Descripción</th>
                                  </tr>
                              </thead>
                              <tbody v-if="arrayArticulo.length">
                                   <tr v-for="articulo in arrayArticulo"  :key="articulo.id">
                                      <td v-text="articulo.nombre"></td>
                                      <td v-text="articulo.nombre_categoria"></td>
                                      <td v-text="articulo.nombre_estado"></td>                                   
                                      <td v-text="articulo.descripcion"></td>                                            
                                  </tr>
                              </tbody>                                
                          </table>
                      </div>
                  </div>
              </div>
              <div class="card-body">
                  <div class="form-group row border">
                      <div class="table-responsive col-md-12">
                          <table class="table">
                              <thead>
                                  <tr>
                                      <th>Cantidad</th>
                                      <th>Medida</th>
                                      <th>Garantía</th>
                                      <th>Tiempo</th>
                                       <th>Marca</th>
                                      <th>Fecha de Registro</th>
                                  </tr>
                              </thead>
                              <tbody v-if="arrayArticulo.length">
                                   <tr v-for="articulo in arrayArticulo"  :key="articulo.id">
                                      <td v-text="articulo.stock"></td>
                                      <td v-text="articulo.nombre_unidad"></td>
                                      <td v-text="articulo.tiempo"></td>                                   
                                      <td v-text="articulo.nombre_tiempo"></td>
                                      <td v-text="articulo.marca"></td>
                                      <td v-text="articulo.created_at"></td>                                             
                                  </tr>
                              </tbody>                                
                          </table>
                      </div>
                  </div>
              </div>
                  <div class="card-body">
                      <div class="form-group row border">
                          <div class="col-md-2">
                              <div class="form-group">
                               </div>
                          </div>
                          <div class="col-md-5">
                              <div class="form-group">
                                  <div v-for="articulo in arrayArticulo" :key="articulo.id">
                                       <img class = "img-square" :src="'/imagenes/articulos/' + articulo.imagen" width="200" height="200">
                                  </div>
                               </div>
                          </div>
                         <div class="col-md-5">
                              <label v-if="codigo" placeholder="Código de barras">
                              <barcode :value="codigo" :options="{ format: 'EAN-13' }">
                                      Generando código de barras.    
                              </barcode>                                       
                          </label>
                      </div>
                  </div>
                  <div class="form-group row">
                      <div class="col-md-12">
                          <button type="button" @click="ocultarDetalle()"  class="btn botonlogin">Cerrar</button>
                      </div>
                  </div>
              </div>              
          </template>          
        </div>
        <div ref="modalEliminarAccesorios" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5%;">
                    <div class="modal-content">
                      <div class="modal-header">
                            <i class="zmdi zmdi-delete"></i>
                            <h4 class="modal-title">Eliminar accesorios</h4>
                            <button type="button" @click="cerrarModalEliminarAccesorios()" style="margin: 0;" class="btn-close" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="input-group mb-3">
                                <select v-model="condicionEliminar" @change="listarAccesoriosEliminar(1)" class="form-select">
                                    <option value="">Todos</option>
                                    <option value="1">Asignados</option>
                                    <option value="0">No Asignados</option>
                                </select>
                                <input type="text" v-model="buscarEliminar" @keyup.enter="listarAccesoriosEliminar(1)" class="form-control" placeholder="Texto a buscar">
                                <button type="button" @click="listarAccesoriosEliminar(1)" class="btn btn-primary">
                                    <i class="fa fa-search"></i> Buscar
                                </button>
                                <button v-if="selectedAccesorios.length > 0" type="button" @click="eliminarAccesoriosSeleccionados" class="btn btn-danger">
                                    <i class="fa fa-trash"></i> Eliminar ({{ selectedAccesorios.length }})
                                </button>
                            </div>
                            <div class="table-responsive" style="text-align: center;">
                                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th><input type="checkbox" :checked="todosAccesoriosVisiblesSeleccionados" @change="toggleSeleccionAccesoriosVisibles"></th>
                                            <th>Imagen</th>
                                            <th>Accesorio</th>
                                            <th>Código</th>
                                            <th>Fecha Compra</th>
                                            <th>Detalle</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayAccesorioEliminar.length > 0">
                                        <tr v-for="accesorio in arrayAccesorioEliminar" :key="accesorio.id">
                                            <td><input type="checkbox" :value="accesorio.id" v-model="selectedAccesorios"></td>
                                            <td><img class="rounded-circle" :src="'/imagenes/accesorios/' + accesorio.imagen" width="50" height="50"></td>
                                            <td v-text="accesorio.ncategoria"></td>
                                            <td v-text="accesorio.codigo"></td>
                                            <td v-text="accesorio.fecha_compra"></td>
                                            <td>
                                                <div v-if="accesorio.condicion == 1">
                                                    <span class="badge bg-success">Asignado</span><br>
                                                    <span class="badge bg-info" style="color: white;">{{ accesorio.asignado }}</span>
                                                </div>
                                                <span v-else class="badge bg-danger">No Asignado</span>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="6" class="text-center"><i class="fa fa-info-circle"></i> No hay accesorios para eliminar</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-block text-center card-footer">
                                <nav>
                                    <ul class="pagination">
                                        <li class="page-item" v-if="paginationEliminar.current_page > 1">
                                            <a class="page-link" href="#" @click.prevent="cambiarPaginaEliminarAccesorios(paginationEliminar.current_page - 1)">Ant</a>
                                        </li>
                                        <li class="page-item" v-for="page in pagesNumberEliminar" :key="page" :class="[page == paginationEliminar.current_page ? 'active' : '']">
                                            <a class="page-link" href="#" @click.prevent="cambiarPaginaEliminarAccesorios(page)" v-text="page"></a>
                                        </li>
                                        <li class="page-item" v-if="paginationEliminar.current_page < paginationEliminar.last_page">
                                            <a class="page-link" href="#" @click.prevent="cambiarPaginaEliminarAccesorios(paginationEliminar.current_page + 1)">Sig</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="modal-footer" style="place-content: center;">
                            <button type="button" @click="cerrarModalEliminarAccesorios()" class="btn btn-secondary">Cerrar</button>
                        </div>
                    </div>
                </div>
        </div>
        <div ref="modalrep" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 5%;">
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
                                                <th class="mdl-data-table__cell--non-numeric">Imagen</th>
                                                <th>Categoria</th>
                                                <th>Codigo</th>
                                                <th>Fecha Compra</th>
                                                <th>Fecha Garantía</th>
                                                <th>Descripción</th>
                                            </tr>
                                        </thead>
                                        <tbody v-if="arrayAccesorio.length">
                                             <tr v-for="accesorio in arrayAccesorio"  :key="accesorio.id" v-if="accesorio.id == id">
                                                <td><img class = "img-square" :src="'/imagenes/accesorios/' + accesorio.imagen" width="50" height="50"></td>
                                                <td v-text="accesorio.ncategoria"></td>
                                                <td v-text="accesorio.codigo"></td>
                                                <td v-text="accesorio.fecha_compra"></td>                                   
                                                <td v-text="accesorio.fecha_garantia"></td>  
                                                <td v-text="accesorio.descripcion"></td>                                             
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
                                        <button type="button" class="btn btn-primary" @click="asignarAccesorio()">Asignar</button>
                                        <button type="button" class="btn btn-secondary" @click="cerrarModalrep()">Cerrar</button>
                                    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      
      <!--Inicio del modal agregar/actualizar-->
      <div ref="modalprint" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" style="margin-top: 10%;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <i class="zmdi zmdi-washing-machine"></i>
                                <h4 class="modal-title" v-text="tituloModal"></h4>
                                <button type="button" @click="cerrarModalprint()" style="margin: 0;" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="btn-actions-pane-right">
                                    <div class="input-group">                                 
                                        <input type="text" v-model="buscar" @keyup="listarDispositivoPrint(1,buscar)" class="form-control" placeholder="Texto a buscar">
                                        <button type="submit" @click="listarDispositivoPrint(1,buscar)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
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
                                                    <th class="text-center">Accesorio</th>
                                                    <th class="text-center">Descripcción</th>
                                                </tr>
                                            </thead>
                                            <tbody v-if="arrayDispositivoPrint.length">
                                                <tr v-for="dispositivo in arrayDispositivoPrint" :key="dispositivo.id">
                                                    <td class="text-center">
                                                        <input style="width: 20px; height: 20px;"type="checkbox" v-model="selectedDevices" :value="dispositivo" />
                                                    </td>
                                                    <td class="text-center text-muted"><img class="rounded-circle" :src="'/imagenes/accesorios/' + dispositivo.imagen" width="50" height="50" @click="verDispositivo(dispositivo.id)"></td>
                                                    <td class="text-center text-muted" v-text="dispositivo.codigo"></td>
                                                    <td class="text-center text-muted" v-text="dispositivo.ncategoria"></td>
                                                    <td class="text-center text-muted" v-text="dispositivo.descripcion"></td>                                            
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
                             <div class="form-group row">
                              <div class="col-md-12" style="display: flex;">
                                  <div class="col-md-6">
                                    <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Accesorio:  
                                        <select type="text" v-model="activo" class="form-select" placeholder="Ingrese el Accesorio..." :class="{'is-valid': wasValidated && campoValido(activo), 'is-invalid': wasValidated && !campoValido(activo)}">
                                            <option value="" disabled>Seleccione el Accesorio</option>
                                            <option v-for="accesorio in arrayCategoria" :key="accesorio.id" :value="accesorio.id" v-text="accesorio.nombre"></option>
                                        </select>
                                    </legend>                                                              
                              </div>
                              <div class="col-md-6">
                                <legend class="text-condensedLight2">
                                  <i class="zmdi zmdi-border-color"></i> &nbsp; Estado:
                                  <select v-model="idestado" class="form-select">
                                      <option value="0" disabled>Seleccione el Estado</option>
                                      <option v-for="estado in arrayEstado" :key="estado.id" :value="estado.id" v-text="estado.nombre"></option>
                                  </select>
                                </legend>
                              </div>
                            </div>
                          </div>
                          <div class="form-group row">
                              <div class="col-md-12" style="display: flex;">
                                  <div class="col-md-12">
                                    <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Denominación:  
                                        <input type="text" v-model="denominacion" @input="actualizarCodigo()" class="form-control" placeholder="Ingrese la Denominación (ej: Silla, Mesa, Cargador, etc.)" :class="{'is-valid': wasValidated && campoValido(denominacion), 'is-invalid': wasValidated && !campoValido(denominacion)}">
                                    </legend>
                                    <small class="form-text text-muted">Se tomarán las 2 primeras letras de la categoría + 2 primeras letras de la denominación para el código</small>
                                  </div>
                            </div>
                          </div>
                          <div class="form-group row">
                              <div class="col-md-12">
                                <legend class="text-condensedLight2">
                                  <i class="zmdi zmdi-border-color"></i> &nbsp; Codigo:
                                  <div style="position: relative;">
                                    <input
                                      type="text"
                                      :value="codigoCompleto"
                                      class="form-control"
                                      placeholder="Código generado automáticamente" 
                                      style="background-image: none;"
                                      readonly
                                      :class="{
                                        'is-valid': wasValidated && campoValido(codigoCompleto) && !codigoExiste,
                                        'is-invalid': wasValidated && (!campoValido(codigoCompleto) || codigoExiste)
                                      }"
                                    />
                                    <div v-if="validandoCodigo" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
                                      <i class="fa fa-spinner fa-spin" style="color: #007bff;"></i>
                                    </div>
                                    <div v-else-if="codigoExiste" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
                                      <i class="fa fa-times-circle" style="color: #dc3545;"></i>
                                    </div>
                                    <div v-else-if="codigoCompleto && !codigoExiste" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
                                      <i class="fa fa-check-circle" style="color: #28a745;"></i>
                                    </div>
                                  </div>
                                </legend>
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

                            <div class="form-group row">
                                <div class="col-md-12" style="display: flex;">
                              <div class="col-md-6">
                                  <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Fecha Compra:  <input type="date" v-model="fecha_compra" class="form-control" placeholder="Ingrese Fecha de Compra" :class="{'is-valid': wasValidated && campoValido(fecha_compra), 'is-invalid': wasValidated && !campoValido(fecha_compra)}"></legend>
                              </div>
                              <div class="col-md-6">
                                   <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Fecha Garantia:  <input type="date" v-model="fecha_garantia" class="form-control" placeholder="Ingrese Fecha de Garantia"></legend>
                              </div>
                          </div>
                      </div>
                      <div class="form-group row">
                                <div class="col-md-12" style="display: flex;">
                              <div class="col-md-12">
                                  <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Descripcion:  <input type="text" v-model="descripcion" class="form-control" placeholder="Ingrese Descripcion..." :class="{'is-valid': wasValidated && campoValido(descripcion), 'is-invalid': wasValidated && !campoValido(descripcion)}"></legend>
                              </div>
                          </div>
                             </div>
                                <div class="form-group row">
                                    <div class="col-md-12" style="display: flex; flex-direction: column;">
                                    <div class="col-md-4">
                                     <legend class="text-condensedLight2"><i class="zmdi zmdi-border-color"></i> &nbsp; Seleccione la Imagen:</legend>
                                    </div>
                                    <div class="col-md-12">
                                    <input type="file" class="form-control" @change="obtimage" ref="fileInput">
                                    </div>
                                <figure style="text-align: center; margin-top: 2%;">
                                    <img class="rounded-circle"  width="200" height="200" :src="imagenmin" alt="Foto del Accesorio">
                                </figure>
                                </div>
                                </div>  
                        
                          <div v-show="errorArticulo" class="form-group row div-error">
                              <div class="text-center text-error">
                                  <div v-for="error in errorMostrarMsjArticulo" :key="error" v-text="error">

                                  </div>
                              </div>
                          </div>

                      </form>
                  </div>
                    </div>
                </div>
                <div class="modal-footer" style="place-content: center;">
                      <button type="button" class="btn btn-secondary" @click="cerrarModal()">Cerrar</button>
                      <button type="button" v-if="tipoAccion==1" class="btn btn-primary" @click="registrarAccesorio()">Guardar</button>
                      <button type="button" v-if="tipoAccion==2" class="btn btn-primary" @click="actualizarAccesorio()">Actualizar</button>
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

import moment from 'moment';
export default {

  data (){
      return {
        loadingPdf: false,
        wasValidated: false,
        codigoExiste: false,
        validandoCodigo: false,
        editandoId: null,
        editando: false,
        codigoOriginal: '',
        articulo_id: null,
        todosLosCodigos: [],
        id:'', 
        codigoQR: null,
        activo : '',
        idpersona : null,
        idestado: 0,
        denominacion: '',
        codigo : '',
        descripcion : '',
        fecha_compra : '',
        fecha_garantia : '',
        imagenmin:'',
        imagen:'',
        arrayAccesorio : [],
        arrayAccesorioEliminar: [],
        selectedAccesorios: [],
        arrayPersona : [],
        arrayEstado : [],
        arrayDispositivoPrint : [],
        selectedDevices: [],
        listado: 1,
        modal : null,          
        modalrep : null,          
        modalprint : null,
        modalrep:0,
        tituloModal : '',
        tipoAccion : 0,
        errorArticulo : 0,
        errorMostrarMsjArticulo : [],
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
        offset : 3,         
        buscar : '',  
        buscarEliminar : '',
        condicion : '',      
        condicionEliminar : '',      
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
      todosAccesoriosVisiblesSeleccionados() {
          return this.arrayAccesorioEliminar.length > 0 && this.arrayAccesorioEliminar.every(accesorio =>
              this.selectedAccesorios.includes(accesorio.id)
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
          
          // Si estamos editando, verificar si la base del código no ha cambiado
          if (this.editando && this.codigoOriginal) {
              // Extraer la base del código original (CAT-DEN)
              const partesOriginal = this.codigoOriginal.split('-');
              if (partesOriginal.length >= 2) {
                  const baseOriginal = `${partesOriginal[0]}-${partesOriginal[1]}`;
                  
                  // Si la base no ha cambiado, mantener el código original
                  if (base === baseOriginal) {
                      // Verificar si el código original sigue siendo único
                      const codigoOriginalExiste = this.arrayAccesorio.some(a => 
                          a.id !== this.articulo_id && a.codigo === this.codigoOriginal
                      );
                      
                      // Si el código original es único, lo mantenemos
                      if (!codigoOriginalExiste) {
                          return this.codigoOriginal;
                      }
                  }
              }
          }
          
          // Obtener los 2 primeros dígitos de la hora actual
          const ahora = new Date();
          const horas = String(ahora.getHours()).padStart(2, '0');
          const horaCode = horas.substring(0, 2);
          
          // Excluye el accesorio actual (si se está editando) para no contarlo como usado
          const otrosAccesorios = this.editando 
              ? this.arrayAccesorio.filter(a => a.id !== this.articulo_id)
              : this.arrayAccesorio;

          // Filtra los accesorios con el mismo código base (CAT-DEN)
          // Solo buscar códigos que tengan el formato correcto: CAT-DEN-##-HH
          let usados = otrosAccesorios.filter(a => {
              if (!a.codigo || !a.codigo.startsWith(base + '-')) return false;
              // Verificar que tenga el formato correcto (al menos 4 partes: CAT-DEN-##-HH)
              const partes = a.codigo.split('-');
              return partes.length >= 4;
          });
          
          // Si tenemos todos los códigos cargados, usarlos para verificar duplicados
          if (this.todosLosCodigos.length > 0) {
              const codigosBD = this.todosLosCodigos.filter(codigo => {
                  if (!codigo.startsWith(base + '-')) return false;
                  if (this.editando && codigo === this.codigoOriginal) return false;
                  // Verificar formato correcto
                  const partes = codigo.split('-');
                  return partes.length >= 4;
              });
              // Combinar con los códigos de la página actual
              const codigosCombinados = [...new Set([...usados.map(a => a.codigo), ...codigosBD])];
              usados = codigosCombinados.map(codigo => ({ codigo }));
          }
          
          // Buscar el siguiente número disponible
          let siguiente = 1;
          if (usados.length > 0) {
              const numeros = usados.map(a => {
                  // Formato esperado: CAT-DEN-##-HH
                  const partes = a.codigo.split('-');
                  if (partes.length >= 3) {
                      const num = parseInt(partes[2], 10);
                      // Solo considerar números válidos
                      if (!isNaN(num) && num > 0) {
                          return num;
                      }
                  }
                  return null;
              }).filter(n => n !== null);
              
              // Encontrar el siguiente número disponible
              while (numeros.includes(siguiente)) {
                  siguiente++;
              }
          }
          
          // Formato: CAT-DEN-##-HH
          // Ejemplo: AD-SI-01-16
          const codigoFinal = `${base}-${String(siguiente).padStart(2, '0')}-${horaCode}`;
          
          return codigoFinal;
      }
  },
  watch: {
            activo(newVal) {
                this.actualizarCodigo();
            },
            denominacion(newVal) {
                this.actualizarCodigo();
            },
            codigoCompleto: {
                handler: function(newVal) {
                    // Validar código en tiempo real (sin actualizar this.codigo para evitar bucle infinito)
                    if (newVal && newVal.length > 0) {
                        this.verificarCodigoExistente(newVal);
                    }
                },
                debounce: 500
            },
            codigo: 'generarCodigoQR',
            fecha_compra: 'generarCodigoQR',
            fecha_garantia: 'generarCodigoQR',
            ncategoria: 'generarCodigoQR',
            arrayAccesorio: {
                deep: true,
                handler: function () {
                    // Cuando el array cambie, actualizar los códigos QR
                    this.arrayAccesorio.forEach((accesorio) => {
                    const textoCodificado = encodeURIComponent(
                        `Codigo=${accesorio.codigo} - Accesorio=${accesorio.ncategoria ? accesorio.ncategoria : 'Accesorio'} - Fecha Compra=${accesorio.fecha_compra} - Fecha Garantia=${accesorio.fecha_garantia ? accesorio.fecha_garantia : 'Sin Garantia'}`
                    );
                    accesorio.codigoQR = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${textoCodificado}`;
                    });
                },
            }
        },
  methods : {
    abrirModalEliminarAccesorios() {
        const modalEliminar = this.$refs.modalEliminarAccesorios;
        document.body.appendChild(modalEliminar);
        modalEliminar.classList.add('mostrar');
        this.buscarEliminar = this.buscar;
        this.condicionEliminar = this.condicion;
        this.listarAccesoriosEliminar(1);
    },
    cerrarModalEliminarAccesorios() {
        const modalEliminar = this.$refs.modalEliminarAccesorios;
        modalEliminar.classList.remove('mostrar');
        this.arrayAccesorioEliminar = [];
        this.selectedAccesorios = [];
    },
    listarAccesoriosEliminar(page) {
        let url = '/accesorio?page=' + page + '&buscar=' + this.buscarEliminar + '&condicion=' + this.condicionEliminar;
        axios.get(url).then((response) => {
            let respuesta = response.data;
            this.arrayAccesorioEliminar = respuesta.accesorios.data;
            this.paginationEliminar = respuesta.pagination;
            this.selectedAccesorios = [];
        }).catch((error) => {
            console.log(error);
        });
    },
    cambiarPaginaEliminarAccesorios(page) {
        this.paginationEliminar.current_page = page;
        this.listarAccesoriosEliminar(page);
    },
    toggleSeleccionAccesoriosVisibles() {
        const idsVisibles = this.arrayAccesorioEliminar.map(accesorio => accesorio.id);

        if (this.todosAccesoriosVisiblesSeleccionados) {
            this.selectedAccesorios = this.selectedAccesorios.filter(id => !idsVisibles.includes(id));
            return;
        }

        idsVisibles.forEach(id => {
            if (!this.selectedAccesorios.includes(id)) {
                this.selectedAccesorios.push(id);
            }
        });
    },
    eliminarAccesoriosSeleccionados() {
        if (this.selectedAccesorios.length === 0) {
            return;
        }

        Swal.fire({
            title: '¿Eliminar accesorios seleccionados?',
            text: 'Se eliminarán los registros y sus imágenes de la carpeta.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (!result.isConfirmed) return;

            axios.delete('/accesorio/eliminar-multiple', {
                data: { ids: this.selectedAccesorios }
            }).then((response) => {
                this.selectedAccesorios = [];
                this.listarAccesorio(this.pagination.current_page, this.buscar, this.condicion);
                this.listarAccesoriosEliminar(this.paginationEliminar.current_page || 1);
                Swal.fire('Eliminado', response.data.message || 'Accesorios eliminados correctamente.', 'success');
            }).catch((error) => {
                let mensaje = 'No se pudieron eliminar los accesorios.';
                if (error.response && error.response.data && error.response.data.message) {
                    mensaje = error.response.data.message;
                }
                Swal.fire('Error', mensaje, 'error');
            });
        });
    },
    actualizarCodigo() {
            // Obtener las primeras dos letras de la categoría
            const categoriaSeleccionada = this.arrayCategoria.find(c => c.id === this.activo);
            const categoriaCode = categoriaSeleccionada ? categoriaSeleccionada.nombre.slice(0, 2).toUpperCase() : '';
            
            // Obtener las primeras dos letras de la denominación
            const denominacionCode = (this.denominacion && this.denominacion.slice(0, 2).toUpperCase()) || '';
            
            if (!categoriaCode || !denominacionCode) {
                this.codigo = '';
                return;
            }
            
            // Generar solo la base del código (CAT-DEN)
            // El número secuencial y hora se agregarán en codigoCompleto
            this.codigo = `${categoriaCode}-${denominacionCode}`;
        },
        cargarTodosLosCodigos() {
            let me = this;
            axios.get('/accesorio/todos-los-codigos').then(function (response) {
                me.todosLosCodigos = response.data.codigos || [];
                console.log('Códigos cargados:', me.todosLosCodigos);
            }).catch(function (error) {
                console.log('Error al cargar códigos:', error);
                me.todosLosCodigos = [];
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
                    let qrData = `Codigo: ${dispositivo.codigo} - Accesorio: ${dispositivo.ncategoria} - Fecha Compra: ${dispositivo.fecha_compra}`;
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
                    printContent += ".codigo { font-size: 15px; font-weight: bold; text-align: center; margin-top: 4mm; padding: 1mm; transform: rotate(90deg); transform-origin: center center; word-break: break-word; white-space: pre-wrap; max-width: 29mm; }"; // Código con ajuste automático
                    printContent += ".qrimg { width: 22mm; height: 22mm; text-align: center; transform: rotate(90deg); transform-origin: center center;}"; // QR ajustado
                    printContent += ".imagen { width: 18mm; height: 15mm; text-align: center; margin-bottom: 3mm; transform: rotate(90deg); transform-origin: center center; }"; // Logo ajustado
                    printContent += "</style></head><body>";

                    // Crear el HTML de la etiqueta con las imágenes cargadas
                    imagenesCargadas.forEach(imagen => {
                        let codigoConSaltos = imagen.codigo.replace(/(.{7})/g, "$1<br>"); // Agregar salto de línea cada 10 caracteres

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
            openModalPrint() {
                const modalprint = this.$refs.modalprint;
                document.body.appendChild(modalprint);  // Moverlo al body
                modalprint.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                },
            cerrarModalprint(){                
                const modalprint = this.$refs.modalprint;
                this.selectedDevices = [];
                modalprint.classList.remove('mostrar');
                this.tituloModal='';                
                this.listarDispositivoPrint(this.page,this.buscar);
            },
    openModal() {
                const modal = this.$refs.modal;
                document.body.appendChild(modal);  // Moverlo al body
                modal.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                }, 
            openModalrep() {
                const modalrep = this.$refs.modalrep;
                document.body.appendChild(modalrep);  // Moverlo al body
                modalrep.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                },
    GenerarPdf(buscar, condicion) {
        this.loadingPdf = true;
        this.$nextTick(() => {
            const modal = this.$refs.modalLoading;
            if (modal) {
                document.body.appendChild(modal);
                modal.classList.add('mostrar');
            }
        });
            const url = `/accesorio/pdf?buscar=${buscar}&condicion=${condicion}`;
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
    generarCodigoQR() {
                const textoCodificado = encodeURIComponent(`Codigo=${this.codigo} - Accesorio=${this.ncategoria} - Fecha Compra=${this.fecha_compra}`);
                this.codigoQR = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${textoCodificado}`;
                },
    abrirCodigoQR(codigoQRUrl) {
                    if (codigoQRUrl) {
                        // Abre el código QR en una nueva ventana o pestaña
                        window.open(codigoQRUrl, '_blank');
                    }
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
      listarDispositivoPrint(page,buscar){
                let me=this;
                var url= '/accesorio/print?page=' + page + '&buscar='+ buscar;
                axios.get(url).then(function (response) {
                    var respuesta= response.data;
                    me.arrayDispositivoPrint = respuesta.accesorios.data;
                    me.pagination= respuesta.pagination;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
      listarAccesorio(page,buscar,condicion){
          let me=this;
          var url= '/accesorio?page=' + page + '&buscar='+ buscar + '&condicion='+ condicion ;
          axios.get(url).then(function (response) {
              var respuesta= response.data;
              me.arrayAccesorio = respuesta.accesorios.data;
              me.pagination= respuesta.pagination;
              me.selectedAccesorios = [];
          })
          .catch(function (error) {
              console.log(error);
          });
      },
     
      selectCategoria(){
          let me=this;
          var url= '/categoria/selectCategoria2';
          axios.get(url).then(function (response) {
              //console.log(response);
              var respuesta= response.data;
              me.arrayCategoria = respuesta.categorias;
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
      cambiarPagina(page,buscar,condicion){
          let me = this;
          //Actualiza la página actual
          me.pagination.current_page = page;
          //Envia la petición para visualizar la data de esa página
          me.listarAccesorio(page,buscar,condicion);
      },
      registrarAccesorio(){ 
        this.wasValidated = true;
         // Validar campos requeridos
         if (!this.campoValido(this.activo) || 
                    !this.campoValido(this.denominacion) ||
                    !this.campoValido(this.codigoCompleto) || 
                    !this.campoValido(this.fecha_compra) || 
                    !this.campoValido(this.descripcion)) {
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos Requeridos',
                        text: 'Por favor complete todos los campos obligatorios',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                
        // Validar si el código ya existe
        if (this.codigoExiste) {
            Swal.fire({
                icon: 'error',
                title: 'Código Duplicado',
                text: 'El código del accesorio ya existe en el sistema. Por favor ingrese un código diferente.',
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
                    text: "Estás Seguro de Registrar esta Accesorio?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
          let me = this;
          let formData = new FormData();
          formData.append('activo', this.activo);
          formData.append('idestado', this.idestado);
          formData.append('codigo', this.codigoCompleto || this.codigo);
          formData.append('denominacion', this.denominacion);
          formData.append('descripcion', this.descripcion);
          formData.append('fecha_compra', this.fecha_compra);
          
          formData.append('fecha_garantia', this.fecha_garantia);
          formData.append('imagen', this.imagen);

          axios.post('/accesorio/registrar',formData).then(function (response) {
              me.cerrarModal();
              me.listarAccesorio(1,'','codigo');
              me.cerrarModalrep();
           Swal.fire(
                  'Registrado!',
                  'El Accesorio se ha sido registrado con éxito.',
                  'success'
                  )
              }).catch(function (error) {
                  console.log(error);
                  // Manejar error de código duplicado
                  if (error.response && error.response.status === 422) {
                      Swal.fire({
                          icon: 'error',
                          title: 'Código Duplicado',
                          text: error.response.data.message || 'El código del accesorio ya existe en el sistema.',
                          confirmButtonText: 'Entendido'
                      });
                  } else {
                      Swal.fire({
                          icon: 'error',
                          title: 'Error',
                          text: 'Ha ocurrido un error al registrar el accesorio.',
                          confirmButtonText: 'Entendido'
                      });
                  }
              });
              
              
          } else if (
              // Read more about handling dismissals
              result.dismiss === swal.DismissReason.cancel
          ) {
              
          }
          }) 
      },
      asignarAccesorio(){
        const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Registrar!',
                    text: "Estás Seguro de Asignar este Accesorio?",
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

                axios.post('/accesorio/asignar',formData).then(function (response) {
                    me.cerrarModalrep();
             Swal.fire(
                        'Asignado!',
                        'El Accesorio ha sido asignado con éxito.',
                        'success'
                        )
                    }).catch(function (error) {
                        console.log(error);
                    });
                    
                    
                } else if (
                    // Read more about handling dismissals
                    result.dismiss === swal.DismissReason.cancel
                ) {
                    
                }
                }) 
            },
            campoValido(valor) {
                if (typeof valor === 'number') return valor > 0;
                return valor && valor.toString().trim().length > 0;
            },
      actualizarAccesorio(){
        this.wasValidated = true;
                
                // Validar campos requeridos
                if (!this.campoValido(this.activo) || 
                    !this.campoValido(this.denominacion) ||
                    !this.campoValido(this.codigoCompleto) || 
                    !this.campoValido(this.fecha_compra) || 
                    !this.campoValido(this.descripcion)) {
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campos Requeridos',
                        text: 'Por favor complete todos los campos obligatorios',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                
        // Validar si el código ya existe (excluyendo el registro actual)
        if (this.codigoExiste) {
            Swal.fire({
                icon: 'error',
                title: 'Código Duplicado',
                text: 'El código del accesorio ya existe en el sistema. Por favor ingrese un código diferente.',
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
                    text: "Estás Seguro de Actualizar este Accesorio?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
          let me = this;
          let formData = new FormData();
          formData.append('id', this.editandoId);
          formData.append('activo', this.activo);
          formData.append('idestado', this.idestado);
          formData.append('fecha_compra', this.fecha_compra);
          formData.append('fecha_garantia', this.fecha_garantia);
          formData.append('codigo', this.codigoCompleto || this.codigo);
          formData.append('denominacion', this.denominacion);
          formData.append('descripcion', this.descripcion);
          formData.append('imagen', this.imagen);

          axios.post('/accesorio/actualizar',formData).then(function (response) {
              me.cerrarModal();
              me.listarAccesorio(pagination.current_page,'','codigo');
       Swal.fire(
                  'Actualizado!',
                  'El Accesorio ha sido actualizado con éxito.',
                  'success'
                  )
              }).catch(function (error) {
                  console.log(error);
                  // Manejar error de código duplicado
                  if (error.response && error.response.status === 422) {
                      Swal.fire({
                          icon: 'error',
                          title: 'Código Duplicado',
                          text: error.response.data.message || 'El código del accesorio ya existe en el sistema.',
                          confirmButtonText: 'Entendido'
                      });
                  } else {
                      Swal.fire({
                          icon: 'error',
                          title: 'Error',
                          text: 'Ha ocurrido un error al actualizar el accesorio.',
                          confirmButtonText: 'Entendido'
                      });
                  }
              });
              
              
          } else if (
              // Read more about handling dismissals
              result.dismiss === swal.DismissReason.cancel
          ) {
              
          }
          }) 
      },     
      cerrarModal(){          
            const modal = this.$refs.modal;
            modal.classList.remove('mostrar');
          this.tituloModal='';
          this.activo= '';
          this.idestado=0;
          this.denominacion='';
          this.codigo = '';
          this.codigoOriginal = '';
          this.fecha_compra = '';
          this.fecha_garantia = '';
          this.descripcion = '';
          this.imagen = '';
          this.imagenmin = '/imagenes/accesorios/producto.png';
          this.errorArticulo=0;          
          this.wasValidated = false;
          this.codigoExiste = false;
          this.validandoCodigo = false;
          this.editandoId = null;
          this.editando = false;
          this.articulo_id = null;
          this.errorMostrarMsjArticulo = [];
          if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
          this.listarAccesorio(this.pagination.current_page,this.buscar,this.condicion);  
      },
        cerrarModalrep(){                
        const modalrep = this.$refs.modalrep;
        modalrep.classList.remove('mostrar');
        this.tituloModal='';            
        this.listarAccesorio(this.pagination.current_page,this.buscar,this.condicion);    
        },
      modalAsignar(modelo, accion, data = []){
                switch(modelo){
                    case "accesorio":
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
                                this.activo = '';
                                this.codigo = '';
                                this.descripcion = '';
                                this.fecha_compra = '';
                                this.fecha_garantia = '';
                                this.imagen = '';
                                this.imagenmin = '/imagenes/accesorios/producto.png';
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
              case "accesorio":
              {                        
              this.selectCategoria();
              this.selectEstado();
                  switch(accion){
                      case 'registrar':
                      {
                        this.openModal(); 
                          this.tituloModal = 'Registrar Accesorio';
                          this.codigo=''; 
                          this.activo='';
                          this.idestado=0;
                          this.denominacion='';
                          this.imagen = '';
                          this.imagenmin = '/imagenes/accesorios/producto.png';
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
                          //console.log(data);
                          this.editando = true;
                          this.openModal(); 
                          this.tituloModal='Actualizar Accesorio';
                          this.tipoAccion=2;
                          
                          // Cargar todos los códigos de la BD para verificar duplicados
                          this.cargarTodosLosCodigos();
                          
                          // Asignar todos los datos, incluido el 'articulo_id', antes de manipular el código
                          this.articulo_id = data['id'];
                          this.editandoId = data['id'];
                          this.activo=data['idcategoria'];
                          this.idestado=data['idestado'] || 0;
                          this.denominacion=data['denominacion'] || '';
                          this.fecha_compra=data['fecha_compra'];
                          this.fecha_garantia=data['fecha_garantia'];
                          this.descripcion= data['descripcion'];
                          this.imagen= data['imagen'];
                          this.imagenmin= data['imagen'] ? '/imagenes/accesorios/' + data['imagen'] : '/imagenes/accesorios/producto.png';
                          this.exp= '1';
                          
                          // Preservar el código original para que codigoCompleto pueda validarlo
                          this.codigoOriginal = data['codigo'];
                          
                          break;
                      }
                  }
              }
          }
      },
      verificarCodigoExistente(codigo) {
             if (!codigo || codigo.trim().length === 0) {
                 this.codigoExiste = false;
                 this.validandoCodigo = false;
                 this.errorArticulo = 0;
                 this.errorMostrarMsjArticulo = [];
                 return;
             }
             
             this.validandoCodigo = true;
             
             // Preparar datos para la verificación
             let datos = { codigo: codigo };
             if (this.editandoId) {
                 datos.exclude_id = this.editandoId;
             }
             
             // Implementa la lógica para verificar si el código ya existe en la base de datos
             // Puedes hacer una solicitud a tu servidor para verificar el código
             // Aquí se asume que el servidor tiene una ruta para verificar el código
             axios.post('/accesorio/verificar-codigo', datos)
                 .then(response => {
                     this.validandoCodigo = false;
                     if (response.data.existe) {
                         this.codigoExiste = true;
                         this.errorArticulo = 1;
                         this.errorMostrarMsjArticulo = ['El código del accesorio ya existe en el sistema.'];
                     } else {
                         this.codigoExiste = false;
                         this.errorArticulo = 0;
                         this.errorMostrarMsjArticulo = [];
                     }
                 })
                 .catch(error => {
                     console.error('Error al verificar el código:', error);
                     this.validandoCodigo = false;
                     this.codigoExiste = false;
                     this.errorArticulo = 0;
                     this.errorMostrarMsjArticulo = [];
                 });
         },
  },
  mounted() {
      this.listarAccesorio(1,this.buscar,this.condicion);
      this.listarDispositivoPrint(1,this.buscar);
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
