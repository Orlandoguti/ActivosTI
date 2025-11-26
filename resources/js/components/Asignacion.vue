<template>
    <main class="main">
    <section class="full-width header-well">
                    <div class="full-width header-well-icon">
                       <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
                    </div>
                    <div class="full-width header-well-text" style="text-align: center;">
                        <p class="text-GT Eesti Pro Display Bold">
                            ASIGNACIONES UNIFRANZ
                        </p>
                    </div>
            </section>
    <div class="container-fluid">
        <!-- Ejemplo de tabla Listado -->
        <div class="card">
            <div class="card-header">
                <i class="fa fa-align-justify"></i> ACTIVOS TI                       
            </div>
            <!-- Listado-->
            <template v-if="listado==1">
            <div class="card-body">
                <div class="form-group row border" style="padding: 2%;">
                    <div class="col-md-12">                               
                                    <label>Nombre de la Persona:</label>
                                     <select class="form-select col-md-12" v-model="idpersona">
                                            <option value="0" disabled>Seleccione el Usuario... </option>
                                            <option v-for="personas in arrayPersona" :key="personas.id" :value="personas.id" v-text="personas.nombre"></option>
                                    </select>                                
                            </div> 
                    <div class="col-md-12">
                        <div v-show="errorIngreso" class="form-group row div-error">
                            <div class="text-center text-error">
                                <div v-for="error in errorMostrarMsjIngreso" :key="error" v-text="error">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row border" style="place-content: center;">
                    <div class="col-md-2">                          
                        <div class="form-group">
                            <button style="margin-bottom: 2rem;" @click="abrirModal()" class="btn btn-success form-control btnagregar"><i class="fa fa-plus"></i></button>
                        </div>
                    </div>
                </div>
                <div class="form-group row border">
                    <div class="table-responsive">
                        <table  style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                            
                            <thead>
                                <tr>
                                    <th>Opciones</th>
                                    <th>Imagen</th>
                                    <th>Nombre</th>
                                     <th>Código</th>                                     
                                     <th>Fecha de Asignación</th>                                         
                                </tr>
                            </thead>
                            <tbody v-if="arrayDetalle.length">
                                <tr v-for="(detalle,index) in arrayDetalle" :key="detalle.id">
                                    <td>
                                        <button @click="eliminarDetalle(index)" type="button" class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </td>
                                    <td><img class="img-square" :src="'/imagenes/dispositivos/' + detalle.imagen" width="70" height="70"></td>                                            
                                    <td v-text="detalle.ncategoria">
                                    </td>                                      
                                    <td v-text="detalle.codigo">
                                    </td>
                                    <td v-text="fechaActual"></td>
                                </tr>
                            </tbody>  
                            <tbody v-else>
                                <tr>
                                    <td colspan="5">
                                        <i class="fa fa-info-circle"></i> No hay Activos agregados
                                    </td>
                                </tr>
                            </tbody>                                  
                        </table>
                    </div>
                </div>
                <div class="form-group row">
                    <div style="padding-top: 1rem;text-align-last: center;" class="col-md-12">
                        <button type="button" class="btn btn-primary float-right" @click="AsignarActivo()">Asignar Activo</button>
                    </div>
                </div>
            </div>
            </template>
            <!-- Fin Detalle-->
        </div>
        <!-- Fin ejemplo de tabla Listado -->
    </div>
    <!--Inicio del modal agregar/actualizar-->
    <div ref="modal" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="margin-top: 10%;">
                    <div class="modal-content">
                      <div class="modal-header">
                            <i class="zmdi zmdi-washing-machine"></i>
                            <h4 class="modal-title" v-text="tituloModal"></h4>
                            <button type="button" @click="cerrarModal()" style="margin: 0;" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>                                                  
                <div v-if="activos == 1">                      
                <div class="modal-body">
                  <div class="form-group row">
                        <div class="col-md-12">
                        <div class="input-group">
                            <select class="form-control col-md-4" v-model="activos">
                              <option value="0">Dispositivos</option>
                              <option value="1">Accesorios</option>
                            </select>
                            <input type="text" v-model="buscar" @keyup="listarAccesorio(1,buscar)" class="form-control" placeholder="Texto a buscar">
                            <button type="submit" @click="listarAccesorio(1,buscar)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                            
                                     <thead>
                                     <tr>
                                        <th>Opciones</th>
                                        <th>Imagen</th>
                                        <th>Accesorio</th>
                                        <th>Código</th>   
                                        <th>Descripción</th>                                 
                                        </tr>
                                       </thead>
                                       <tbody>
                                        <tr v-for="accesorio in arrayAccesorio" :key="accesorio.id">
                                            <td>
                                                <button type="button" @click="agregarDetalleModal2(accesorio)" class="btn btn-success btn-sm">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </td>
                                            <td><img class="img-square" :src="'/imagenes/dispositivos/' + accesorio.imagen" width="70" height="70"></td>
                                            <td v-text="accesorio.ncategoria"></td>
                                            <td v-text="accesorio.codigo"></td>
                                            <td v-text="accesorio.descripcion"></td>
                                        </tr>                                
                                </tbody>
                            </table>
                    </div> 
                    <nav style="display: flex; justify-content: center;">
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

                <div v-if="activos == 0">
                    <div class="modal-body">
                        <div class="form-group row">
                              <div class="col-md-12">
                              <div class="input-group">
                                  <select class="form-control col-md-4" v-model="activos">
                                    <option value="0">Dispositivos</option>
                                    <option value="1">Accesorios</option>
                                  </select>
                                  <input type="text" v-model="buscar" @keyup="listarDispositivo(1,buscar)" class="form-control" placeholder="Texto a buscar">
                                  <button type="submit" @click="listarDispositivo(1,buscar)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                              </div>
                          </div>
                      </div>
                      <div class="table-responsive">
                        <table style="text-align: center;" class="align-middle mb-0 table table-borderless table-striped table-hover">
                                                                                       
                         <thead>
                         <tr>
                            <th>Opciones</th>
                            <th>Imagen</th>
                            <th>Dispositivo</th>
                            <th>Código</th>   
                            <th>Descripción</th>                                 
                            </tr>
                           </thead>
                           <tbody>
                            <tr v-for="dispositivo in arrayDispositivo" :key="dispositivo.id">
                                <td>
                                    <button type="button" @click="agregarDetalleModal(dispositivo)" class="btn btn-success btn-sm">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </td>
                                <td><img class="rounded-circle" :src="'/imagenes/dispositivos/' + dispositivo.imagen" width="70" height="70"></td>
                                <td v-text="dispositivo.ncategoria"></td>
                                <td v-text="dispositivo.codigo"></td>
                                <td v-text="dispositivo.descripcion"></td>
                            </tr>                                
                    </tbody>
                </table>
              </div>
              <nav style="display: flex; justify-content: center;">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="cerrarModal()">Cerrar</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!--Fin del modal-->
