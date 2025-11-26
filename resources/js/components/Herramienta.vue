<template>
            <main class="main">        
            <section class="full-width header-well">
                    <div class="full-width header-well-icon">
                       <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
                    </div>
                    <div class="full-width header-well-text" style="text-align: center;">
                        <p class="text-GT Eesti Pro Display Bold">
                            HERRAMIENTAS UNIFRANZ
                        </p>
                    </div>
            </section>
            <div class="container-fluid">
                <div v-if="listado==1" class="row">
                    <div class="col-md-12">
                        <div class="main-card mb-3 card">
                    <div class="card-header">Herramientas Tecnologicas                        
                        <div class="btn-actions-pane-right">
                                        <div class="input-group">
                        <button type="button" @click="listado = 2" class="btn btn-primary float-right">
                            <i class="icon-plus"></i>&nbsp; Asignar Herramientas
                        </button>
                    </div>
                </div>
                </div>
                <div class="card-body">
                    <div class="form-group row" style="justify-content: right;">
                        <div class="col-md-6">
                            <div class="btn-actions-pane-right">
                                <div class="input-group">
                                <input type="text" v-model="buscar" @keyup="listarHerramienta(1,buscar)" class="form-control" placeholder="Texto a buscar">
                                <button type="submit" @click="listarHerramienta(1,buscar)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                                <button type="submit" @click="pdfHerramienta(id,buscar)" class="btn btn-danger"><i class="fa fa-file-pdf"></i></button>
                            </div>
                        </div>
                        </div>
                    </div>                    
                </div>
                <div style="border-top: 1px rgba(26, 54, 126, 0.125) solid;" class="card-body">
                    <div style="text-align: center;" class="table-responsive">
                        <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Usuario Nombre</th>
                                    <th>Accesos</th>
                                    <th>Links</th>
                                    <th class="text-center">Opciones</th>
                                </tr>
                            </thead>
                            <tbody v-if="arrayHerramienta.length > 0">
                                <tr v-for="herramienta in arrayHerramienta" :key="herramienta.nombre">
                                    <td v-text="herramienta.nombre"></td>
                                    <td v-html="herramienta.sistema"></td>
                                    <td>
                                        <!-- Genera enlaces <a> con la clase CSS para subrayar -->
                                        <span v-for="(link, index) in herramienta.link.split('\n')" :key="index">
                                            <a :href="link" target="_blank" class="link-subrayado">{{ link }}</a>
                                            <br>
                                        </span>
                                    </td>
                                    <td class="text-center text-muted"> 
                                        <button type="button" @click="abrirModal('ver','registro',herramienta)" class="btn btn-primary btn-sm">
                                        <i class="fa fa-eye"></i>
                                        </button>
                                      <button type="button" @click="pdfHerramienta(herramienta.id,buscar)" class="btn btn-danger btn-sm">
                                        <i class="fa fa-file-pdf"></i>
                                      </button> &nbsp;
                                    </td>
                                </tr>
                            </tbody>
                            <tbody v-else>
                                <tr>
                                    <td colspan="4" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay herramientas registradas</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>                    
                <div class="d-block text-center card-footer">
                    <nav style="display: flex;justify-content: center;">
                        <ul class="pagination">
                            <li class="page-item" v-if="pagination.current_page > 1">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1,buscar)">Ant</a>
                            </li>
                            <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(page,buscar)" v-text="page"></a>
                            </li>
                            <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1,buscar)">Sig</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                    </div>
            </div>
        </div>
    </div>

                <div v-if="listado==2" class="card">
                    <div class="card-header"> Herramientas Tecnologicas                        
                        <div class="btn-actions-pane-right">
                            <div class="input-group">
                        <button type="button" @click="listado = 1" class="btn btn-secondary float-right">
                            <i class="icon-eye"></i>&nbsp; Ver Registros Herramientas
                        </button>
                    </div>
                </div>
                    </div>
                    
                 <div class="row">
                    <div class="card-body">
                        <div class="form-group row border" style="padding: 2%;">
                            <div class="col-md-6">                               
                                    <label>Nombre de la Persona:</label>
                                     <select class="form-select col-md-12" v-model="idpersona">
                                            <option value="0" disabled>Seleccione el Usuario... </option>
                                            <option v-for="personas in arrayPersona" :key="personas.id" :value="personas.id" v-text="personas.nombre"></option>
                                    </select>                                
                            </div> 
                            <div class="col-md-6">                               
                               <label>Nombre del Sistema:</label>
                                <select class="form-select col-md-12" v-model="idsistema">
                                       <option value="0" disabled>Seleccione el Sistema.. </option>
                                       <option v-for="sistemas in arraySistema" :key="sistemas.id" :value="sistemas.id" v-text="sistemas.nombre"></option>
                               </select>
                           
                       </div>                           
                        </div>                        
                         <div class="form-group row border" style="padding: 2%;"> 
                            <div class="col-md-4">
                                <label>Link del Sistema:</label>
                                <input type="text" value="0" class="form-control" v-model="lsistema" placeholder="Link Sistema" disabled>
                                
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Usuario del Sistema:</label>
                                    <input type="text" value="0" class="form-control" v-model="usistema" placeholder="Ingrese Usuario">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Contraseña del sistema:</label>
                                    <input type="text" value="0" class="form-control" v-model="csistema" placeholder="Ingrese Contraseña">
                                </div>
                            </div>
                            <div class="col-md-12" style="display:flex; justify-content:center;" >
                            <div class="col-md-2">
                                <div class="form-group">
                                    <button @click="agregarDetalle()" class="btn btn-success form-control btnagregar"><i class="fa fa-plus"></i></button>
                                </div>
                            </div>
                         </div>
                         <div class="table-responsive" style="text-align: center;">
                            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>                            
                                            <th>Nombre del Sistema</th>
                                            <th>Link de acceso </th>
                                            <th>Usuario del Sistema</th>                                            
                                            <th>Contraseña del Sistema</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayDetalle.length > 0">
                                        <tr v-for="(detalle,index) in arrayDetalle" :key="detalle.id">
                                           <td  v-text="detalle.nombreSistema"></td>
                                            <td v-text="detalle.lsistema"></td>
                                            <td v-text="detalle.usistema"></td>
                                            <td v-text="detalle.csistema"></td>                                            
                                            <td>
                                                <button @click="eliminarHerramientas(index)" type="button" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-close"></i>
                                                </button>
                                            </td> 
                                        </tr>
                                    </tbody>  
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="6">
                                                <i class="fa fa-info-circle"></i> No hay herramientas tecnologicas agregadas
                                            </td>
                                        </tr>
                                    </tbody>                                  
                                </table>
                            </div>
                        </div>
                        <div class="form-group row" style="justify-self: center; margin-top: 1%;">
                            <div class="col-md-12">                                
                                <button type="button" class="btn btn-primary float-center" @click="registrarPedido()">Asignar Herramientas</button>
                            </div>
                        </div>
                    </div>
                </div>
                    <!-- Fin Detalle-->
                </div>

                <div ref="modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 10%;">
                    <div class="modal-content">
                      <div class="modal-header">
                            <i class="zmdi zmdi-washing-machine"></i>
                            <h4 class="modal-title" v-text="tituloModal"></h4>
                            <button type="button" @click="cerrarModal()" style="margin: 0;" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                            <div class="modal-body">                                
                                <div style=" text-align: center;">
                                    <div class="mdl-cell mdl-cell--4-col-phone mdl-cell--8-col-tablet mdl-cell--12-col-desktop">
                                        <div class="form-group row border">
                                            <div class="table-responsive col-md-12">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Nombre del Usuario</th>                                                           
                                                        </tr>
                                                    </thead>
                                                    <tbody v-if="arrayHerramientausuario.length > 0">
                                                         <tr v-for="herramientausuario in arrayHerramientausuario"  :key="herramientausuario.id" v-if="herramientausuario.id == id">                                                               
                                                            <td v-text="herramientausuario.nombre"></td>                                                                                                   
                                                        </tr>
                                                    </tbody>                                
                                                </table>
                                            </div>
                                                <div class="table-responsive col-md-12">
                                                    <table class="table">
                                                        <thead>
                                                            <tr>
                                                                <th>Sistema</th>
                                                                <th>Link</th>
                                                                <th>Usuario</th>
                                                                <th>Contraseña</th>
                                                                <th>Opciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody v-if="arrayHerramientaVer.length > 0">
                                                             <tr v-for="(herramientaver, idx) in arrayHerramientaVer" :key="herramientaver.id + '-' + idx" v-if="herramientaver.id == id">                                                               
                                                                <td v-text="herramientaver.sistema"></td>
                                                                <td>
                                                                    <span v-for="(link, index) in herramientaver.link.split('\n')" :key="index">
                                                                        <a :href="link" target="_blank" class="link-subrayado">{{ link }}</a>
                                                                        <br>
                                                                    </span>
                                                                </td>
                                                                <td v-text="herramientaver.usuario"></td>                                   
                                                                <td v-text="herramientaver.contraseña"></td>     
                                                                <td>
                                                                  <button @click="editarHerramientaUsuario(herramientaver)" type="button" class="btn btn-warning btn-sm" title="Editar Usuario/Contraseña">
                                                                    <i class="fa fa-edit"></i>
                                                                  </button>
                                                                  <button @click="eliminarHerramientaUsuario(herramientaver)" type="button" class="btn btn-danger btn-sm" title="Eliminar Registro">
                                                                    <i class="fa fa-trash"></i>
                                                                  </button>
                                                                </td>
                                                            </tr>
                                                        </tbody> 
                                                        <tbody v-else>
                                                            <tr>
                                                                <td colspan="4" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay herramientas registradas</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                            <div class="modal-footer" style="place-content: center;">
                                <button type="button" class="btn btn-secondary" @click="cerrarModal()">Cerrar</button>                               
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- Fin ejemplo de tabla Listado -->
            </div>
            <div ref="modalLoading" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" v-show="loadingPdf">
                <div class="modal-dialog modal-dialog-centered" style="display:flex;align-items:center;justify-content:center; box-shadow: none; border: none;">
                    <div class="modal-content" style="background:transparent !important;box-shadow:none !important;border:none !important;display:flex;align-items:center;justify-content:center;">
                        <div class="spinner-circulo"></div>
                        <div style="color:white;font-size:22px;font-weight:bold;margin-left:30px;">Generando PDF...</div>
                    </div>
                </div>
            </div>
            <!-- Modal de edición de usuario/contraseña, igual al principal, sin v-if -->
            <div ref="modaleditar" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg" style="margin-top: 10%;">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario y Contraseña</h5>
                    <button type="button" class="btn-close" @click="cerrarEditModal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="form-group">
                      <label>Usuario</label>
                      <input type="text" class="form-control" v-model="editUsuario">
                    </div>
                    <div class="form-group">
                      <label>Contraseña</label>
                      <input type="text" class="form-control" v-model="editContrasena">
                    </div>
                  </div>
                  <div class="modal-footer" style="place-content: center;">
                    <button type="button" class="btn btn-secondary" @click="cerrarEditModal">Cancelar</button>
                    <button type="button" class="btn btn-primary" @click="guardarEdicionHerramientaUsuario">Guardar</button>
                  </div>
                </div>
              </div>
            </div>
        </main>
