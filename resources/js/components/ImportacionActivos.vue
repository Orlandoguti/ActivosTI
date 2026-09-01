<template>
    <main class="main">
        <section class="full-width header-well">
            <div class="full-width header-well-icon">
                <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
            </div>
            <div class="full-width header-well-text" style="text-align: center;">
                <p class="text-GT Eesti Pro Display Bold">
                    IMPORTACIÓN MASIVA DE ACTIVOS
                </p>
            </div>
        </section>
        
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="main-card mb-3 card">
                        <div class="card-header">
                            IMPORTACIÓN DE ACTIVOS
                        </div>
                        <div class="card-body">
                            <form id="formImportacion" @submit.prevent="procesarImportacion">
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <label><strong>Tipo de Activo:</strong></label>
                                        <select v-model="tipoActivo" class="form-select" required disabled>
                                            <option value="accesorio" selected>Accesorio</option>
                                        </select>
                                        <small class="form-text text-muted">Por el momento solo se permite importar accesorios.</small>
                                    </div>
                                </div>
                                
                                <div class="form-group row" style="margin-top: 20px;">
                                    <div class="col-md-12">
                                        <label><strong>Archivo Excel (.xlsx, .csv):</strong></label>
                                        <input 
                                            type="file" 
                                            ref="fileInput"
                                            @change="onFileChange"
                                            accept=".xlsx,.csv,.XLSX,.CSV" 
                                            class="form-control"
                                            required
                                        />
                                        <small class="form-text text-muted">
                                            El archivo debe contener las columnas: TIPO DE ACTIVO, DENOMINACION DEL ACTIVO FIJO, 
                                            DESCRIPCION TECNICA DEL ACTIVO, PERSONAL A CARGO, ESTADO DEL ACTIVO, OBSERVACIONES
                                        </small>
                                    </div>
                                </div>
                                
                                <div class="form-group row" style="margin-top: 20px;">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <strong>Mapeo de campos para Accesorios:</strong><br>
                                            • TIPO DE ACTIVO → Categoría (se buscará por nombre, tipo Accesorio, sin importar mayúsculas/minúsculas)<br>
                                            • DENOMINACION DEL ACTIVO FIJO → Denominación<br>
                                            • DESCRIPCION TECNICA DEL ACTIVO → Descripción<br>
                                            • PERSONAL A CARGO → Persona asignada (se buscará por nombre, sin importar mayúsculas/minúsculas)<br>
                                            • ESTADO DEL ACTIVO → Estado (por defecto seminuevo id=2)<br>
                                            • OBSERVACIONES → Se agregará a la descripción<br>
                                            • El código se generará automáticamente con el formato: CAT-DEN-##-HH
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="archivoSeleccionado" class="form-group row" style="margin-top: 20px;">
                                    <div class="col-md-12">
                                        <div class="alert alert-success">
                                            Archivo seleccionado: <strong>{{ archivoSeleccionado.name }}</strong>
                                        </div>
                                    </div>
                                </div>
                                
                                <div v-if="procesando" class="form-group row" style="margin-top: 20px;">
                                    <div class="col-md-12 text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="sr-only">Procesando...</span>
                                        </div>
                                        <p>Procesando importación, por favor espere...</p>
                                    </div>
                                </div>
                                
                                <div v-if="resultado" class="form-group row" style="margin-top: 20px;">
                                    <div class="col-md-12">
                                        <div :class="resultado.exito ? 'alert alert-success' : 'alert alert-danger'">
                                            <strong>{{ resultado.exito ? 'Éxito!' : 'Error!' }}</strong><br>
                                            {{ resultado.mensaje }}
                                            <div v-if="resultado.detalles && resultado.detalles.length > 0" style="margin-top: 10px;">
                                                <strong>Detalles:</strong>
                                                <ul>
                                                    <li v-for="(detalle, index) in resultado.detalles" :key="index">{{ detalle }}</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group row" style="margin-top: 20px;">
                                    <div class="col-md-12 text-center">
                                        <button 
                                            type="submit" 
                                            class="btn btn-primary btn-lg"
                                            :disabled="!tipoActivo || !archivoSeleccionado || procesando"
                                        >
                                            <i class="fa fa-upload"></i> Importar Activos
                                        </button>
                                        <button 
                                            type="button" 
                                            class="btn btn-secondary btn-lg" 
                                            @click="limpiarFormulario"
                                            style="margin-left: 10px;"
                                        >
                                            <i class="fa fa-times"></i> Limpiar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
export default {
    data() {
        return {
            tipoActivo: 'accesorio', // Pre-seleccionado como accesorio
            archivoSeleccionado: null,
            procesando: false,
            resultado: null
        }
    },
    methods: {
        onFileChange(event) {
            const file = event.target.files[0];
            if (file) {
                this.archivoSeleccionado = file;
                this.resultado = null;
            }
        },
        limpiarFormulario() {
            this.tipoActivo = '';
            this.archivoSeleccionado = null;
            this.resultado = null;
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
        },
        procesarImportacion() {
            if (!this.tipoActivo || !this.archivoSeleccionado) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos Requeridos',
                    text: 'Por favor seleccione el tipo de activo y un archivo Excel',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            this.procesando = true;
            this.resultado = null;
            
            const formData = new FormData();
            formData.append('tipo_activo', this.tipoActivo);
            formData.append('archivo', this.archivoSeleccionado);
            
            axios.post('/importacion/procesar', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(response => {
                this.procesando = false;
                this.resultado = {
                    exito: true,
                    mensaje: response.data.mensaje || 'Importación completada exitosamente',
                    detalles: response.data.detalles || []
                };
                
                // Construir el HTML para mostrar los detalles
                let detallesHtml = '';
                if (response.data.detalles && response.data.detalles.length > 0) {
                 detallesHtml = '';//comentado para no mostrar los detalles de las columnas 
                }
                
                Swal.fire({
                    icon: response.data.errores > 0 ? 'warning' : 'success',
                    title: response.data.errores > 0 ? 'Importación con Errores' : 'Importación Exitosa',
                    html: (response.data.mensaje || 'Los activos se han importado correctamente') + detallesHtml,
                    confirmButtonText: 'Entendido',
                    width: '600px'
                });
                
                // Limpiar formulario después de 3 segundos solo si no hay errores
                if (response.data.errores === 0) {
                    setTimeout(() => {
                        this.limpiarFormulario();
                    }, 3000);
                }
            })
            .catch(error => {
                this.procesando = false;
                let mensaje = 'Error al procesar la importación';
                let detalles = [];
                
                if (error.response && error.response.data) {
                    mensaje = error.response.data.mensaje || mensaje;
                    detalles = error.response.data.detalles || [];
                }
                
                this.resultado = {
                    exito: false,
                    mensaje: mensaje,
                    detalles: detalles
                };
                
                // Construir el HTML para mostrar los detalles
                let detallesHtml = '';
                if (detalles.length > 0) {
                    detallesHtml = '<div style="text-align: left; margin-top: 15px;"><strong>Detalles de errores:</strong><ul style="margin-top: 10px;">';
                    detalles.forEach(detalle => {
                        detallesHtml += `<li style="margin-bottom: 5px;">${detalle}</li>`;
                    });
                    detallesHtml += '</ul></div>';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error en la Importación',
                    html: mensaje + detallesHtml,
                    confirmButtonText: 'Entendido',
                    width: '600px'
                });
            });
        }
    }
}
</script>

<style scoped>
.spinner-border {
    width: 3rem;
    height: 3rem;
}
</style>
