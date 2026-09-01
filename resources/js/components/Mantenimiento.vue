<template>
    <main class="main">
      <!-- CABECERA -->
      <section class="full-width header-well">
        <div class="full-width header-well-icon">
          <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
        </div>
        <div class="full-width header-well-text" style="text-align: center;">
          <p class="text-GT Eesti Pro Display Bold">INFORMACION DE LOS MANTENIMIENTOS</p>
        </div>
      </section>
  
      <!-- CONTENEDOR Y TABLA -->
      <div class="container-fluid">
        <!-- Estadísticas y Gráfico lado a lado -->
        <div class="row mb-4">
          <!-- Cards en columna -->
          <div class="col-md-3 d-flex flex-column gap-3">
            <div class="card bg-primary text-white mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <h4>{{ estadisticas.total_mantenimientos || 0 }}</h4>
                    <p class="mb-0">Total Mantenimientos</p>
                  </div>
                  <div class="align-self-center">
                    <i class="fa fa-wrench fa-2x"></i>
                  </div>
                </div>
              </div>
            </div>
            <div class="card bg-success text-white mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <h4>{{ estadisticas.mantenimientos_preventivos || 0 }}</h4>
                    <p class="mb-0">Preventivos</p>
                  </div>
                  <div class="align-self-center">
                    <i class="fa fa-shield fa-2x"></i>
                  </div>
                </div>
              </div>
            </div>
            <div class="card bg-warning text-white mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <h4>{{ estadisticas.mantenimientos_correctivos || 0 }}</h4>
                    <p class="mb-0">Correctivos</p>
                  </div>
                  <div class="align-self-center">
                    <i class="fa fa-tools fa-2x"></i>
                  </div>
                </div>
              </div>
            </div>
            <div class="card bg-info text-white mb-3">
              <div class="card-body">
                <div class="d-flex justify-content-between">
                  <div>
                    <h4>{{ estadisticas.mantenimientos_mixtos || 0 }}</h4>
                    <p class="mb-0">Preventivo y Correctivo</p>
                  </div>
                  <div class="align-self-center">
                    <i class="fa fa-cogs fa-2x"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Gráfico a la derecha -->
          <div class="col-md-9">
            <div class="card" style="height: 95.4%;">
              <div class="card-header" style="justify-content: center;">
                <h5 class="card-title mb-0">Mantenimientos por Mes</h5>
              </div>
              <div class="card-body" style="height: 350px;">
                <canvas id="maintenanceChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12">
            <div class="main-card mb-3 card">
              <div class="card-header">MANTENIMIENTO
                <div class="btn-actions-pane-right">
                  <div class="input-group">
                    <select v-model="condicion" @change="listarMantenimiento(1,buscar,condicion)" class="form-select">
                      <option value="" disabled>Seleccione la Opcion</option>
                      <option value="">Todos</option>
                      <option value="Preventivo">Preventivo</option>
                      <option value="Correctivo">Correctivo</option>
                      <option value="Preventivo y Correctivo">Preventivo y Correctivo</option>                                              
                    </select>                                    
                    <input type="text" v-model="buscar" @keyup="listarMantenimiento(1,buscar,condicion)" class="form-control" placeholder="Texto a buscar">
                    <button type="submit" @click="listarMantenimiento(1,buscar,condicion)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                    <button type="button" @click="GenerarPdf(buscar,condicion)" class="btn btn-danger float-right">
                      <i class="fa fa-file-pdf"></i>
                    </button>                    
                </div>
              </div>
              </div>
              <div class="table-responsive">
                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                  <thead>
                    <tr>
                      <th class="text-center">N°</th>
                      <th class="text-center">Fecha Registro</th>
                      <th class="text-center">Dispositivo</th>								    
                      <th class="text-center">Tipo Mantenimiento</th>
                      <th class="text-center">Fecha Próximo Mantenimiento</th>                              
                      <th class="text-center">Opciones</th>
                    </tr>
                  </thead>
                  <tbody v-if="registros.length > 0">
                    <tr v-for="(mantenimiento, index) in registros" :key="mantenimiento.id">
                      <td class="text-center text-muted" v-text="numeroRegistro(index)"></td>
                      <td class="text-center text-muted" style="font-weight: bold;" v-text="formatearFecha(mantenimiento.fecha_mantenimiento)"></td>
                      <td class="text-center text-muted">
                        <span class="badge bg-info"> {{mantenimiento.asignado}}</span><br>
                        <span class="badge bg-warning"> {{mantenimiento.codigo}}</span>-<span badge class="badge bg-warning"> {{mantenimiento.modelo}}</span>                        
                      </td>
                      <td class="text-center text-muted">
                        <div v-if="mantenimiento.tipo_mantenimiento === 'Preventivo'">
                          <span class="badge bg-primary" style="color: white; font-weight: bold;">Preventivo</span>
                        </div>
                        <div v-else-if="mantenimiento.tipo_mantenimiento === 'Correctivo'">
                          <span class="badge bg-danger" style="color: white; font-weight: bold;">Correctivo</span>
                        </div>
                        <div v-else>
                          <span class="badge bg-success" style="color: white; font-weight: bold;">Preventivo y Correctivo</span>
                        </div>   
                      </td>
                      <td class="text-center text-muted">
                        <span class="badge bg-danger" v-if="mantenimiento.fecha_mantenimiento_proximo === null">No hay fecha próxima</span>
                        <span class="badge bg-danger" v-else>{{ mantenimiento.fecha_mantenimiento_proximo }}</span>
                      </td>
                      <td class="text-center text-muted">
                        <button type="button" @click="verMantenimiento(mantenimiento.id)" class="btn btn-success btn-sm">
                          <i class="fa fa-eye"></i>
                        </button>
                        <button type="button" @click="pdfMantenimiento(mantenimiento.id)" class="btn btn-info btn-sm">
                          <i class="fa fa-file-pdf"></i>
                        </button>
                        <button type="button" @click="abrirModalFecha(mantenimiento)" class="btn btn-warning btn-sm">
                          <i class="fa fa-calendar" style="color: white;"></i>
                        </button>
                        <button type="button" @click="eliminarMantenimiento(mantenimiento.id)" class="btn btn-danger btn-sm">
                          <i class="fa fa-trash"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                  <tbody v-else>
                    <tr>
                      <td colspan="6" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay mantenimientos registrados</td>
                    </tr>
                  </tbody>
                </table>
              </div>
                <div class="d-block text-center card-footer">
                 <nav style="display:flex; justify-content:center;">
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
      </div>
  
      <!-- MODAL VER DETALLES -->
      <div ref="modalVer" class="modal fade" tabindex="-1" :class="{'mostrar' : modalVer}" role="dialog" aria-labelledby="myModalLabel" style="display: none;" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Detalles del Mantenimiento</h4>
              <button type="button" class="close" @click="cerrarModalVer">&times;</button>
            </div>
            <div class="modal-body" v-if="mantenimiento">
              <div class="row">
                <div class="col-md-6">
                  <h5>Información del Dispositivo</h5>
                  <p><strong>Código:</strong> {{ mantenimiento.codigo }}</p>
                  <p><strong>Marca:</strong> {{ mantenimiento.marca }}</p>
                  <p><strong>Modelo:</strong> {{ mantenimiento.modelo }}</p>
                  <p><strong>Categoría:</strong> {{ mantenimiento.categoria }}</p>
                </div>
                <div class="col-md-6">
                  <h5>Información del Mantenimiento</h5>
                  <p><strong>Tipo:</strong> {{ mantenimiento.tipo_mantenimiento }}</p>
                  <p><strong>Fecha Registro:</strong> {{ mantenimiento.fecha_mantenimiento }}</p>
                  <p><strong>Próximo Mantenimiento:</strong> {{ mantenimiento.fecha_mantenimiento_proximo }}</p>
                  <p><strong>Estado Inicial:</strong> {{ mantenimiento.estado_inicial }}</p>
                  <p><strong>Estado Final:</strong> {{ mantenimiento.estado_final }}</p>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-12">
                  <h5>Mantenimiento Preventivo</h5>
                  <div v-if="mantenimiento.mantenimiento_preventivo">
                    <ul>
                      <li v-for="(item, index) in JSON.parse(mantenimiento.mantenimiento_preventivo)" :key="index">
                        {{ item }}
                      </li>
                    </ul>
                  </div>
                  <p v-else>No se realizó mantenimiento preventivo</p>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-12">
                  <h5>Mantenimiento Correctivo</h5>
                  <div v-if="mantenimiento.mantenimiento_correctivo">
                    <ul>
                      <li v-for="(item, index) in JSON.parse(mantenimiento.mantenimiento_correctivo)" :key="index">
                        {{ item }}
                      </li>
                    </ul>
                  </div>
                  <p v-else>No se realizó mantenimiento correctivo</p>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-12">
                  <h5>Repuestos Utilizados</h5>
                  <div v-if="mantenimiento.repuestos && JSON.parse(mantenimiento.repuestos).length > 0">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Componente</th>
                          <th>Detalle/Código</th>
                          <th>Estado</th>
                        </tr>
                      </thead>
                      <tbody v-if="mantenimiento.repuestos && JSON.parse(mantenimiento.repuestos).length > 0">
                        <tr v-for="(repuesto, index) in JSON.parse(mantenimiento.repuestos)" :key="index">
                          <td>{{ repuesto.componente }}</td>
                          <td>{{ repuesto.detalle_codigo }}</td>
                          <td>{{ repuesto.estado_componente }}</td>
                        </tr>
                      </tbody>
                      <tbody v-else>
                        <tr>
                          <td colspan="3" style="text-align: center;">No se registraron repuestos en este mantenimiento</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <p v-else>No se registraron repuestos en este mantenimiento</p>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-12">
                  <h5>Observaciones Técnicas</h5>
                  <p>{{ mantenimiento.observaciones_tecnicas }}</p>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-12">
                  <h5>Recomendaciones</h5>
                  <p>{{ mantenimiento.recomendaciones }}</p>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="cerrarModalVer">Cerrar</button>
            </div>
          </div>
        </div>
      </div>

      <!-- MODAL EDITAR FECHA -->
      <div ref="modalFecha" class="modal fade modal-fecha-normal" tabindex="-1" :class="{'mostrar' : modalFecha}" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Editar fecha de registro</h4>
              <button type="button" class="btn-close" @click="cerrarModalFecha" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="card-body">
                  <form class="form-horizontal">
                    <div class="row">
                      <div class="col-md-12">
                        <legend class="text-condensedLight2">
                          <i class="zmdi zmdi-border-color"></i> &nbsp; Fecha Registro:
                          <input type="date" v-model="fechaRegistroEditar" class="form-control">
                        </legend>
                      </div>
                    </div>
                  </form>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" @click="actualizarFechaRegistro">Guardar</button>
              <button type="button" class="btn btn-secondary" @click="cerrarModalFecha">Cancelar</button>
            </div>
          </div>
        </div>
      </div>
        <div ref="modalLoading" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" v-show="loadingPdf">
        <div class="modal-dialog modal-dialog-centered" style="display:flex;align-items:center;justify-content:center; box-shadow: none; border: none;">
            <div class="modal-content" style="background:transparent !important;box-shadow:none !important;border:none !important;display:flex;align-items:center;justify-content:center;">
            <div class="spinner-circulo"></div>
            <div style="color:white;font-size:22px;font-weight:bold;margin-left:30px;">Generando PDF...</div>
            </div>
        </div>
        </div>
    </main>
  </template>
  
  <script>
  import Chart from 'chart.js';
  
  export default {
    props: ['ruta'],
    data() {
      return {
        loadingPdf: false,
        registros: [],
        modalVer: 0,
        modalFecha: 0,
        mantenimiento: null,
        mantenimientoFechaId: null,
        fechaRegistroEditar: '',
        condicion: '',
        buscar: '',
        estadisticas: {
          total_mantenimientos: 0,
          mantenimientos_preventivos: 0,
          mantenimientos_correctivos: 0,
          mantenimientos_mixtos: 0
        },
        maintenanceChart: null,
        pagination : {
          'total' : 0,
          'current_page' : 0,
          'per_page' : 0,
          'last_page' : 0,
          'from' : 0,
          'to' : 0,
        },
        offset : 3
      }
    },
    computed: {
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
      }
    },
    methods: {
      numeroRegistro(index) {
        return (this.pagination.from || 1) + index;
      },
      formatearFecha(fecha) {
        if (!fecha) return '';
        return String(fecha).substring(0, 10);
      },
      cargarEstadisticas() {
        let me = this;
        axios.get('/mantenimiento/estadisticas').then(function(response) {
          me.estadisticas = response.data.estadisticas;
          // Prepara los datos para Chart.js
          const labels = response.data.chartData.map(item => item.mes);
          const preventivos = response.data.chartData.map(item => item.preventivos);
          const correctivos = response.data.chartData.map(item => item.correctivos);
          const mixtos = response.data.chartData.map(item => item.mixtos);

          // Destruye el gráfico anterior si existe
          if (me.maintenanceChart) {
            me.maintenanceChart.destroy();
          }

          // Crea el nuevo gráfico
          const ctx = document.getElementById('maintenanceChart').getContext('2d');
          me.maintenanceChart = new Chart(ctx, {
            type: 'line',
            data: {
              labels: labels,
              datasets: [
                {
                  label: 'Preventivos',
                  backgroundColor: 'rgba(40,167,69,0.15)',
                  borderColor: '#28a745',
                  data: preventivos,
                  fill: false
                },
                {
                  label: 'Correctivos',
                  backgroundColor: 'rgba(255,193,7,0.15)',
                  borderColor: '#ffc107',
                  data: correctivos,
                  fill: false
                },
                {
                  label: 'Preventivo y Correctivo',
                  backgroundColor: '#16aaff',
                  borderColor: '#17a2b8',
                  data: mixtos,
                  fill: false
                }
              ]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              legend: { position: 'top' },
              scales: {
                yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }]
              }
            }
          });
        }).catch(function(error) {
          console.error('Error al cargar estadísticas:', error);
        });
      },
      listarMantenimiento(page, buscar, condicion) {
        let me = this;
        var url = '/mantenimiento?page=' + page + '&buscar=' + encodeURIComponent(buscar || '') + '&condicion=' + encodeURIComponent(condicion || '');
        axios.get(url).then(function (response) {
          var respuesta = response.data;
          me.registros = respuesta.mantenimientos.data;
          me.pagination = respuesta.pagination;
        })
        .catch(function (error) {
          console.log(error);
        });
      },
      cambiarPagina(page,buscar,condicion){
        let me = this;
        me.pagination.current_page = page;
        me.listarMantenimiento(page,buscar,condicion);
      },
      verMantenimiento(id) {
        let me = this;
        var url = '/mantenimiento/ver/' + id;
        axios.get(url).then(function (response) {
          var respuesta = response.data;
          me.mantenimiento = respuesta.mantenimiento;
          me.openModalVer();
        })
        .catch(function (error) {
          console.log(error);
        });
      },
      openModalVer() {
                const modalVer = this.$refs.modalVer;
                document.body.appendChild(modalVer);  // Moverlo al body
                modalVer.classList.add('mostrar');    // Mostrarlo con la clase 'mostrar'
                }, 
      cerrarModalVer(){                
                const modalVer = this.$refs.modalVer;
                modalVer.classList.remove('mostrar');
                this.tituloModal='';                
                this.listarMantenimiento(this.page,this.buscar,this.condicion);
            },
      abrirModalFecha(mantenimiento) {
        this.mantenimientoFechaId = mantenimiento.id;
        this.fechaRegistroEditar = this.formatearFecha(mantenimiento.fecha_mantenimiento);
        const modalFecha = this.$refs.modalFecha;
        document.body.appendChild(modalFecha);
        modalFecha.classList.add('mostrar');
      },
      cerrarModalFecha() {
        const modalFecha = this.$refs.modalFecha;
        modalFecha.classList.remove('mostrar');
        this.mantenimientoFechaId = null;
        this.fechaRegistroEditar = '';
      },
      actualizarFechaRegistro() {
        if (!this.fechaRegistroEditar) {
          Swal.fire('Fecha requerida', 'Seleccione una fecha de registro.', 'warning');
          return;
        }

        axios.put('/mantenimiento/actualizar-fecha', {
          id: this.mantenimientoFechaId,
          fecha_mantenimiento: this.fechaRegistroEditar
        }).then(() => {
          this.cerrarModalFecha();
          this.listarMantenimiento(this.pagination.current_page || 1, this.buscar, this.condicion);
          Swal.fire('Actualizado', 'La fecha de registro fue actualizada.', 'success');
        }).catch(error => {
          console.log(error);
          Swal.fire('Error', 'No se pudo actualizar la fecha de registro.', 'error');
        });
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
        const url = `/mantenimiento/pdf?buscar=${buscar}&condicion=${condicion}`;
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
      pdfMantenimiento(id) {
        this.loadingPdf = true;
        this.$nextTick(() => {
            const modal = this.$refs.modalLoading;
            if (modal) {
                document.body.appendChild(modal);
                modal.classList.add('mostrar');
            }
        });
        const url = `/mantenimientos/${id}/boleta-conformidad`;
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
      eliminarMantenimiento(id) {
        const swalWithBootstrapButtons = Swal.mixin({
          customClass: {
            confirmButton: 'btn2 btn-success',
            cancelButton: 'btn2 btn-danger'
          },
          buttonsStyling: false
        });
        
        swalWithBootstrapButtons.fire({
          title: '¿Está seguro de eliminar este mantenimiento?',
          text: "Esta acción no se puede revertir",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Sí, eliminar',
          cancelButtonText: 'No, cancelar',
          reverseButtons: true
        }).then((result) => {
          if (result.isConfirmed) {
            let me = this;
            axios.delete('/mantenimiento/eliminar', {
              data: { id: id }
            }).then(function (response) {
              me.listarMantenimiento(1, me.buscar, me.condicion);
              Swal.fire(
                'Eliminado!',
                'El registro ha sido eliminado con éxito.',
                'success'
              )
            }).catch(function (error) {
              console.log(error);
              Swal.fire(
                'Error!',
                'No se pudo eliminar el registro.',
                'error'
              )
            });
          }
        });
      }
    },
    mounted() {
      this.listarMantenimiento(1, '', '');
      this.cargarEstadisticas();
    }
  }
  </script>
  
  <style scoped>
    /* Estilos para el modal */
    .modal.mostrar {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100% !important;
      height: 100% !important;
      display: block !important;
      opacity: 1 !important;
      background: rgba(0, 0, 0, 0.5) !important;
      z-index: 99999 !important;
      overflow-y: auto !important;
    }

    .modal.mostrar .modal-dialog {
      position: relative !important;
      z-index: 100000 !important;
      margin: 5% auto !important;
    }

    .modal.mostrar .modal-content {
      position: relative !important;
      background-color: #1a1a1a !important;
      color: white !important;
      z-index: 100001 !important;
      border: none !important;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.5) !important;
    }

    .modal.mostrar .modal-header {
      background-color: #343a40;
      color: white;
      border-bottom: none;
      padding: 1rem;
    }

    .modal.mostrar .modal-header .close {
    color: #ffffff;
    background-color: #343a40;
    opacity: 1;
    font-size: 1.5rem;
    }

    .modal.mostrar .modal-body {
      background-color: #1a1a1a;
      color: white;
      padding: 1.5rem;
    }

    .modal.mostrar .modal-footer {
      justify-content: center;
      background-color: #343a40;
      border-top: none;
      padding: 1rem;
    }

    .modal-fecha-normal.mostrar {
      background: rgba(0, 0, 0, 0.5) !important;
    }

    .modal-fecha-normal.mostrar .modal-dialog {
      margin: 10% auto !important;
    }

    .modal-fecha-normal.mostrar .modal-content {
      background-color: #ffffff !important;
      color: #212529 !important;
      border: 1px solid rgba(0, 0, 0, 0.2) !important;
      border-radius: 0.3rem !important;
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .modal-fecha-normal.mostrar .modal-header {
      background-color: #ffffff !important;
      color: #212529 !important;
      border-bottom: 1px solid #dee2e6 !important;
    }

    .modal-fecha-normal.mostrar .modal-body {
      background-color: #ffffff !important;
      color: #212529 !important;
    }

    .modal-fecha-normal.mostrar .modal-footer {
      background-color: #ffffff !important;
      border-top: 1px solid #dee2e6 !important;
      justify-content: center !important;
    }

    .modal-fecha-normal.mostrar h4,
    .modal-fecha-normal.mostrar label {
      color: #212529 !important;
    }

    .modal.mostrar h5 {
      color: #ff6f00;
      border-bottom: 1px solid #ff6f00;
      padding-bottom: 5px;
      margin-bottom: 15px;
    }

    .modal.mostrar p {
      margin-bottom: 10px;
    }

    .modal.mostrar ul {
      list-style-type: none;
      padding-left: 0;
    }

    .modal.mostrar ul li {
      margin-bottom: 5px;
      padding-left: 20px;
      position: relative;
    }

    .modal.mostrar ul li:before {
      content: "•";
      color: #ff6f00;
      position: absolute;
      left: 0;
    }

    .modal.mostrar .table {
      color: white;
      background-color: #1a1a1a;
      margin-bottom: 0;
    }

    .modal.mostrar .table th {
      background-color: #343a40;
      border-color: #454d55;
      padding: 0.75rem;
    }

    .modal.mostrar .table td {
      border-color: #454d55;
      padding: 0.75rem;
    }

    /* Asegurar que el modal esté por encima de todo */
    .modal-backdrop {
      z-index: 99998 !important;
    }

    .modal-open {
      overflow: hidden;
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
  