</template>

<script>
    export default {
        data (){
            return {
                id:'',
                loadingPdf: false,
                lsistema:'',
                usistema:'',
                csistema:'',
                nsistema:'',
                idpersona:0,
                idsistema: 0,
                idcategoria:0,
                arrayPersona : [],
                arraySistema : [],
                arrayDetalle : [],
                arrayHerramienta : [],
                arrayHerramientaVer: [],
                arrayHerramientausuario: [],
                listado:1,
                tipoAccion : 0,
                errorPedido : 0,
                errorMostrarMsjPedido : [],
                detallep: '',
                modal: null,
                tituloModal : '',
                buscar: '',
                pagination : {
                    'total' : 0,
                    'current_page' : 0,
                    'per_page' : 0,
                    'last_page' : 0,
                    'from' : 0,
                    'to' : 0,
                },
                offset : 3,  
                editUsuario: '',
                editContrasena: '',
                editIdh: null,
                modaleditar :null
            }
        },
        computed:{      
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
        listado: function(newListado) {
                if (newListado === 2) {
                    this.idpersona = 0;
                    this.idsistema = 0;
                    this.csistema = '';
                    this.lsistema = '';
                    this.usistema = '';
                    this.arrayDetalle = [];
                }
            },
        idsistema: function(newIdSistema) {
        const sistemaEncontrado = this.arraySistema.find(sistema => sistema.id === newIdSistema);
        this.lsistema = sistemaEncontrado ? sistemaEncontrado.acceso_link : '';
        }
    },
        methods : {
            openModal() {
                const modal = this.$refs.modal;
                document.body.appendChild(modal);  // Moverlo al body
                modal.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                }, 
            cambiarPagina(page,buscar){
                let me = this;
                //Actualiza la página actual
                me.pagination.current_page = page;
                me.listarArticulo(page,buscar);
            },
            listarHerramienta(page,buscar){
                let me=this;
                var url= 'index/herramienta?page='+ page + '&buscar='+ buscar;
                axios.get(url).then(function (response) {
                    var respuesta= response.data;
                    me.arrayHerramienta = respuesta.herramientas.data;
                    me.pagination= respuesta.pagination;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },
            listarHerramientaVer(){
                let me=this;
                var url= 'index/herramientaver';
                axios.get(url).then(function (response) {
                    var respuesta= response.data;
                    me.arrayHerramientaVer = respuesta.herramientas;
                    me.arrayHerramientausuario = respuesta.usuarios;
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
            selectSistema(){
                let me=this;
                var url= '/sistema/selectSistema';
                axios.get(url).then(function (response) {
                    //console.log(response);
                    var respuesta= response.data;
                    me.arraySistema = respuesta.sistemas;
                })
                .catch(function (error) {
                    console.log(error);
                });
            },

            pdfHerramienta(herramienta,buscar){
                this.loadingPdf = true;
                this.$nextTick(() => {
                    const modal = this.$refs.modalLoading;
                    if (modal) {
                        document.body.appendChild(modal);
                        modal.classList.add('mostrar');
                    }
                });
                const url = `/herramienta/pdf?buscar=${buscar}&id=${herramienta}`;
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
            eliminarHerramientas(index){
                let me = this;
                me.arrayDetalle.splice(index, 1);
            },
            agregarDetalle(){
                 
                let me=this;
                const selectedNombreSistema = me.arraySistema.find(sistema => sistema.id === me.idsistema);
                            me.arrayDetalle.push({
                            idsistema: me.idsistema,
                            nombreSistema: selectedNombreSistema.nombre,
                            lsistema: me.lsistema,
                            usistema: me.usistema,
                            csistema: me.csistema,
                            });
                            me.csistema='';
                            me.idsistema=0;
                            me.lsistema='';
                            me.usistema='';
                    },

            registrarPedido(){
               const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Registrar!',
                    text: "Estás Seguro de Registrar esta herramienta?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Registrar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
                let me = this;

                axios.post('/pedido/registrar',{
                    'idpersona': this.idpersona,
                    'data' : this.arrayDetalle

                }).then(function (response) {
                    me.listado=1;                    
                    me.arrayDetalle=[];                   
                    Swal.fire({
                        title: 'Registrado!',
                        text: 'Las herramientas han sido registrados con éxito.',
                        icon: 'success'
                    })
                    me.cerrarModal();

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
            validarPedido(){
                let me=this;
                me.errorPedido=0;
                me.errorMostrarMsjPedido =[];
                var art;

                if (me.idcategoria==0){Swal.fire({
                       type: 'error',
                       title: 'Error...',
                       text: 'Seleccione Una Area!',
                        });
                }else{
                    if (me.solicitante==0){ Swal.fire({
                       type: 'error',
                       title: 'Error...',
                       text: 'Ingrese Nombre Del Solicitante!',
                        });
                    }else{
                        if (me.arrayDetalle.length<=0) Swal.fire({
                       type: 'error',
                       title: 'Error...',
                       text: 'Ingrese Productos a Pedir!',
                        });
                    }
                }
                if (me.solicitante==0) me.errorMostrarMsjPedido.push("");
                if (me.idcategoria==0) me.errorMostrarMsjPedido.push("");
                if (me.arrayDetalle.length<=0) me.errorMostrarMsjPedido.push("");

                if (me.errorMostrarMsjPedido.length) me.errorPedido = 1;

                return me.errorPedido;
            },
        abrirModal(modelo, accion, data = []){
          switch(modelo){
              case "ver":
              {  
                  switch(accion){
                      case 'registro':
                      {                        
                        this.openModal(); 
                          this.tituloModal = 'Herramientas Asignados';
                          this.id=data['id']; 
                          break;
                      }
                  }
              }
          }
      },
      cerrarModal(){
        const modal = this.$refs.modal;
        modal.classList.remove('mostrar');
          this.tituloModal='';         
          this.idpersona=0;
          this.arrayDetalle=[];          
          this.listarHerramienta(1,this.buscar);
            this.listarHerramientaVer();
      },
      editarHerramientaUsuario(herramienta) {
        const modaleditar = this.$refs.modaleditar;
        if (modaleditar.parentNode !== document.body) {
            document.body.appendChild(modaleditar);
        }
        modaleditar.classList.add('mostrar');
        this.editUsuario = herramienta.usuario;
        this.editContrasena = herramienta.contraseña;
        this.editIdh = herramienta.idh;
      },
      guardarEdicionHerramientaUsuario() {
        Swal.fire({
            title: '¿Guardar cambios?',
            text: '¿Deseas actualizar el usuario y contraseña de la herramienta?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, guardar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.put('/herramienta/editar', {
                    idh: this.editIdh,
                    usuario: this.editUsuario,
                    contraseña: this.editContrasena
                })
                .then(response => {
                    const idx = this.arrayHerramientaVer.findIndex(h => h.idh === this.editIdh);
                    if (idx !== -1) {
                        this.arrayHerramientaVer[idx].usuario = this.editUsuario;
                        this.arrayHerramientaVer[idx].contraseña = this.editContrasena;
                    }
                    Swal.fire('¡Actualizado!', 'Usuario y contraseña editados.', 'success');
                })
                .catch(error => {
                    Swal.fire('Error', 'No se pudo actualizar la herramienta.', 'error');
                });
                const modaleditar = this.$refs.modaleditar;
                modaleditar.classList.remove('mostrar');
            }
        });
      },
      cerrarEditModal() {
        const modaleditar = this.$refs.modaleditar;
        modaleditar.classList.remove('mostrar');        
        this.listarHerramienta(1,this.buscar);
            this.listarHerramientaVer();
      },
      eliminarHerramientaUsuario(herramienta) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: 'Esta acción eliminará la herramienta del usuario.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                axios.delete('/herramienta/eliminar', { data: { idh: herramienta.idh } })
                .then(response => {
                    this.arrayHerramientaVer = this.arrayHerramientaVer.filter(h => h.idh !== herramienta.idh);
                    Swal.fire('¡Eliminado!', 'La herramienta ha sido eliminada.', 'success');
                    this.cerrarModal();
                    this.cerrarEditModal();
                    
                })
                .catch(error => {
                    Swal.fire('Error', 'No se pudo eliminar la herramienta.', 'error');
                });
            }
        });
      },
           },
        mounted() {
            this.selectPersona();
            this.selectSistema();
            this.listarHerramienta(1,this.buscar);
            this.listarHerramientaVer();
        }
    }
</script>
<style scoped>    
    .link-subrayado {
        text-decoration: underline;
        color: coral; /* Cambia el color del subrayado si lo deseas */
    }  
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
    @media (min-width: 600px) {
        .btnagregar {
            margin-top: 2rem;
        }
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
