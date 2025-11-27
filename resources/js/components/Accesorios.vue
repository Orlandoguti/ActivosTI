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
          <div class="d-block text-center card-footer">          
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
                                  <i class="zmdi zmdi-border-color"></i> &nbsp; Codigo:
                                  <div style="position: relative;">
                                    <input
                                      type="text"
                                      v-model="codigo"
                                      class="form-control"
                                      placeholder="Ingrese Codigo de Accesorio - 0001" style="background-image: none;"
                                      :class="{
                                        'is-valid': wasValidated && campoValido(codigo) && !codigoExiste,
                                        'is-invalid': wasValidated && (!campoValido(codigo) || codigoExiste)
                                      }"
                                    />
                                    <div v-if="validandoCodigo" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
                                      <i class="fa fa-spinner fa-spin" style="color: #007bff;"></i>
                                    </div>
                                    <div v-else-if="codigoExiste" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
                                      <i class="fa fa-times-circle" style="color: #dc3545;"></i>
                                    </div>
                                    <div v-else-if="codigo && !codigoExiste" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);">
                                      <i class="fa fa-check-circle" style="color: #28a745;"></i>
                                    </div>
                                  </div>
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
          id:'', 
          codigoQR: null,
          activo : '',
          idpersona : null,          
          codigo : '',
          descripcion : '',
          fecha_compra : '',
          fecha_garantia : '',
          imagenmin:'',
          imagen:'',
          arrayAccesorio : [],
          arrayPersona : [],          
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
          arrayCategoria :[],
          offset : 3,         
          buscar : '',  
          condicion : '',      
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

      }
  },
  watch: {
            codigo: 'generarCodigoQR',
            fecha_compra: 'generarCodigoQR',
            fecha_garantia: 'generarCodigoQR',
            ncategoria: 'generarCodigoQR',
            arrayAccesorio: {
                deep: true, // Observar cambios profundos en el array
                handler: function () {
                    // Cuando el array cambie, actualizar los códigos QR
                    this.arrayAccesorio.forEach((accesorio) => {
                    const textoCodificado = encodeURIComponent(
                        `Codigo=${accesorio.codigo} - Accesorio=${accesorio.ncategoria ? accesorio.ncategoria : 'Accesorio'} - Fecha Compra=${accesorio.fecha_compra} - Fecha Garantia=${accesorio.fecha_garantia ? accesorio.fecha_garantia : 'Sin Garantia'}`
                    );
                    accesorio.codigoQR = `https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=${textoCodificado}`;
                    });
                },
            },
            // Watcher para validar código en tiempo real
            codigo: {
                handler: function(newVal) {
                    if (newVal && newVal.length > 0) {
                        this.verificarCodigoExistente(newVal);
                    }
                },
                debounce: 500 // Esperar 500ms después de que el usuario deje de escribir
            }
        },
  methods : {
    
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
                    !this.campoValido(this.codigo) || 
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
          formData.append('codigo', this.codigo);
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
                    !this.campoValido(this.codigo) || 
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
          formData.append('fecha_compra', this.fecha_compra);
          formData.append('fecha_garantia', this.fecha_garantia);
          formData.append('codigo', this.codigo);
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
          this.codigo = '';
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
                  switch(accion){
                      case 'registrar':
                      {
                        this.openModal(); 
                          this.tituloModal = 'Registrar Accesorio';
                          this.codigo=''; 
                          this.activo='';                          
                          this.imagen = '';
                          this.imagenmin = '/imagenes/accesorios/producto.png';
                          this.exp ='0';
                          this.tipoAccion = 1;
                          break;
                      }
                      case 'actualizar':
                      {
                          //console.log(data);
                          this.openModal(); 
                          this.tituloModal='Actualizar Accesorio';
                          this.tipoAccion=2;
                          this.editandoId = data['id'];
                          this.activo=data['idcategoria'];
                          this.fecha_compra=data['fecha_compra'];
                          this.fecha_garantia=data['fecha_garantia'];
                          this.codigo=data['codigo'];
                          this.descripcion= data['descripcion'];
                          this.imagen= data['imagen'];
                          this.imagenmin= data['imagen'] ? '/imagenes/accesorios/' + data['imagen'] : '/imagenes/accesorios/producto.png';
                          this.exp= '1';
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
