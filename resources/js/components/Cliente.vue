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
                        <div class="card-body">
                            <div class="row">
                                <!-- Información Personal -->
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 style="text-align: center; padding: 0.5%; border: double;" class="card-title">Información Personal</h5>
                                            <div class="row">                                                
                                                <div class="col-md-4 text-center">
                                                    <img :src="persona.imagen ? '/imagenes/usuarios/' + persona.imagen : '/imagenes/usuarios/usuario.png'" 
                                                        class="rounded-circle" 
                                                        width="200" 
                                                        height="200" 
                                                        alt="Foto del usuario"
                                                        @error="e => e.target.src = '/imagenes/usuarios/usuario.png'"
                                                        >
                                                    <h4 class="mt-3">{{ persona.nombre }}</h4>
                                                    <p class="text-muted">{{ persona.cargo }}</p>
                                                </div>
                                                <div class="col-md-8" style="display: flex;align-content: center;flex-direction: row;flex-wrap: wrap;">
                                                <div class="col-md-6" style="align-content: center;">
                                                    <p><strong>Jerarquía:</strong> {{ persona.jerarquia }}</p>
                                                    <p><strong>Rol:</strong> {{ persona.nroles }}</p>
                                                    <p><strong>Email:</strong> {{ persona.email }}</p>
                                                    <p><strong>Celular:</strong> {{ persona.celular }}</p>
                                                </div>
                                                <div class="col-md-6" style="align-content: center;">
                                                    <p><strong>Área:</strong> {{ persona.ceco }}</p>
                                                    <p><strong>Interno:</strong> {{ persona.interno ? persona.interno : 'Sin Interno'}}</p>
                                                    <p><strong>Sede:</strong> {{ persona.nsede }}</p>
                                                    <p><strong>Fecha de Registro:</strong> {{ persona.fecha_ingreso }}</p>
                                                </div>
                                                    <div v-if="mantenimientoProximoObj" class="marquee-container">
                                                        <div class="marquee">
                                                            Próximo mantenimiento: {{ mantenimientoProximoObj.fecha }} |
                                                            Dispositivo: {{ mantenimientoProximoObj.categoria }} / {{ mantenimientoProximoObj.marca }} / {{ mantenimientoProximoObj.modelo }}
                                                        </div>
                                                    </div>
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
                                                            <th>Fecha Asignación</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody v-if="dispositivos.length > 0">
                                                        <tr v-for="dispositivo in dispositivos" :key="dispositivo.id">
                                                            <td>
                                                                <img v-if="dispositivo.imagen" :src="'/imagenes/dispositivos/' + dispositivo.imagen" width="50" height="50" alt="Imagen">
                                                                <span v-else>-</span>
                                                            </td>
                                                            <td>{{ dispositivo.codigo }}</td>
                                                            <td>{{ dispositivo.marca }}</td>
                                                            <td>{{ dispositivo.modelo }}</td>
                                                            <td>{{ dispositivo.categoria }}</td>
                                                            <td style="color: red;">{{ dispositivo.fecha_asignacion }}</td>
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
                            </div>
                            <!-- Herramientas Asignadas -->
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
                                                    <tbody v-if="herramientas.length > 0">
                                                        <tr v-for="herramienta in herramientas" :key="herramienta.id">                                                                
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
                            <!-- Accesorios Asignados -->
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
                                                            <th>Fecha Asignación</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody v-if="accesorios.length > 0">
                                                        <tr v-for="accesorio in accesorios" :key="accesorio.id">
                                                            <td>
                                                                <img v-if="accesorio.imagen" :src="'/imagenes/accesorios/' + accesorio.imagen" width="50" height="50" alt="Imagen">
                                                                <span v-else>-</span>
                                                            </td>
                                                            <td>{{ accesorio.nombre }}</td>
                                                            <td>{{ accesorio.codigo }}</td>
                                                            <td>{{ accesorio.descripcion }}</td>
                                                            <td style="color: red;">{{ accesorio.fecha_asignacion }}</td>
                                                        </tr>
                                                    </tbody>
                                                    <tbody v-else>
                                                        <tr>
                                                            <td colspan="5" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay accesorios asignados</td>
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
                                                <tbody v-if="mantenimientos.length > 0">
                                                    <tr v-for="mantenimiento in mantenimientos" :key="mantenimiento.id">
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
                                        <h5 style="border-bottom: ridge; font-weight: bold;">Observaciones Técnicas</h5>
                                        <p>{{ mantenimientoSeleccionado.observaciones_tecnicas }}</p>
                                        </div>
                                    </div>
                                    </div>
                            </template>
                            <template v-else>
                                <div class="alert alert-warning text-center"><i class="fa fa-info-circle"></i> No hay información de mantenimiento disponible.</div>
                            </template>
                        </div>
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
            num_documento:'',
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
            persona: {},
            dispositivos: [],
            mantenimientos: [],
            herramientas: [],
            accesorios: [],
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
        },
        mantenimientoProximo() {
            if (!this.dispositivos.length) return null;
            const proximos = this.dispositivos
                .filter(d => d.fecha_mantenimiento_proximo)
                .sort((a, b) => new Date(a.fecha_mantenimiento_proximo) - new Date(b.fecha_mantenimiento_proximo));
            return proximos.length ? proximos[0].fecha_mantenimiento_proximo : null;
        },
        mantenimientoProximoObj() {
            if (!this.dispositivos.length) return null;
            const proximos = this.dispositivos
                .filter(d => d.fecha_mantenimiento_proximo)
                .sort((a, b) => new Date(a.fecha_mantenimiento_proximo) - new Date(b.fecha_mantenimiento_proximo));
            if (!proximos.length) return null;
            const disp = proximos[0];
            return {
                fecha: disp.fecha_mantenimiento_proximo,
                categoria: disp.categoria,
                marca: disp.marca,
                modelo: disp.modelo
            };
        }
    },
    methods : {        
        campoValido(valor) {
                if (typeof valor === 'number') return valor > 0;
                return valor && valor.toString().trim().length > 0;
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
                    !this.campoValido(this.num_documento) || 
                    !this.campoValido(this.email) || 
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
            formData.append('num_documento', this.num_documento);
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
                    !this.campoValido(this.num_documento) || 
                    !this.campoValido(this.email) || 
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
            formData.append('num_documento', this.num_documento);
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
            this.num_documento='';
            this.email='';
            this.celular='';
            this.cargo='';
            this.ceco='';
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
                          this.num_documento='';                          
                          this.email='';
                          this.celular='';
                          this.cargo='';
                          this.ceco='';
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
                          this.num_documento=data['num_documento'];
                          this.email=data['email'];
                          this.celular=data['celular'];
                          this.cargo=data['cargo'];
                          this.ceco=data['ceco'];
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
        verDispositivo(dispositivo) {
            this.dispositivoSeleccionado = dispositivo;
            this.$nextTick(() => {
                this.openModalDispositivo();
            });
        },
        verMantenimiento(mantenimiento) {
            this.mantenimientoSeleccionado = mantenimiento;
            this.$nextTick(() => {
                this.openModalMantenimiento();
            });
        },
        imprimirPDF() {
            window.open(`/usuario/pdf/${this.personaSeleccionada.id}`, '_blank');
        },
        cargarDatos() {
            axios.get('/cliente')
                .then(response => {
                    if (response.data) {
                        this.persona = response.data.persona || {};
                        this.dispositivos = response.data.dispositivos || [];
                        this.mantenimientos = response.data.mantenimientos || [];
                        this.herramientas = response.data.herramientas || [];
                        this.accesorios = response.data.accesorios || [];
                        console.log('Datos cargados:', response.data);
                    } else {
                        console.error('No se recibieron datos del servidor');
                    }
                })
                .catch(error => {
                    console.error('Error al cargar datos:', error);
                    if (error.response) {
                        console.error('Respuesta del servidor:', error.response.data);
                    }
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
        }
    },
    mounted() {
        this.cargarDatos();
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
    .marquee-container {
        width: 100%;
        overflow: hidden;
        height: 30px;
        margin-top: 10px;
    }
    .marquee {
        display: inline-block;
        white-space: nowrap;
        animation: marquee 8s linear infinite;
        font-size: x-large;
        color: #d9534f;
        font-weight: bold;
    }
    @keyframes marquee {
        0%   { transform: translateX(100%);}
        100% { transform: translateX(-100%);}
    }
</style>
