<template>
    <div class="container-fluid">
        <section class="full-width header-well">
                         
                          
                         <div style="display: flex;justify-content: center;align-items: center;">
                              <img src="/imagenes/icono.png" width="150px" height="84px" class="icono-fundi" style=" margin-top: 0px;">
                             <p style="font-size: 25px;font-family: Roboto;margin-top: 0px;margin-right: 0px;margin-bottom: 0px;margin-left: 0px;">
                              <span>Seccion de Importacion de Usuarios (Excel)</span>
                             </p>
                              <img src="/imagenes/icono.png" width="150px" height="84px" class="icono-fundi">
                         </div>
                     </section>
        <form id="mainFormUsers">
         <div class="form-group-row" style=" text-align: center;  background-color: coral;  color: white;  padding: 5px;">
            <h2>Subir Usuarios (Excel)</h2>
         </div>

        <div class="form-group-row" style="display: flex;text-align: center;margin-top: 2%;justify-content: center;align-content: center;">
        <div class="col-sm-10">
            <input type="file" name="select_users_file"  accept=".XLSX, .CSV" class="form-control">
        </div>
    </div>
    <br>
    <div style=" display: flex; justify-content: center;">
    <button name="upload" @click.prevent="saveExcelUser" style=" border-radius: 5px; background-color: coral; color: white; padding: 1%; border: solid 1px;">Subir Horarios Excel</button>
    </div>
    </form>
    </div>
</template>

<script>
export default {
    data(){
        return {
        }
    },
    methods: {
        saveExcelUser: function(){
            
            var $mainFormUsers = $('#mainFormUsers')
                 var data = new FormData(mainFormUsers);
                 axios.post( '/users/import_excel',data).then(function(){
                    Swal.fire(
                            'Registrado!',
                            'El Archivo se ha sido registrado con éxito.',
                            'success'
                            )
                })
                .catch(function(){
                    Swal.fire(
                            'Error!',
                            'Revise el Archivo.',
                            'warning'
                            )
                });
        },
        
    }
};
</script>