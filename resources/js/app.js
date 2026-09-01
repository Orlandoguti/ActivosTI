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
Vue.component('importacion-activos', require('./components/ImportacionActivos.vue').default);
Vue.component('boleta-activos', require('./components/BoletaActivos.vue').default);
Vue.component('backups', require('./components/Backups.vue').default);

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
        text: 'Quieres salir del sistema y cerrar la sesi��n actual',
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
            // El usuario cancel�� la acci��n
        }
    });
});

// Actualizar el conteo cada minuto
setTimeout(() => {
    actualizarAlertaMantenimiento();
    cargarMantenimientos();
}, 2000); // 3000 milisegundos = 3 segundos
    
// --- ALERTA DE MANTENIMIENTOS GLOBALES Y MODAL ---
let mantenimientosModal = [];
let paginaMantenimientos = 1;
let porPaginaMantenimientos = 10;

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

function renderizarMantenimientos() {
    let tbody = document.querySelector('#tablaMantenimientos tbody');
    let paginacion = document.getElementById('paginacionMantenimientos');
    let resumen = document.getElementById('mantenimientosResumen');

    if (!tbody) return;

    tbody.innerHTML = '';
    if (paginacion) paginacion.innerHTML = '';

    if (!mantenimientosModal.length) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay dispositivos próximos a mantenimiento</td></tr>';
        if (resumen) resumen.textContent = '';
        return;
    }

    let totalPaginas = Math.ceil(mantenimientosModal.length / porPaginaMantenimientos);
    if (paginaMantenimientos > totalPaginas) paginaMantenimientos = totalPaginas;

    let inicio = (paginaMantenimientos - 1) * porPaginaMantenimientos;
    let fin = inicio + porPaginaMantenimientos;
    let dispositivosPagina = mantenimientosModal.slice(inicio, fin);

    dispositivosPagina.forEach(d => {
        let imagen = d.imagen_url || '/imagenes/dispositivos/producto.png';
        let fila = `<tr>
            <td class='text-center text-muted'><img class='rounded-circle' src='${imagen}' width='50' height='50' onerror="this.onerror=null;this.src='/imagenes/dispositivos/producto.png';"></td>
            <td class='text-center text-muted'>${d.ncategoria || ''}</td>
            <td class='text-center text-muted'>${d.marca || ''}</td>
            <td class='text-center text-muted'>${d.asignado ? d.asignado : 'Sin Asignar'}</td>
            <td class='text-center'>${d.fecha_mantenimiento_proximo ? `<span class="badge bg-danger">${d.fecha_mantenimiento_proximo}</span>` : ''}</td>
        </tr>`;
        tbody.innerHTML += fila;
    });

    if (resumen) {
        resumen.textContent = `Mostrando ${inicio + 1} a ${Math.min(fin, mantenimientosModal.length)} de ${mantenimientosModal.length}`;
    }

    if (!paginacion) return;

    let botonAnterior = `<li class="page-item ${paginaMantenimientos === 1 ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${paginaMantenimientos - 1}">Ant</a>
    </li>`;
    let botones = '';
    paginasVisiblesMantenimientos(totalPaginas).forEach(pagina => {
        if (pagina === '...') {
            botones += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            return;
        }

        botones += `<li class="page-item ${pagina === paginaMantenimientos ? 'active' : ''}">
            <a class="page-link" href="#" data-page="${pagina}">${pagina}</a>
        </li>`;
    });
    let botonSiguiente = `<li class="page-item ${paginaMantenimientos === totalPaginas ? 'disabled' : ''}">
        <a class="page-link" href="#" data-page="${paginaMantenimientos + 1}">Sig</a>
    </li>`;

    paginacion.innerHTML = botonAnterior + botones + botonSiguiente;
}

function paginasVisiblesMantenimientos(totalPaginas) {
    let paginas = [];

    for (let pagina = 1; pagina <= totalPaginas; pagina++) {
        let esPrimeraOUltima = pagina === 1 || pagina === totalPaginas;
        let cercaActual = Math.abs(pagina - paginaMantenimientos) <= 2;

        if (esPrimeraOUltima || cercaActual) {
            paginas.push(pagina);
        }
    }

    return paginas.reduce((resultado, pagina, index) => {
        if (index > 0 && pagina - paginas[index - 1] > 1) {
            resultado.push('...');
        }

        resultado.push(pagina);
        return resultado;
    }, []);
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
            mantenimientosModal = data && data.dispositivos ? data.dispositivos : [];
            paginaMantenimientos = 1;
            renderizarMantenimientos();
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
    var selectPorPagina = document.getElementById('mantenimientosPorPagina');
    var paginacion = document.getElementById('paginacionMantenimientos');

    if (selectPorPagina) {
        selectPorPagina.addEventListener('change', function() {
            porPaginaMantenimientos = parseInt(this.value, 10);
            paginaMantenimientos = 1;
            renderizarMantenimientos();
        });
    }

    if (paginacion) {
        paginacion.addEventListener('click', function(event) {
            event.preventDefault();
            let link = event.target.closest('a[data-page]');
            if (!link || link.parentElement.classList.contains('disabled')) return;

            paginaMantenimientos = parseInt(link.dataset.page, 10);
            renderizarMantenimientos();
        });
    }

    if (modal) {
        modal.addEventListener('show.bs.modal', abrirModalMantenimientos);
        modal.addEventListener('hidden.bs.modal', function() {
            actualizarAlertaMantenimiento();
        });
    }
});

