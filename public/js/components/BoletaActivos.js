Vue.component('boleta-activos', {
    template: `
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-card mb-3 card">
                            <!-- Tabla de Registros de Activos Asignados -->
                            <div class="card-header">
                                <h5>Registros de Activos Asignados</h5>
                                <div class="btn-actions-pane-right">
                                    <div class="input-group">
                                        <select class="form-select col-md-3" v-model="criterio">
                                            <option value="nombre">Nombre Usuario</option>
                                            <option value="codigo">Código Activo</option>
                                            <option value="categoria">Categoría</option>
                                            <option value="fecha">Fecha Asignación</option>
                                        </select>
                                        <input type="text" v-model="buscar" @keyup.enter="listarActivosAsignados(1,buscar,criterio)" class="form-control" placeholder="Texto a buscar">
                                        <button type="submit" @click="listarActivosAsignados(1,buscar,criterio)" class="btn btn-primary">
                                            <i class="fa fa-search"></i> Buscar
                                        </button>
                                        <button type="button" @click="generarBoleta" class="btn btn-success">
                                            <i class="fa fa-file-pdf-o"></i> Generar Boleta
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive" style="text-align: center;">
                                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" v-model="seleccionarTodos" @change="toggleSeleccionTodos">
                                            </th>
                                            <th>Usuario</th>
                                            <th>Tipo</th>
                                            <th>Código</th>
                                            <th>Categoría</th>
                                            <th>Marca/Modelo</th>
                                            <th>Fecha Asignación</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="activo in activosAsignados" :key="activo.id + '_' + activo.tipo">
                                            <td>
                                                <input type="checkbox" v-model="activosSeleccionados" :value="activo">
                                            </td>
                                            <td v-text="activo.nombre_usuario"></td>
                                            <td>
                                                <span v-if="activo.tipo === 'dispositivo'" class="badge bg-primary">Dispositivo</span>
                                                <span v-else class="badge bg-info">Accesorio</span>
                                            </td>
                                            <td v-text="activo.codigo"></td>
                                            <td v-text="activo.categoria"></td>
                                            <td v-text="activo.marca_modelo"></td>
                                            <td v-text="formatearFecha(activo.fecha_asignacion)"></td>
                                            <td>
                                                <span v-if="activo.estado === 1" class="badge bg-success">Activo</span>
                                                <span v-else class="badge bg-danger">Inactivo</span>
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

            <!-- Modal de Confirmación -->
            <div ref="modalConfirmacion" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" @click.self="cerrarModalConfirmacion">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5>Confirmar Generación de Boleta</h5>
                            <button type="button" class="close" @click="cerrarModalConfirmacion()">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div v-if="activosSeleccionados.length === 0" class="alert alert-warning">
                                <i class="fa fa-exclamation-triangle"></i>
                                <strong>Advertencia:</strong> No hay dispositivos seleccionados para generar la boleta.
                            </div>
                            <div v-else>
                                <h6>Activos seleccionados para la boleta:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Usuario</th>
                                                <th>Tipo</th>
                                                <th>Código</th>
                                                <th>Categoría</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="activo in activosSeleccionados" :key="activo.id + '_' + activo.tipo">
                                                <td>{{ activo.nombre_usuario }}</td>
                                                <td>
                                                    <span v-if="activo.tipo === 'dispositivo'" class="badge bg-primary">Dispositivo</span>
                                                    <span v-else class="badge bg-info">Accesorio</span>
                                                </td>
                                                <td>{{ activo.codigo }}</td>
                                                <td>{{ activo.categoria }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <p><strong>Total de activos:</strong> {{ activosSeleccionados.length }}</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="cerrarModalConfirmacion">Cancelar</button>
                            <button type="button" class="btn btn-success" @click="confirmarGenerarBoleta" :disabled="activosSeleccionados.length === 0">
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
    `,
    data() {
        return {
            loadingPdf: false,
            activosAsignados: [],
            activosSeleccionados: [],
            seleccionarTodos: false,
            criterio: 'nombre',
            buscar: '',
            pagination: {
                'total': 0,
                'current_page': 0,
                'per_page': 0,
                'last_page': 0,
                'from': 0,
                'to': 0,
            },
            offset: 3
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
        listarActivosAsignados(page, buscar, criterio) {
            let me = this;
            var url = '/boleta-activos/listar?page=' + page + '&buscar=' + buscar + '&criterio=' + criterio;
            axios.get(url).then(function(response) {
                var respuesta = response.data;
                me.activosAsignados = respuesta.activos;
                me.pagination = respuesta.pagination;
            }).catch(function(error) {
                console.log(error);
            });
        },
        cambiarPagina(page, buscar, criterio) {
            let me = this;
            me.pagination.current_page = page;
            me.listarActivosAsignados(page, buscar, criterio);
        },
        toggleSeleccionTodos() {
            if (this.seleccionarTodos) {
                this.activosSeleccionados = [...this.activosAsignados];
            } else {
                this.activosSeleccionados = [];
            }
        },
        formatearFecha(fecha) {
            if (!fecha) return 'Sin fecha';
            return new Date(fecha).toLocaleDateString('es-ES');
        },
        generarBoleta() {
            if (this.activosSeleccionados.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin dispositivos seleccionados',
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
                activos: this.activosSeleccionados,
                fecha_generacion: new Date().toISOString(),
                total_activos: this.activosSeleccionados.length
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
        }
    },
    mounted() {
        this.listarActivosAsignados(1, '', 'nombre');
    },
    watch: {
        activosSeleccionados: {
            handler(newVal) {
                // Actualizar el estado del checkbox "seleccionar todos"
                if (newVal.length === this.activosAsignados.length && this.activosAsignados.length > 0) {
                    this.seleccionarTodos = true;
                } else {
                    this.seleccionarTodos = false;
                }
            },
            deep: true
        }
    }
});

// Estilos CSS
const style = document.createElement('style');
style.textContent = `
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
        gap: 10px;
        align-items: center;
    }
`;
document.head.appendChild(style);