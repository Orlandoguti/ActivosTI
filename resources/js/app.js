require('./bootstrap');
require('./main');

window.Vue = require('vue');
window.$ = window.jQuery = require('jquery');

import Vue from 'vue'
import User from './Helpers/User'
window.User = User



Vue.component('dispositivo', require('./components/Dispositivo.vue').default);
Vue.component('accesorios', require('./components/Accesorios.vue').default);
Vue.component('asignacion', require('./components/Asignacion.vue').default);
Vue.component('cliente', require('./components/Cliente.vue').default);
Vue.component('user', require('./components/User.vue').default);
Vue.component('mantenimiento', require('./components/Mantenimiento.vue').default);
Vue.component('contactos', require('./components/Contacto.vue').default);
Vue.component('herramienta', require('./components/Herramienta.vue').default);
Vue.component('dashboard', require('./components/Dashboard.vue').default);
Vue.component('home', require('./components/Home.vue').default);
Vue.component('import-excel', require('./components/Importacion.vue').default);
Vue.component('boleta-activos', require('./components/BoletaActivos.vue').default);

const app = new Vue({
    el: '#app',
    data: {
      menu: 0 // Establecer el valor inicial de menu
    },
  });

  
//Salir
$('.btn-exit').on('click', function(){
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            cancelButton: 'btn2 btn-danger',
            confirmButton: 'btn2 btn-info'
        },
        buttonsStyling: false
    });

    swalWithBootstrapButtons.fire({
        title: 'Salir!',
        text: 'Quieres salir del sistema y cerrar la sesi車n actual',
        imageUrl: './fonts/exit-icon.png',
        showCancelButton: true,
        cancelButtonText: 'No, Salir!',
        confirmButtonText: 'Si, Salir!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'logout';

            Swal.fire(
                'Sesion Cerrada!',
                'Gracias Por Ingresar al Sistema',
                'success'
            );
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // El usuario cancel車 la acci車n
        }
    });
});

// Actualizar el conteo cada minuto
setTimeout(() => {
    actualizarAlertaMantenimiento();
    cargarMantenimientos();
}, 2000); // 3000 milisegundos = 3 segundos
    
// --- ALERTA DE MANTENIMIENTOS GLOBALES Y MODAL ---
function actualizarAlertaMantenimiento() {
    fetch('/dispositivo/proximos-mantenimientos')
        .then(res => res.json())
        .then(data => {
            var cantidad = data.total || 0;
            var btn = document.getElementById('btn-alerta-mantenimiento');
            var noti = document.getElementById('notificacion-mantenimiento');
            console.log('Mantenimientos encontrados:', cantidad, data.dispositivos);
            if (btn && noti) {
                if (cantidad > 0) {
                    btn.style.display = 'inline-block';
                    noti.textContent = cantidad;
                } else {
                    btn.style.display = 'none';
                }
            }
        });
}

function cargarMantenimientos() {
    let tbody = document.querySelector('#tablaMantenimientos tbody');
    if (tbody) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">Cargando...</td></tr>';
    }
    fetch('/dispositivo/proximos-mantenimientos?ts=' + new Date().getTime())
        .then(res => res.json())
        .then(data => {
            if (!tbody) return;
            tbody.innerHTML = '';
            if (data && data.dispositivos && data.dispositivos.length > 0) {
                data.dispositivos.forEach(d => {
                    let fila = `<tr>
                        <td class='text-center text-muted'><img class='rounded-circle' src='/imagenes/dispositivos/${d.imagen} ? '/imagenes/dispositivos/producto.png' : '/imagenes/dispositivos/${d.imagen}' width='50' height='50'></td>
                        <td class='text-center text-muted'>${d.ncategoria || ''}</td>
                        <td class='text-center text-muted'>${d.marca || ''}</td>
                        <td class='text-center text-muted'>${d.asignado ? d.asignado : 'Sin Asignar' || ''}</td>
                       <td class='text-center'>
                        ${d.fecha_mantenimiento_proximo 
                            ? `<span class="badge bg-danger">${d.fecha_mantenimiento_proximo}</span>` 
                            : ''}
                        </td>
                    </tr>`;
                    tbody.innerHTML += fila;
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay dispositivos pr車ximos a mantenimiento</td></tr>';
            }
        });
}

function abrirModalMantenimientos() {
    cargarMantenimientos();
    actualizarAlertaMantenimiento();
}

window.actualizarAlertaMantenimiento = actualizarAlertaMantenimiento;
window.cargarMantenimientos = cargarMantenimientos;

document.addEventListener('DOMContentLoaded', function() {
    actualizarAlertaMantenimiento();
    var modal = document.getElementById('modalMantenimientos');
    if (modal) {
        modal.addEventListener('show.bs.modal', abrirModalMantenimientos);
        modal.addEventListener('hidden.bs.modal', function() {
            actualizarAlertaMantenimiento();
        });
    }
});

