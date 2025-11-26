<template>
    <main class="main">
    <section class="full-width header-well">
                    <div class="full-width header-well-icon">
                       <img src="/imagenes/icono.png" width="60" height="60" class="icono-fundi">
                    </div>
                    <div class="full-width header-well-text" style="text-align: center;">
                        <p class="text-GT Eesti Pro Display Bold">
                            DIRECTORIO INSTITUCIONAL DE LA SEDE
                        </p>
                    </div>
    </section>
    <div class="row">
        <div class="col-md-12">
             <div class="main-card mb-3 card">
                <div class="card-header"> DATOS DE CONTACTO
                    <div class="btn-actions-pane-right">
                        <div class="input-group">
                            <input type="text" v-model="buscar" @keyup="listarContacto(1,buscar)" class="form-control" placeholder="Texto a buscar">
                            <button type="submit" @click="listarContacto(1,buscar)" class="btn btn-primary"><i class="fa fa-search"></i> Buscar</button>
                            <button type="submit" @click="pdfContacto(buscar)" class="btn btn-danger"><i class="fa fa-file-pdf"></i></button>
                        </div>
                    </div>
                </div>
             <div class="table-responsive">
                <table class="align-middle mb-0 table table-borderless table-striped table-hover">
                        <thead>
                            <tr>                                
                                <th class="text-center">Nombre</th>
                                <th class="text-center">N° Interno</th>                            
                                <th class="text-center">Celular</th>
                                <th class="text-center">Correo</th>
                                <th class="text-center">Cargo</th>  
                                <th class="text-center">Área</th>  
                            </tr>
                        </thead>
                        <tbody v-if="arrayPersona.length > 0">
                            <tr v-for="personas in arrayPersona" :key="personas.id">
                                                                     
                                <td class="text-center text-muted" v-text="personas.nombre"></td>
                                <td class="text-center text-muted" v-text="personas.interno"></td>
                                <td class="text-center text-muted" v-text="personas.celular"></td>                                
                                <td class="text-center text-muted" v-text="personas.email"></td> 
                                <td class="text-center text-muted" v-text="personas.cargo"></td> 
                                <td class="text-center text-muted" v-text="personas.area"></td>      
                            </tr>                                
                        </tbody>
                        <tbody v-else>
                            <tr>
                                <td colspan="10" style="text-align: center;"><i class="fa fa-info-circle"></i> No hay contactos registrados</td>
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
import vSelect from 'vue-select';
export default {
data (){
    return {
        arrayPersona : [],
        errorMostrarMsjPedido : [],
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
        loadingPdf: false,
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
methods : {
    listarContacto (page,buscar){
        let me=this;
        var url= '/contacto?page=' + page + '&buscar='+ buscar;
        axios.get(url).then(function (response) {
            var respuesta= response.data;
            me.arrayPersona = respuesta.personas.data;
            me.pagination= respuesta.pagination;
        })
        .catch(function (error) {
            console.log(error);
        });
    },
    pdfContacto(buscar){
        this.loadingPdf = true;
        this.$nextTick(() => {
            const modal = this.$refs.modalLoading;
            if (modal) {
                document.body.appendChild(modal);
                modal.classList.add('mostrar');
            }
        });
        const url = `/contacto/pdf?buscar=${buscar}`;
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
    cambiarPagina(page,buscar){
        let me = this;
        //Actualiza la página actual
        me.pagination.current_page = page;
        //Envia la petición para visualizar la data de esa página
        me.listarContacto(page,buscar);
    },

},
mounted() {
    this.listarContacto(1,this.buscar);
}
}
</script>

<style scoped>
.modal.mostrar {
  display: block !important;
  opacity: 1 !important;
  background-color: rgba(60, 41, 41, 0.5) !important;
  z-index: 210000 !important;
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