</main>
</template>

<script>
export default {
data (){
    return {        
        idpersona:0,
        categoria:'',
        nombre : '',
        activos : 0,
        detalle : '',
        arrayDispositivo : [],        
        arrayPersona : [],
        arrayAccesorio : [],
        arrayCategoria : [],
        arrayDetalle : [],
        listado:1,
        modal : null,
        tituloModal : '',
        tipoAccion : 0,
        errorIngreso : 0,
        errorMostrarMsjIngreso : [],
        pagination : {
            'total' : 0,
            'current_page' : 0,
            'per_page' : 0,
            'last_page' : 0,
            'from' : 0,
            'to' : 0,
        },
        offset : 3,  
        buscar : '',    
        codigo: '',
    }
},
computed:{
    fechaActual() {
        const fecha = new Date();
        return fecha.toISOString().split('T')[0]; // Formato: YYYY-MM-DD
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
},

methods : {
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
    cambiarPagina(page,buscar){
        let me = this;
        //Actualiza la página actual
        me.pagination.current_page = page;
        //Envia la petición para visualizar la data de esa página
        me.listarDispositivo(page,buscar);
        me.listarAccesorio(page,buscar);
    },
    encuentra(id){
        var sw=0;
        for(var i=0;i<this.arrayDetalle.length;i++){
            if(this.arrayDetalle[i].id==id){
                sw=true;
            }
        }
        return sw;
    },
    eliminarDetalle(index){
        let me = this;
        me.arrayDetalle.splice(index, 1);
    },
    agregarDetalleModal(data = []) {
        let me = this;

        // Busca el dispositivo en arrayDispositivo por su id
        let dispositivoEncontrado = me.arrayDispositivo.find(dispositivo => dispositivo.id === data.id);

        if (dispositivoEncontrado) {
            // Agrega la información necesaria a arrayDetalle
            me.arrayDetalle.push({
                iddispositivo: dispositivoEncontrado.id,
                idaccesorio: '',
                imagen: dispositivoEncontrado.imagen,
                ncategoria: dispositivoEncontrado.ncategoria,
                codigo: dispositivoEncontrado.codigo,
                fechaAsignacion: this.fechaActual,
            });

            Swal.fire({
                icon: 'success', 
                title: 'Éxito...',
                text: 'El activo se ha agregado correctamente!',
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error...',
                text: 'Este activo no se encuentra en la lista de dispositivos disponibles!',
            });
        }
    },
    agregarDetalleModal2(data = []) {
        let me = this;

        // Busca el dispositivo en arrayDispositivo por su id
        let AccesorioEncontrado = me.arrayAccesorio.find(accesorio => accesorio.id === data.id);

        if (AccesorioEncontrado) {
            // Agrega la información necesaria a arrayDetalle
            me.arrayDetalle.push({
                idaccesorio: AccesorioEncontrado.id,
                iddispositivo: '',
                imagen: AccesorioEncontrado.imagen,
                ncategoria: AccesorioEncontrado.ncategoria,
                codigo: AccesorioEncontrado.codigo,
                fechaAsignacion: this.fechaActual,
            });

            Swal.fire({
                icon: 'success',
                title: 'Éxito...',
                text: 'El activo se ha agregado correctamente!',
            });
        } else {
            Swal.fire ({
                icon: 'error',
                title: 'Error...',
                text: 'Este activo no se encuentra en la lista de dispositivos disponibles!',
            });
        }
    },
    listarDispositivo (page,buscar){
        let me=this;
        var url= '/dispositivo/prestamo?page=' + page + '&buscar='+ buscar;
        axios.get(url).then(function (response) {
            var respuesta= response.data;
            me.arrayDispositivo = respuesta.dispositivos.data;
            me.pagination= respuesta.pagination;
        })
        .catch(function (error) {
            console.log(error);
        });
    },
    listarAccesorio (page,buscar){
        let me=this;
        var url= '/accesorio/prestamo?page=' + page + '&buscar='+ buscar;
        axios.get(url).then(function (response) {
            var respuesta= response.data;
            me.arrayAccesorio = respuesta.accesorios.data;
            me.pagination= respuesta.pagination;
        })
        .catch(function (error) {
            console.log(error);
        });
    },
    AsignarActivo(){
        const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                        confirmButton: 'btn2 btn-success',
                        cancelButton: 'btn2 btn-danger'
                    },
                    buttonsStyling: false
                });                
                swalWithBootstrapButtons.fire({
                    title: 'Asignar!',
                    text: "Estás Seguro de Asignar estos Activos?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Si, Asignar!',
                    cancelButtonText: 'No, Cancelar!',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) { 
           
        let me = this;

        axios.post('/asignacion/registrar',{
           
            'detalle':this.detalle,
            'idpersona': this.idpersona,
            'data' : this.arrayDetalle

        }).then(function (response) {
            me.listado=1;
            me.detalle='';
            me.idpersona=0;
            me.arrayDetalle=[];
            // Abrir el PDF utilizando el ID del préstamo
            //window.open('/prestamo/pdf/');
            Swal.fire(
                'Registrado!',
                'Los Activos han sido asignados con éxito.',
                'success'
                )
        
        }).catch(function (error) {
            console.log(error);
        });
     }
    })
    },
    validarIngreso(){
        this.errorIngreso=0;
        this.errorMostrarMsjIngreso =[];

        if (this.detalle==''){
            Swal.fire({
               icon: 'error',
               title: 'Error...',
               text: 'Añada un detalle de prestamo!',
                });
        }else{
                if (this.arrayDetalle.length<=0) 
                Swal.fire({
               icon: 'error',
               title: 'Error...',
               text: 'Ingrese los Activos!',
                });
        }
        if (this.detalle=='') this.errorMostrarMsjIngreso.push("");
        if (this.arrayDetalle.length<=0) this.errorMostrarMsjIngreso.push("");
        if (this.errorMostrarMsjIngreso.length) this.errorIngreso = 1;

        return this.errorIngreso;
    },
    cerrarModal(){
        const modal = this.$refs.modal;
        modal.classList.remove('mostrar');
        this.tituloModal='';
    },
    abrirModal(){                
        this.listarDispositivo(1, this.buscar);
        this.listarAccesorio(1, this.buscar);
        const modal = this.$refs.modal;
                document.body.appendChild(modal);  // Moverlo al body
                modal.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
        this.tituloModal = 'Seleccione los Activos';

    },

    desactivarIngreso(id){
        Swal.fire({
        title: 'Esta seguro de desactivar este ingreso?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Aceptar!',
        cancelButtonText: 'Cancelar',
        confirmButtonClass: 'btn btn-success',
        cancelButtonClass: 'btn btn-danger',
        buttonsStyling: false,
        reverseButtons: true
        }).then((result) => {
        if (result.value) {
            let me = this;

            axios.put('/ingreso/desactivar',{
                'id': id
            }).then(function (response) {
                me.listarIngreso(1,'','serie_comprobante');
                Swal.fire(
                'Anulado!',
                'El ingreso ha sido anulado con éxito.',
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

},
mounted() {    
    this.selectPersona();
    this.listarDispositivo(1, this.buscar);
    this.listarAccesorio(1, this.buscar);
}
}
</script>
<style scoped>     
.modal-content{
width: 100% !important;
position: absolute !important;
}
.mostrar{
display: list-item !important;
opacity: 1 !important;
position: absolute !important;
background-color: #3c29297a !important;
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

</style>
