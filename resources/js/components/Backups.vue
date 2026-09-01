<template>
    <main class="main">
        <section class="full-width header-well">
            <div class="full-width header-well-icon">
                <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
            </div>
            <div class="full-width header-well-text" style="text-align: center;">
                <p class="text-GT Eesti Pro Display Bold">BACKUPS POR SEDE</p>
            </div>
        </section>

        <div class="container-fluid">
            <template v-if="listado == 1">
                <div class="row">
                    <div class="col-md-12">
                        <div class="main-card mb-3 card">
                            <div class="card-header">
                                Registro de backups
                                <div class="btn-actions-pane-right">
                                    <div class="input-group">
                                        <input type="text" v-model="buscar" @keyup.enter="listarBackup(1, buscar)" class="form-control" placeholder="Buscar backup">
                                        <button type="button" @click="listarBackup(1, buscar)" class="btn btn-primary">
                                            <i class="fa fa-search"></i> Buscar
                                        </button>
                                        <button type="button" @click="abrirFormulario()" class="btn btn-secondary">
                                            <i class="fa fa-plus"></i> Registrar Backup
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive" style="text-align: center;">
                                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Tipo</th>
                                            <th>Responsable</th>
                                            <th>Medio</th>
                                            <th>Ruta / Ubicación</th>
                                            <th>Tamaño</th>
                                            <th>Usuarios</th>
                                            <th>Estado</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="arrayBackup.length > 0">
                                        <tr v-for="backup in arrayBackup" :key="backup.id">
                                            <td v-text="backup.fecha_backup"></td>
                                            <td>
                                                <span class="badge bg-info" style="color: white;" v-text="backup.tipo_backup"></span>
                                            </td>
                                            <td v-text="backup.responsable"></td>
                                            <td v-text="backup.medio_almacenamiento"></td>
                                            <td v-text="backup.ruta_ubicacion ? backup.ruta_ubicacion : 'Sin ruta'"></td>
                                            <td v-text="backup.tamano_backup ? backup.tamano_backup : 'Sin dato'"></td>
                                            <td v-text="backup.total_usuarios"></td>
                                            <td>
                                                <span :class="claseEstado(backup.estado)" v-text="backup.estado"></span>
                                            </td>
                                            <td>
                                                <button type="button" @click="verDetalle(backup.id)" class="btn btn-primary btn-sm">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                                <a v-if="backup.ruta_ubicacion" :href="'/backup/descargar/' + backup.id" target="_blank" class="btn btn-success btn-sm">
                                                    <i class="fa fa-download"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tbody v-else>
                                        <tr>
                                            <td colspan="9" style="text-align: center;">
                                                <i class="fa fa-info-circle"></i> No hay backups registrados
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-block text-center card-footer">
                                <nav>
                                    <ul class="pagination">
                                        <li class="page-item" v-if="pagination.current_page > 1">
                                            <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1, buscar)">Ant</a>
                                        </li>
                                        <li class="page-item" v-for="page in pagesNumber" :key="page" :class="[page == isActived ? 'active' : '']">
                                            <a class="page-link" href="#" @click.prevent="cambiarPagina(page, buscar)" v-text="page"></a>
                                        </li>
                                        <li class="page-item" v-if="pagination.current_page < pagination.last_page">
                                            <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1, buscar)">Sig</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>

                        <div class="main-card mb-3 card" v-if="detalleBackup">
                            <div class="card-header">
                                Detalle del backup
                                <div class="btn-actions-pane-right">
                                    <button type="button" @click="cerrarDetalle()" class="btn btn-secondary btn-sm">Cerrar</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3"><strong>Fecha:</strong> {{ detalleBackup.fecha_backup }}</div>
                                    <div class="col-md-3"><strong>Tipo:</strong> {{ detalleBackup.tipo_backup }}</div>
                                    <div class="col-md-3"><strong>Estado:</strong> {{ detalleBackup.estado }}</div>
                                    <div class="col-md-3"><strong>Medio:</strong> {{ detalleBackup.medio_almacenamiento }}</div>
                                </div>
                                <div class="table-responsive mt-3">
                                    <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Nombre completo</th>
                                                <th>Cargo</th>
                                                <th>Área/Departamento</th>
                                                <th>Equipo asignado</th>
                                                <th>Correo</th>
                                                <th>Número interno</th>
                                                <th>Estado</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="usuario in detalleUsuarios" :key="usuario.id">
                                                <td v-text="usuario.nombre_completo"></td>
                                                <td v-text="usuario.cargo"></td>
                                                <td v-text="usuario.area_departamento"></td>
                                                <td v-text="usuario.equipo_asignado ? usuario.equipo_asignado : 'Sin equipo'"></td>
                                                <td v-text="usuario.correo_institucional"></td>
                                                <td v-text="usuario.numero_interno"></td>
                                                <td>
                                                    <span :class="claseEstado(usuario.estado_backup)" v-text="usuario.estado_backup"></span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <template v-else>
                <div class="main-card mb-3 card">
                    <div class="card-header">
                        Nuevo backup
                        <div class="btn-actions-pane-right">
                            <button type="button" @click="cerrarFormulario()" class="btn btn-secondary btn-sm">Volver</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Fecha del backup</label>
                                <input type="date" v-model="fecha_backup" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label>Tipo de backup</label>
                                <select v-model="tipo_backup" class="form-select">
                                    <option value="COMPLETO">Completo</option>
                                    <option value="MANUAL">Manual</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Medio de almacenamiento</label>
                                <select v-model="medio_almacenamiento" class="form-select">
                                    <option value="" disabled>Seleccione el medio</option>
                                    <option v-for="medio in mediosAlmacenamiento" :key="medio" :value="medio" v-text="medio"></option>
                                </select>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-7">
                                <label>Ruta o carpeta donde se generará el CSV</label>
                                <input type="text" v-model="ruta_ubicacion" list="rutasBackup" class="form-control" placeholder="Ej: C:\Users\Usuario\Desktop\Backups o D:\Backups\backup.csv">
                                <datalist id="rutasBackup">
                                    <option v-for="ruta in rutasSugeridas" :key="ruta" :value="ruta"></option>
                                </datalist>
                                <small class="text-muted">Puede seleccionar una ruta sugerida o pegar la carpeta donde se generará el archivo CSV.</small>
                            </div>
                            <div class="col-md-5">
                                <label>Observaciones</label>
                                <input type="text" v-model="observaciones" class="form-control" placeholder="Problemas o comentarios">
                            </div>
                        </div>

                        <div class="alert alert-secondary mt-3">
                            Se generará un archivo <strong>CSV para Excel</strong> en la ruta indicada. El tamaño se calculará automáticamente después de crear el archivo.
                        </div>

                        <div class="alert alert-info mt-3" v-if="tipo_backup == 'COMPLETO'">
                            Se registrará backup para todos los usuarios activos de tu sede.
                        </div>

                        <div class="mt-3" v-if="tipo_backup == 'MANUAL'">
                            <div class="row mb-2">
                                <div class="col-md-8">
                                    <input type="text" v-model="buscarUsuario" class="form-control" placeholder="Buscar usuario por nombre, cargo, área o correo">
                                </div>
                                <div class="col-md-4 text-end">
                                    <button type="button" @click="seleccionarTodosFiltrados()" class="btn btn-primary">
                                        Seleccionar visibles
                                    </button>
                                    <button type="button" @click="limpiarSeleccion()" class="btn btn-secondary">
                                        Limpiar
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Seleccionar</th>
                                            <th>Nombre completo</th>
                                            <th>Cargo</th>
                                            <th>Área/Departamento</th>
                                            <th>Equipo asignado</th>
                                            <th>Correo</th>
                                            <th>Número interno</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="usuario in usuariosFiltrados" :key="usuario.id">
                                            <td>
                                                <input type="checkbox" :value="usuario.id" v-model="usuarios">
                                            </td>
                                            <td v-text="usuario.nombre"></td>
                                            <td v-text="usuario.cargo"></td>
                                            <td v-text="usuario.area"></td>
                                            <td v-text="usuario.equipo_asignado ? usuario.equipo_asignado : 'Sin equipo'"></td>
                                            <td v-text="usuario.email"></td>
                                            <td v-text="usuario.interno"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <p class="mt-2">
                                Usuarios seleccionados: <strong>{{ usuarios.length }}</strong>
                            </p>
                        </div>

                        <div class="text-center mt-4">
                            <button type="button" @click="registrarBackup()" class="btn btn-primary" :disabled="guardando">
                                <i class="fa fa-save"></i> Guardar backup
                            </button>
                            <button type="button" @click="cerrarFormulario()" class="btn btn-secondary">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </main>
