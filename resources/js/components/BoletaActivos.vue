<template>
    <main class="main">
        <section class="full-width header-well">
            <div class="full-width header-well-icon">
                <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
            </div>
            <div class="full-width header-well-text" style="text-align: center;">
                <p class="text-GT Eesti Pro Display Bold">
                    BOLETA DE ACTIVOS UNIFRANZ
                </p>
            </div>
        </section>

        <div class="container-fluid">
            <!-- Estadísticas -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ estadisticas.total_dispositivos || 0 }}</h4>
                                    <p class="mb-0">Total Dispositivos</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fa fa-desktop fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ estadisticas.dispositivos_asignados || 0 }}</h4>
                                    <p class="mb-0">Dispositivos Asignados</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fa fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ estadisticas.dispositivos_sin_asignar || 0 }}</h4>
                                    <p class="mb-0">Sin Asignar</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fa fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ estadisticas.usuarios_con_activos || 0 }}</h4>
                                    <p class="mb-0">Usuarios con Activos</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fa fa-users fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="main-card mb-3 card">
                        <!-- Tabla de Registros de Activos Asignados -->
                        <div class="card-header">Usuarios con Activos Asignados
                            <div class="btn-actions-pane-right">
                                <div class="input-group">
                                    <select class="form-select" v-model="criterio">
                                        <option value="nombre">Nombre Usuario</option>
                                        <option value="cargo">Cargo</option>
                                        <option value="ceco">Área</option>
                                    </select>
                                    <input type="text" v-model="buscar" @keyup.enter="listarActivosAsignados(1,buscar,criterio)" class="form-control" placeholder="Texto a buscar">
                                    <button type="submit" @click="listarActivosAsignados(1,buscar,criterio)" class="btn btn-primary">
                                        <i class="fa fa-search"></i> Buscar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive" style="text-align: center;">
                            <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>Usuario</th>
                                        <th>Cargo</th>
                                        <th>Área</th>
                                        <th>Dispositivos</th>
                                        <th>Accesorios</th>
                                        <th>Generar Boleta</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="usuario in usuariosConDispositivos.data" :key="usuario ? usuario.id : null" v-if="usuario">
                                        <td v-text="usuario.nombre_completo"></td>
                                        <td v-text="usuario.cargo"></td>
                                        <td v-text="usuario.ceco"></td>
                                        <td>
                                            <span class="badge bg-primary">{{ usuario.cantidad_dispositivos }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ usuario.cantidad_accesorios }}</span>
                                        </td>
                                        <td>
                                            <button type="button" @click="abrirModalSeleccion(usuario)" class="btn btn-info btn-sm">
                                                <i class="fa fa-list"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="!usuariosConDispositivos.data || usuariosConDispositivos.data.length === 0">
                                        <td colspan="6" class="text-center">
                                            <i class="fa fa-info-circle"></i>
                                            No hay usuarios con dispositivos o accesorios asignados para mostrar.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Paginación -->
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
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de Selección de Dispositivos -->
        <div ref="modalSeleccion" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" @click.self="cerrarModalSeleccion">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Seleccionar Activos</h5>
                        <button style="border: none;" type="button" class="close" @click="cerrarModalSeleccion()">&times;</button>
                    </div>
                    <div class="modal-body">
                        <!-- Dispositivos del Usuario -->
                        <div class="row mb-4" v-if="dispositivosUsuario.length > 0">
                            <div class="col-12">
                                <h6><i class="fa fa-desktop"></i> Dispositivos Asignados</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped" style="text-align: center;">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <input type="checkbox" v-model="seleccionarTodosDispositivos" @change="toggleSeleccionTodosDispositivos">
                                                </th>
                                                <th>Código</th>
                                                <th>Categoría</th>
                                                <th>Marca/Modelo</th>
                                                <th>Fecha Asignación</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="dispositivo in dispositivosUsuario" :key="dispositivo.id">
                                                <td>
                                                    <input type="checkbox" v-model="dispositivosSeleccionados" :value="dispositivo">
                                                </td>
                                                <td>{{ dispositivo.codigo }}</td>
                                                <td>{{ dispositivo.categoria }}</td>
                                                <td>{{ dispositivo.marca_modelo }}</td>
                                                <td>{{ formatearFecha(dispositivo.fecha_asignacion) }}</td>
                                                <td>
                                                    <span v-if="dispositivo.estado === 1" class="badge bg-success">Activo</span>
                                                    <span v-else class="badge bg-danger">Inactivo</span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Accesorios del Usuario (Seleccionables) -->
                        <div class="row" v-if="accesoriosUsuario.length > 0">
                            <div class="col-12">
                                <h6><i class="fa fa-keyboard-o"></i> Accesorios Asignados</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped" style="text-align: center;">
                                        <thead>
                                            <tr>
                                                <th>
                                                    <input type="checkbox" v-model="seleccionarTodosAccesorios" @change="toggleSeleccionTodosAccesorios">
                                                </th>
                                                <th>Código</th>
                                                <th>Categoría</th>
                                                <th>Descripción</th>
                                                <th>Fecha Asignación</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="accesorio in accesoriosUsuario" :key="accesorio.id">
                                                <td>
                                                    <input type="checkbox" v-model="accesoriosSeleccionados" :value="accesorio">
                                                </td>
                                                <td>{{ accesorio.codigo }}</td>
                                                <td>{{ accesorio.categoria }}</td>
                                                <td>{{ accesorio.descripcion }}</td>
                                                <td>{{ formatearFecha(accesorio.fecha_asignacion) }}</td>                                                
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div v-if="dispositivosUsuario.length === 0 && accesoriosUsuario.length === 0" class="alert alert-info">
                            <i class="fa fa-info-circle"></i>
                            Este usuario no tiene dispositivos ni accesorios asignados.
                        </div>
                    </div>
                    <div class="modal-footer" style="align-self: center;">
                        <button type="button" class="btn btn-secondary" @click="cerrarModalSeleccion">Cancelar</button>
                        <button type="button" class="btn btn-success" @click="confirmarSeleccionDispositivos" :disabled="dispositivosSeleccionados.length === 0 && accesoriosSeleccionados.length === 0">
                            <i class="fa fa-check"></i> Confirmar Selección ({{ dispositivosSeleccionados.length + accesoriosSeleccionados.length }})
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de Confirmación -->
        <div ref="modalConfirmacion" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" @click.self="cerrarModalConfirmacion">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Confirmar Generación de Boleta</h5>
                        <button type="button" class="close" style="border: none;" @click="cerrarModalConfirmacion()">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div v-if="dispositivosSeleccionados.length === 0 && accesoriosSeleccionados.length === 0" class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle"></i>
                            <strong>Advertencia:</strong> No hay dispositivos o accesorios seleccionados para generar la boleta.
                        </div>
                        <div v-else>
                            <h6>Elementos seleccionados para la boleta:</h6>
                            <div class="table-responsive">
                                <table class="table table-sm" style="text-align: center;">
                                    <thead>
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Usuario</th>
                                            <th>Código</th>
                                            <th>Categoría</th>
                                            <th>Marca/Modelo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="dispositivo in dispositivosSeleccionados" :key="'d-' + dispositivo.id">
                                            <td><span class="badge bg-primary">Dispositivo</span></td>
                                            <td>{{ dispositivo.nombre_usuario }}</td>
                                            <td>{{ dispositivo.codigo }}</td>
                                            <td>{{ dispositivo.categoria }}</td>
                                            <td>{{ dispositivo.marca_modelo }}</td>
                                        </tr>
                                        <tr v-for="accesorio in accesoriosSeleccionados" :key="'a-' + accesorio.id">
                                            <td><span class="badge bg-info">Accesorio</span></td>
                                            <td>{{ usuarioSeleccionado.nombre_completo }}</td>
                                            <td>{{ accesorio.codigo }}</td>
                                            <td>{{ accesorio.categoria }}</td>
                                            <td>{{ accesorio.descripcion }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p><strong>Total de elementos:</strong> {{ dispositivosSeleccionados.length + accesoriosSeleccionados.length }}</p>
                            <p><strong>Dispositivos:</strong> {{ dispositivosSeleccionados.length }} | <strong>Accesorios:</strong> {{ accesoriosSeleccionados.length }}</p>
                        </div>
                    </div>
                    <div class="modal-footer" style="align-self: center;">
                        <button type="button" class="btn btn-secondary" @click="cerrarModalConfirmacion">Cancelar</button>
                        <button type="button" class="btn btn-success" @click="confirmarGenerarBoleta" :disabled="dispositivosSeleccionados.length === 0 && accesoriosSeleccionados.length === 0">
                            <i class="fa fa-file-pdf-o"></i> Generar Boleta PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal de Carga -->
        <div ref="modalLoading" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" v-show="loadingPdf">
            <div class="modal-dialog modal-dialog-centered" style="display:flex;align-items:center;justify-content:center; box-shadow: none; border: none;">
                <div class="modal-content" style="background:transparent !important;box-shadow:none !important;border:none !important;display:flex;align-items:center;justify-content:center;">
                    <div class="spinner-circulo"></div>
                    <div style="color:white;font-size:22px;font-weight:bold;margin-left:30px;">Generando Boleta PDF...</div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
export default {
    data() {
        return {
            loadingPdf: false,
            usuariosConDispositivos: [],
            dispositivosSeleccionados: [],
            accesoriosSeleccionados: [],
            criterio: 'nombre',
            buscar: '',
            estadisticas: {},
            pagination: {
                'total': 0,
                'current_page': 0,
                'per_page': 0,
                'last_page': 0,
                'from': 0,
                'to': 0,
            },
            offset: 3,
            usuarioSeleccionado: {},
            dispositivosUsuario: [],
            accesoriosUsuario: [],
            seleccionarTodosDispositivos: false,
            seleccionarTodosAccesorios: false
        }
    },
    computed: {
        isActived: function() {
            return this.pagination.current_page;
        },
        pagesNumber: function() {
            if (!this.pagination.to) {
                return [];
            }

            var from = this.pagination.current_page - this.offset;
            if (from < 1) {
                from = 1;
            }

            var to = from + (this.offset * 2);
            if (to >= this.pagination.last_page) {
                to = this.pagination.last_page;
            }

            var pagesArray = [];
            while (from <= to) {
                pagesArray.push(from);
                from++;
            }
            return pagesArray;
        }
    },
    methods: {
        cargarEstadisticas() {
            let me = this;
            axios.get('/boleta-activos/estadisticas').then(function(response) {
                me.estadisticas = response.data;
            }).catch(function(error) {
                console.log(error);
            });
        },
        listarActivosAsignados(page, buscar, criterio) {
            let me = this;
            var url = '/boleta-activos/listar-usuarios?page=' + page + '&buscar=' + buscar + '&criterio=' + criterio;
            axios.get(url).then(function(response) {
                var respuesta = response.data;
                me.usuariosConDispositivos = respuesta.usuarios || { data: [] };
                me.pagination = respuesta.pagination || {
                    'total': 0,
                    'current_page': 0,
                    'per_page': 0,
                    'last_page': 0,
                    'from': 0,
                    'to': 0,
                };
            }).catch(function(error) {
                console.log(error);
                me.usuariosConDispositivos = { data: [] };
                me.pagination = {
                    'total': 0,
                    'current_page': 0,
                    'per_page': 0,
                    'last_page': 0,
                    'from': 0,
                    'to': 0,
                };
            });
        },
        cambiarPagina(page, buscar, criterio) {
            let me = this;
            me.pagination.current_page = page;
            me.listarActivosAsignados(page, buscar, criterio);
        },
        formatearFecha(fecha) {
            if (!fecha) return 'Sin fecha';
            return new Date(fecha).toLocaleDateString('es-ES');
        },
        generarBoleta() {
            if (this.dispositivosSeleccionados.length === 0 && this.accesoriosSeleccionados.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin elementos seleccionados',
                    text: 'Por favor seleccione al menos un dispositivo o accesorio para generar la boleta.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            this.abrirModalConfirmacion();
        },
        abrirModalConfirmacion() {
            const modal = this.$refs.modalConfirmacion;
            document.body.appendChild(modal);
            modal.classList.add('mostrar');
        },
        cerrarModalConfirmacion() {
            const modal = this.$refs.modalConfirmacion;
            modal.classList.remove('mostrar');
        },
        confirmarGenerarBoleta() {
            this.cerrarModalConfirmacion();
            this.loadingPdf = true;
            
            this.$nextTick(() => {
                const modal = this.$refs.modalLoading;
                if (modal) {
                    document.body.appendChild(modal);
                    modal.classList.add('mostrar');
                }
            });

            // Preparar datos para el PDF
            const datosBoleta = {
                activos: [...this.dispositivosSeleccionados, ...this.accesoriosSeleccionados],
                fecha_generacion: new Date().toISOString(),
                total_activos: this.dispositivosSeleccionados.length + this.accesoriosSeleccionados.length
            };

            axios.post('/boleta-activos/generar-pdf', datosBoleta, { 
                responseType: 'blob' 
            }).then(response => {
                const pdfBlob = new Blob([response.data], { type: 'application/pdf' });
                const pdfUrl = URL.createObjectURL(pdfBlob);
                window.open(pdfUrl, '_blank');
            }).catch(error => {
                console.error('Error al generar el PDF:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo generar la boleta PDF. Por favor intente nuevamente.',
                    confirmButtonText: 'Entendido'
                });
            }).finally(() => {
                const modal = this.$refs.modalLoading;
                if (modal && modal.parentNode === document.body) {
                    modal.classList.remove('mostrar');
                    document.body.removeChild(modal);
                }
                this.loadingPdf = false;
            });
        },
        abrirModalSeleccion(usuario) {
            if (!usuario || !usuario.id) {
                console.error('Usuario inválido:', usuario);
                return;
            }
            this.usuarioSeleccionado = usuario;
            this.cargarDispositivosYAccesorios(usuario.id);
            this.abrirModalSeleccionDispositivos();
        },
        cargarDispositivosYAccesorios(userId) {
            let me = this;
            axios.get('/boleta-activos/dispositivos-accesorios/' + userId).then(function(response) {
                me.dispositivosUsuario = response.data.dispositivos || [];
                me.accesoriosUsuario = response.data.accesorios || [];
                me.dispositivosSeleccionados = [];
                me.accesoriosSeleccionados = [];
                me.seleccionarTodosDispositivos = false;
                me.seleccionarTodosAccesorios = false;
            }).catch(function(error) {
                console.log(error);
                me.dispositivosUsuario = [];
                me.accesoriosUsuario = [];
                me.dispositivosSeleccionados = [];
                me.accesoriosSeleccionados = [];
                me.seleccionarTodosDispositivos = false;
                me.seleccionarTodosAccesorios = false;
            });
        },
        abrirModalSeleccionDispositivos() {
            const modal = this.$refs.modalSeleccion;
            document.body.appendChild(modal);
            modal.classList.add('mostrar');
        },
        cerrarModalSeleccion() {
            const modal = this.$refs.modalSeleccion;
            modal.classList.remove('mostrar');
        },
        toggleSeleccionTodosDispositivos() {
            if (this.seleccionarTodosDispositivos) {
                this.dispositivosSeleccionados = [...this.dispositivosUsuario];
            } else {
                this.dispositivosSeleccionados = [];
            }
        },
        toggleSeleccionTodosAccesorios() {
            if (this.seleccionarTodosAccesorios) {
                this.accesoriosSeleccionados = [...this.accesoriosUsuario];
            } else {
                this.accesoriosSeleccionados = [];
            }
        },
        confirmarSeleccionDispositivos() {
            this.cerrarModalSeleccion();
            this.abrirModalConfirmacion();
        }
    },
    mounted() {
        this.cargarEstadisticas();
        this.listarActivosAsignados(1, '', 'nombre');
    },
    watch: {
        dispositivosSeleccionados: {
            handler(newVal) {
                // Actualizar el estado del checkbox "seleccionar todos"
                if (newVal.length === this.dispositivosUsuario.length && this.dispositivosUsuario.length > 0) {
                    this.seleccionarTodosDispositivos = true;
                } else {
                    this.seleccionarTodosDispositivos = false;
                }
            },
            deep: true
        },
        accesoriosSeleccionados: {
            handler(newVal) {
                // Actualizar el estado del checkbox "seleccionar todos"
                if (newVal.length === this.accesoriosUsuario.length && this.accesoriosUsuario.length > 0) {
                    this.seleccionarTodosAccesorios = true;
                } else {
                    this.seleccionarTodosAccesorios = false;
                }
            },
            deep: true
        }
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
    background-color: rgba(60, 41, 41, 0.5) !important;
    z-index: 999 !important;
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
    position: relative;
    z-index: 100;
}

.modal-dialog {
    margin: 0 auto;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) !important;
}

.modal-dialog.modal-lg {
    max-width: 800px !important;
    width: 800px !important;
    min-width: 800px !important;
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

.table th {
    background-color: #f8f9fa;
    font-weight: bold;
}

.badge {
    font-size: 0.8em;
}

.btn-actions-pane-right {
    display: flex;
    justify-content: flex-end;
    align-items: center;
}

.input-group {
    display: flex;
    align-items: center;
}

.card {
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
}

.alert {
    border-radius: 8px;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
</style>