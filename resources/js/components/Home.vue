<template>
<main class="main">
  <ol class="breadcrumb">
        
    </ol>


	<!-- pageContent -->
	<section class="">
		<section class="full-width">
       <div width=100% style="text-align: center;"> 
			<img src="/imagenes/Captura.png" width="300" class="logofundi" style="border-radius: 0px;">
      </div>
			<!-- TimeLine -->
			<div id="timeline-c" class="timeline-c">
				<div class="timeline-c-box">
	                  <div class="timeline-c-box-icon bg-primary">
	                    <i class="zmdi zmdi-library"></i>
	                </div>
	                <div class="timeline-c-box-content">
	                    <h4 class="text-center text-GT Eesti Pro Display Bold">Dashboard</h4>
	                    <p class="text-GT Eesti Pro Display Light">
	                    	- Total de activos TI registrados<br>
							- Porcentaje de activos en uso vs. en desuso<br>
							- Activos por categoría (PCs, laptops, servidores, redes, móviles, etc.)<br>
							- Estado general (buen estado, en mantenimiento, obsoletos)
	                    </p>
	                    <span class="timeline-date"><i class="zmdi zmdi-calendar-note zmdi-hc-fw"></i><span v-text="fechaActual"></span></span>
	                </div>
	            </div>
				<div class="timeline-c-box">
	              <div class="timeline-c-box-icon bg-primary">
	                    <i class="zmdi zmdi-library"></i>
	                </div>
	                <div class="timeline-c-box-content">
	                    <h4 class="text-center text-GT Eesti Pro Display Bold">Directorio de Contactos</h4>
	                    <p class="text-GT Eesti Pro Display Light">
	                    	Accede a la información de correo electrónico, interno del personal, lo que te permite organizar, buscar y gestionar los datos de manera eficiente.
						</p>
                        
	                    <span class="timeline-date"><i class="zmdi zmdi-calendar-note zmdi-hc-fw"></i><span v-text="fechaActual"></span></span>
	                </div>
	            </div>
	            <div class="timeline-c-box">
	                  <div class="timeline-c-box-icon bg-primary">
	                    <i class="zmdi zmdi-library"></i>
	                </div>
	                <div class="timeline-c-box-content">
	                    <h4 class="text-center text-GT Eesti Pro Display Bold">Asignación de Activos</h4>
	                    <p class="text-GT Eesti Pro Display Light">
	                    - Activos por usuario/area <br>
						- Porcentaje asignado vs. en stock <br>
                        - Historial de asignaciones (últimos 6-12 meses)
						
	                    </p>
	                    <span class="timeline-date"><i class="zmdi zmdi-calendar-note zmdi-hc-fw"></i><span v-text="fechaActual"></span></span>
	                </div>
	            </div>
	            <div class="timeline-c-box">
	                  <div class="timeline-c-box-icon bg-primary">
	                    <i class="zmdi zmdi-library"></i>
	                </div>
	                <div class="timeline-c-box-content">
	                    <h4 class="text-GT Eesti Pro Display Bold">Ubicación de los Activos</h4>
	                    <p class="text-GT Eesti Pro Display Light">
	                	 - Mapa o tabla por sede/area/oficina <br>
                         - Cantidad de activos por ubicación
	                    </p>
	                    <span class="timeline-date"><i class="zmdi zmdi-calendar-note zmdi-hc-fw"></i><span v-text="fechaActual"></span></span>
	                </div>
	            </div>
                 <div class="timeline-c-box">
	              <div class="timeline-c-box-icon bg-primary">
	                    <i class="zmdi zmdi-library"></i>
	                </div>
	                <div class="timeline-c-box-content">
	                    <h4 class="text-GT Eesti Pro Display Bold">Dispositivos</h4>
	                    <p class="text-GT Eesti Pro Display Light">
	                    Cada dispositivo es identificado mediante un código QR, lo que permite su control, monitoreo y resguardo de forma eficiente.

	                    </p>
	                    <span class="timeline-date"><i class="zmdi zmdi-calendar-note zmdi-hc-fw"></i><span v-text="fechaActual"></span></span>
	                </div>
	            </div>
                 <div class="timeline-c-box">
	                  <div class="timeline-c-box-icon bg-primary">
	                    <i class="zmdi zmdi-library"></i>
	                </div>
	                <div class="timeline-c-box-content">
	                    <h4 class="text-GT Eesti Pro Display Bold">Alertas o Riesgos</h4>
						<p class="text-GT Eesti Pro Display Light">
						- Activos sin auditoría reciente <br>
						- Activos sin asignar <br>
						- Activos sin respaldo <br>	    
						</p>
	                    <span class="timeline-date"><i class="zmdi zmdi-calendar-note zmdi-hc-fw"></i><span v-text="fechaActual"></span></span>
	                </div>
	            </div>
			</div>
             <footer class="datos" >
            <div class="">
	                    <i class="zmdi zmdi-whatsapp">
                        </i>
              <span>  Unifranz TI</span>
              <p> </p>
              <p></p>
              
                        <span>&copy; 2025 Unifranz - Todos los derechos reservados</span>
	                </div>
        </footer>
		</section>
       
	</section>
</main>
</template>
<script>
    export default {
        data (){
            return {
                fechaActual:[],
            }
        },
        methods : {
            getfecha(){
                let me=this;
                var url= '/home';
                axios.get(url).then(function (response) {
                    var respuesta= response.data;
                    me.fechaActual = respuesta.fechaActual;
                })
                .catch(function (error) {
                    console.log(error);
                });
            }
            
        },
        mounted() {
            this.getfecha();
          
        }
    }
</script>
<style scoped>    
.datos{
    text-align: center;
}

</style>


