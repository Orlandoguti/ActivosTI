$(document).ready(() => {

    $('.btn-open-options').click(function () {
        $('.ui-theme-settings').toggleClass('settings-open');
    });

    $('.close-sidebar-btn').click(function () {

        var classToSwitch = $(this).attr('data-class');
        var containerElement = '.app-container';
        $(containerElement).toggleClass(classToSwitch);

        var closeBtn = $(this);

        if (closeBtn.hasClass('is-active')) {
            closeBtn.removeClass('is-active');

        } else {
            closeBtn.addClass('is-active');
        }

        // Mostrar u ocultar el avatar al abrir/cerrar la barra lateral
        if ($(containerElement).hasClass('sidebar-collapsed')) {
            // Si la barra lateral está colapsada, ocultar el avatar
            $('#user-figure').fadeOut();
        } else {
            // Si la barra lateral está abierta, mostrar el avatar
            $('#user-figure').fadeIn();
        }
    });

    $('.switch-container-class').on('click', function () {

        var classToSwitch = $(this).attr('data-class');
        var containerElement = '.app-container';
        $(containerElement).toggleClass(classToSwitch);

        $(this).parent().find('.switch-container-class').removeClass('active');
        $(this).addClass('active');
    });

    $('.switch-theme-class').on('click', function () {

        var classToSwitch = $(this).attr('data-class');
        var containerElement = '.app-container';

        if (classToSwitch == 'body-tabs-line') {
            $(containerElement).removeClass('body-tabs-shadow');
            $(containerElement).addClass(classToSwitch);
        }

        if (classToSwitch == 'body-tabs-shadow') {
            $(containerElement).removeClass('body-tabs-line');
            $(containerElement).addClass(classToSwitch);
        }

        $(this).parent().find('.switch-theme-class').removeClass('active');
        $(this).addClass('active');
    });

    $('.switch-header-cs-class').on('click', function () {
        var classToSwitch = $(this).attr('data-class');
        var containerElement = '.app-header';

        $('.switch-header-cs-class').removeClass('active');
        $(this).addClass('active');

        $(containerElement).attr('class', 'app-header');
        $(containerElement).addClass('header-shadow ' + classToSwitch);
    });

    $('.switch-sidebar-cs-class').on('click', function () {
        var classToSwitch = $(this).attr('data-class');
        var containerElement = '.app-sidebar';

        $('.switch-sidebar-cs-class').removeClass('active');
        $(this).addClass('active');

        $(containerElement).attr('class', 'app-sidebar');
        $(containerElement).addClass('sidebar-shadow ' + classToSwitch);
    });

});

// Perfect Scrollbar

import PerfectScrollbar from 'perfect-scrollbar';

$(document).ready(() => {

    setTimeout(function () {

        if ($(".scrollbar-container")[0]) {

            $('.scrollbar-container').each(function () {
                const ps = new PerfectScrollbar($(this)[0], {
                    wheelSpeed: 2,
                    wheelPropagation: false,
                    minScrollbarLength: 20
                });
            });

            const ps = new PerfectScrollbar('.scrollbar-sidebar', {
                wheelSpeed: 2,
                wheelPropagation: false,
                minScrollbarLength: 20
            });

        }

    }, 1000);
});


import $ from "jquery";
import * as bootstrap from 'bootstrap';
import 'metismenu';

// Stylesheets

$(document).ready(() => {

    // Sidebar Menu

    setTimeout(function () {
        $(".vertical-nav-menu").metisMenu();
    }, 100);

    // Search wrapper trigger

    $('.search-icon').click(function () {
        $(this).parent().parent().addClass('active');
    });

    $('.search-wrapper .btn-close').click(function () {
        $(this).parent().removeClass('active');
    });

    // Stop Bootstrap 5 Dropdown for closing on click inside

    $('.dropdown-menu').on('click', function (event) {
        var events = $._data(document, 'events') || {};
        events = events.click || [];
        for (var i = 0; i < events.length; i++) {
            if (events[i].selector) {

                if ($(event.target).is(events[i].selector)) {
                    events[i].handler.call(event.target, event);
                }

                $(event.target).parents(events[i].selector).each(function () {
                    events[i].handler.call(this, event);
                });
            }
        }
        event.stopPropagation(); //Always stop propagation
    });

    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // BS5 Tooltips

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    $('.mobile-toggle-nav').click(function () {
        $(this).toggleClass('is-active');
        $('.app-container').toggleClass('sidebar-mobile-open');
    });

    $('.mobile-toggle-header-nav').click(function () {
        $(this).toggleClass('active');
        $('.app-header__content').toggleClass('header-mobile-open');
    });

    // Responsive

    var resizeClass = function () {
        var win = document.body.clientWidth;
        if (win < 1250) {
            $('.app-container').addClass('closed-sidebar-mobile closed-sidebar');
        } else {
            $('.app-container').removeClass('closed-sidebar-mobile closed-sidebar');
        }
    };

    $(window).on('resize', function () {
        resizeClass();
    });

    resizeClass();

    // Función para mostrar/ocultar el avatar del usuario
    function toggleUserFigure() {
        var appContainer = document.querySelector('.app-container');
        var appSidebar = document.querySelector('.app-sidebar');
        var userFigure = document.getElementById('user-figure');

        // Si es móvil (<768px), no hacer nada
        if (window.innerWidth < 768) {
            if (userFigure) userFigure.style.display = '';
            return;
        }

        if (appContainer && appSidebar && userFigure) {
            // Si está cerrado pero el mouse está sobre el sidebar, mostrar
            if (
                appContainer.classList.contains('closed-sidebar') &&
                !appSidebar.matches(':hover')
            ) {
                userFigure.style.display = 'none';
            } else {
                userFigure.style.display = '';
            }
        }
    }

    // Ejecuta al cargar
    toggleUserFigure();

    // Observa cambios de clase en el contenedor
    var appContainer = document.querySelector('.app-container');
    if (appContainer) {
        var observer = new MutationObserver(toggleUserFigure);
        observer.observe(appContainer, { attributes: true, attributeFilter: ['class'] });
    }

    // Observa el hover del sidebar
    var appSidebar = document.querySelector('.app-sidebar');
    if (appSidebar) {
        appSidebar.addEventListener('mouseenter', toggleUserFigure);
        appSidebar.addEventListener('mouseleave', toggleUserFigure);
    }

    // También escucha el resize de la ventana
    window.addEventListener('resize', toggleUserFigure);
});