</template>

<script>
export default {
    data() {
        return {
            listado: 1,
            buscar: '',
            buscarUsuario: '',
            arrayBackup: [],
            arrayUsuario: [],
            detalleBackup: null,
            detalleUsuarios: [],
            pagination: {
                total: 0,
                current_page: 0,
                per_page: 0,
                last_page: 0,
                from: 0,
                to: 0
            },
            offset: 3,
            fecha_backup: '',
            tipo_backup: 'COMPLETO',
            mediosAlmacenamiento: ['LOCAL','NAS', 'DISCO EXTERNO', 'ONEDRIVE', 'GOOGLE DRIVE', 'SERVIDOR'],
            rutasSugeridas: [
                'C:\\Backups',
                '\\\\Servidor\\Backups',
                '\\\\NAS\\Backups',
                'D:\\Backups'
            ],
            medio_almacenamiento: '',
            ruta_ubicacion: '',
            observaciones: '',
            usuarios: [],
            guardando: false
        };
    },
    computed: {
        isActived() {
            return this.pagination.current_page;
        },
        pagesNumber() {
            if (!this.pagination.to) {
                return [];
            }

            let from = this.pagination.current_page - this.offset;
            if (from < 1) {
                from = 1;
            }

            let to = from + (this.offset * 2);
            if (to >= this.pagination.last_page) {
                to = this.pagination.last_page;
            }

            let pagesArray = [];
            while (from <= to) {
                pagesArray.push(from);
                from++;
            }
            return pagesArray;
        },
        usuariosFiltrados() {
            let buscar = this.buscarUsuario.toLowerCase();

            if (!buscar) {
                return this.arrayUsuario;
            }

            return this.arrayUsuario.filter(function(usuario) {
                return (usuario.nombre || '').toLowerCase().indexOf(buscar) !== -1
                    || (usuario.cargo || '').toLowerCase().indexOf(buscar) !== -1
                    || (usuario.area || '').toLowerCase().indexOf(buscar) !== -1
                    || (usuario.email || '').toLowerCase().indexOf(buscar) !== -1
                    || (usuario.interno || '').toLowerCase().indexOf(buscar) !== -1;
            });
        }
    },
    methods: {
        listarBackup(page, buscar) {
            let url = '/backup?page=' + page + '&buscar=' + buscar;
            axios.get(url).then((response) => {
                let respuesta = response.data;
                this.arrayBackup = respuesta.backups.data;
                this.pagination = respuesta.pagination;
            });
        },
        cargarUsuarios() {
            axios.get('/backup/usuarios').then((response) => {
                this.arrayUsuario = response.data.usuarios;
            });
        },
        cambiarPagina(page, buscar) {
            this.pagination.current_page = page;
            this.listarBackup(page, buscar);
        },
        abrirFormulario() {
            this.limpiarFormulario();
            this.listado = 2;
        },
        cerrarFormulario() {
            this.listado = 1;
            this.listarBackup(1, this.buscar);
        },
        limpiarFormulario() {
            this.fecha_backup = new Date().toISOString().slice(0, 10);
            this.tipo_backup = 'COMPLETO';
            this.medio_almacenamiento = '';
            this.ruta_ubicacion = '';
            this.observaciones = '';
            this.usuarios = [];
            this.buscarUsuario = '';
        },
        seleccionarTodosFiltrados() {
            this.usuariosFiltrados.forEach((usuario) => {
                if (this.usuarios.indexOf(usuario.id) === -1) {
                    this.usuarios.push(usuario.id);
                }
            });
        },
        limpiarSeleccion() {
            this.usuarios = [];
        },
        registrarBackup() {
            if (!this.fecha_backup || !this.medio_almacenamiento || !this.ruta_ubicacion) {
                Swal.fire('Campos requeridos', 'Ingrese fecha, medio de almacenamiento y ruta/carpeta para generar el CSV.', 'warning');
                return;
            }

            if (this.tipo_backup === 'MANUAL' && this.usuarios.length === 0) {
                Swal.fire('Seleccione usuarios', 'El backup manual necesita al menos un usuario.', 'warning');
                return;
            }

            this.guardando = true;
            axios.post('/backup/registrar', {
                fecha_backup: this.fecha_backup,
                tipo_backup: this.tipo_backup,
                medio_almacenamiento: this.medio_almacenamiento,
                ruta_ubicacion: this.ruta_ubicacion,
                observaciones: this.observaciones,
                usuarios: this.usuarios
            }).then(() => {
                this.guardando = false;
                Swal.fire('Backup registrado', 'El archivo CSV fue generado y guardado correctamente.', 'success');
                this.cerrarFormulario();
            }).catch((error) => {
                this.guardando = false;
                let mensaje = 'No se pudo registrar el backup.';
                if (error.response && error.response.data && error.response.data.message) {
                    mensaje = error.response.data.message;
                }
                if (error.response && error.response.data && error.response.data.errors) {
                    mensaje = Object.values(error.response.data.errors).map(function(errorCampo) {
                        return errorCampo.join(' ');
                    }).join(' ');
                }
                Swal.fire('Error', mensaje, 'error');
            });
        },
        verDetalle(id) {
            axios.get('/backup/detalle/' + id).then((response) => {
                this.detalleBackup = response.data.backup;
                this.detalleUsuarios = response.data.usuarios;
            });
        },
        cerrarDetalle() {
            this.detalleBackup = null;
            this.detalleUsuarios = [];
        },
        claseEstado(estado) {
            if (estado === 'CORRECTO') {
                return 'badge bg-success';
            }

            if (estado === 'ERROR') {
                return 'badge bg-danger';
            }

            return 'badge bg-warning';
        }
    },
    mounted() {
        this.listarBackup(1, this.buscar);
        this.cargarUsuarios();
        this.limpiarFormulario();
    }
};
</script>
