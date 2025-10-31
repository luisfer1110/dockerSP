/**
 * IndustriaSP - Panel de Administración
 * JavaScript personalizado para funcionalidades específicas
 */

$(document).ready(function() {
    
    // Inicializar componentes del dashboard
    initDashboard();
    
    // Configurar eventos de navegación
    setupNavigation();
    
    // Configurar tooltips y popovers
    setupTooltips();
    
    // Configurar actualizaciones en tiempo real
    setupRealTimeUpdates();
    
});

/**
 * Inicializar componentes del dashboard
 */
function initDashboard() {
    
    // Configurar gráfico de ventas mensuales
    if ($('#salesChart').length) {
        initSalesChart();
    }
    
    // Configurar gráfico de productos más vendidos
    if ($('#topProductsChart').length) {
        initTopProductsChart();
    }
    
    // Animar contadores de KPIs
    animateCounters();
    
    // Configurar tabla de actividad reciente
    if ($('#recentActivityTable').length) {
        initRecentActivityTable();
    }
}

/**
 * Configurar eventos de navegación
 */
function setupNavigation() {
    
    // Manejar clicks en el menú lateral
    $('.main-menu a').on('click', function(e) {
        var href = $(this).attr('href');
        
        // Si es un enlace interno (#), prevenir comportamiento por defecto
        if (href && href.startsWith('#')) {
            e.preventDefault();
            
            // Remover clase activa de todos los elementos
            $('.main-menu li').removeClass('active');
            
            // Agregar clase activa al elemento clickeado
            $(this).closest('li').addClass('active');
            
            // Simular carga de contenido (aquí se conectaría con Laravel)
            loadContent(href.substring(1));
        }
    });
    
    // Manejar logout
    $('a[href="#logout"]').on('click', function(e) {
        e.preventDefault();
        
        Swal.fire({
            title: '¿Cerrar sesión?',
            text: '¿Estás seguro de que deseas cerrar tu sesión?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2c5aa0',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cerrar sesión',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Aquí se haría la llamada al endpoint de logout de Laravel
                window.location.href = '/admin/logout';
            }
        });
    });
}

/**
 * Configurar tooltips y popovers
 */
function setupTooltips() {
    
    // Inicializar tooltips de Bootstrap
    $('[data-toggle="tooltip"]').tooltip();
    
    // Inicializar popovers
    $('[data-toggle="popover"]').popover();
    
    // Tooltip personalizado para KPIs
    $('.kpi-tile').tooltip({
        placement: 'top',
        title: function() {
            return 'Actualizado hace ' + $(this).data('last-update') + ' minutos';
        }
    });
}

/**
 * Configurar actualizaciones en tiempo real
 */
function setupRealTimeUpdates() {
    
    // Actualizar KPIs cada 5 minutos
    setInterval(function() {
        updateKPIs();
    }, 300000); // 5 minutos
    
    // Actualizar actividad reciente cada 2 minutos
    setInterval(function() {
        updateRecentActivity();
    }, 120000); // 2 minutos
    
    // Actualizar notificaciones cada minuto
    setInterval(function() {
        updateNotifications();
    }, 60000); // 1 minuto
}

/**
 * Inicializar gráfico de ventas mensuales
 */
function initSalesChart() {
    
    var ctx = document.getElementById('salesChart').getContext('2d');
    
    // Datos de ejemplo (en producción vendrían del backend)
    var salesData = {
        labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'],
        datasets: [{
            label: 'Ventas Mensuales',
            data: [120000, 150000, 180000, 140000, 200000, 175000],
            backgroundColor: 'rgba(44, 90, 160, 0.1)',
            borderColor: '#2c5aa0',
            borderWidth: 2,
            fill: true,
            tension: 0.4
        }]
    };
    
    new Chart(ctx, {
        type: 'line',
        data: salesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
}

/**
 * Inicializar gráfico de productos más vendidos
 */
function initTopProductsChart() {
    
    var ctx = document.getElementById('topProductsChart').getContext('2d');
    
    // Datos de ejemplo
    var productsData = {
        labels: ['Mezcladora Industrial', 'Horno Convección', 'Cortadora Automática', 'Empacadora', 'Selladora'],
        datasets: [{
            data: [35, 25, 20, 12, 8],
            backgroundColor: [
                '#2c5aa0',
                '#34495e',
                '#7f8c8d',
                '#95a5a6',
                '#bdc3c7'
            ]
        }]
    };
    
    new Chart(ctx, {
        type: 'doughnut',
        data: productsData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

/**
 * Animar contadores de KPIs
 */
function animateCounters() {
    
    $('.kpi-number').each(function() {
        var $this = $(this);
        var target = parseInt($this.text().replace(/[^0-9]/g, ''));
        
        $({ counter: 0 }).animate({ counter: target }, {
            duration: 2000,
            easing: 'swing',
            step: function() {
                $this.text(Math.ceil(this.counter).toLocaleString());
            },
            complete: function() {
                $this.text(target.toLocaleString());
            }
        });
    });
}

/**
 * Inicializar tabla de actividad reciente
 */
function initRecentActivityTable() {
    
    $('#recentActivityTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
        },
        "pageLength": 5,
        "lengthChange": false,
        "searching": false,
        "info": false,
        "ordering": false,
        "columnDefs": [
            { "width": "20%", "targets": 0 },
            { "width": "50%", "targets": 1 },
            { "width": "30%", "targets": 2 }
        ]
    });
}

/**
 * Cargar contenido dinámico
 */
function loadContent(section) {
    
    // Mostrar indicador de carga
    showLoadingIndicator();
    
    // Simular carga de contenido (en producción sería una llamada AJAX)
    setTimeout(function() {
        
        var content = getContentForSection(section);
        $('#main-content .section-box .box-content').html(content);
        
        // Ocultar indicador de carga
        hideLoadingIndicator();
        
        // Actualizar breadcrumb
        updateBreadcrumb(section);
        
    }, 500);
}

/**
 * Obtener contenido para una sección específica
 */
function getContentForSection(section) {
    
    var contents = {
        'dashboard': getDashboardContent(),
        'productos': getProductsContent(),
        'cotizaciones': getQuotesContent(),
        'pedidos': getOrdersContent(),
        'clientes': getClientsContent(),
        'inventario': getInventoryContent(),
        'reportes': getReportsContent(),
        'configuracion': getConfigContent()
    };
    
    return contents[section] || '<p>Contenido no encontrado para la sección: ' + section + '</p>';
}

/**
 * Actualizar KPIs
 */
function updateKPIs() {
    
    // En producción, esto haría una llamada AJAX al backend
    $.ajax({
        url: '/admin/api/kpis',
        method: 'GET',
        success: function(data) {
            
            $('#activeProducts .kpi-number').text(data.activeProducts);
            $('#pendingQuotes .kpi-number').text(data.pendingQuotes);
            $('#ordersInProcess .kpi-number').text(data.ordersInProcess);
            $('#monthlySales .kpi-number').text('$' + data.monthlySales.toLocaleString());
            
            // Actualizar timestamp
            $('.kpi-tile').attr('data-last-update', '0');
        },
        error: function() {
            console.log('Error al actualizar KPIs');
        }
    });
}

/**
 * Actualizar actividad reciente
 */
function updateRecentActivity() {
    
    // En producción, esto haría una llamada AJAX al backend
    $.ajax({
        url: '/admin/api/recent-activity',
        method: 'GET',
        success: function(data) {
            
            var table = $('#recentActivityTable').DataTable();
            table.clear();
            
            data.forEach(function(activity) {
                table.row.add([
                    activity.time,
                    activity.description,
                    activity.user
                ]);
            });
            
            table.draw();
        },
        error: function() {
            console.log('Error al actualizar actividad reciente');
        }
    });
}

/**
 * Actualizar notificaciones
 */
function updateNotifications() {
    
    // En producción, esto haría una llamada AJAX al backend
    $.ajax({
        url: '/admin/api/notifications',
        method: 'GET',
        success: function(data) {
            
            var notificationCount = data.unread || 0;
            
            if (notificationCount > 0) {
                $('.notification-badge').text(notificationCount).show();
            } else {
                $('.notification-badge').hide();
            }
        },
        error: function() {
            console.log('Error al actualizar notificaciones');
        }
    });
}

/**
 * Mostrar indicador de carga
 */
function showLoadingIndicator() {
    
    var loader = '<div class="text-center" style="padding: 50px;"><i class="fa fa-spinner fa-spin fa-3x text-primary"></i><br><br><p>Cargando...</p></div>';
    $('#main-content .section-box .box-content').html(loader);
}

/**
 * Ocultar indicador de carga
 */
function hideLoadingIndicator() {
    
    // El contenido se reemplaza en loadContent()
}

/**
 * Actualizar breadcrumb
 */
function updateBreadcrumb(section) {
    
    var sectionNames = {
        'dashboard': 'Dashboard',
        'productos': 'Productos',
        'cotizaciones': 'Cotizaciones',
        'pedidos': 'Pedidos',
        'clientes': 'Clientes',
        'inventario': 'Inventario',
        'reportes': 'Reportes',
        'configuracion': 'Configuración'
    };
    
    var sectionName = sectionNames[section] || section;
    
    $('.page-title h3').text(sectionName);
    $('.breadcrumb li:last-child').text(sectionName);
}

// Funciones para obtener contenido de cada sección (placeholder)
function getDashboardContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Dashboard de IndustriaSP</h4>
                <p>Bienvenido al panel de administración. Aquí puedes ver un resumen de las actividades más importantes.</p>
            </div>
        </div>
    `;
}

function getProductsContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Gestión de Productos</h4>
                <p>Administra el catálogo de equipos industriales para la industria alimentaria.</p>
                <button class="btn btn-primary"><i class="fa fa-plus"></i> Nuevo Producto</button>
            </div>
        </div>
    `;
}

function getQuotesContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Gestión de Cotizaciones</h4>
                <p>Administra las cotizaciones de clientes y genera presupuestos.</p>
                <button class="btn btn-primary"><i class="fa fa-plus"></i> Nueva Cotización</button>
            </div>
        </div>
    `;
}

function getOrdersContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Gestión de Pedidos</h4>
                <p>Administra los pedidos de clientes y su estado de producción.</p>
                <button class="btn btn-primary"><i class="fa fa-plus"></i> Nuevo Pedido</button>
            </div>
        </div>
    `;
}

function getClientsContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Gestión de Clientes</h4>
                <p>Administra la base de datos de clientes y sus contactos.</p>
                <button class="btn btn-primary"><i class="fa fa-plus"></i> Nuevo Cliente</button>
            </div>
        </div>
    `;
}

function getInventoryContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Gestión de Inventario</h4>
                <p>Controla el stock de materiales y componentes para la producción.</p>
                <button class="btn btn-primary"><i class="fa fa-plus"></i> Nuevo Item</button>
            </div>
        </div>
    `;
}

function getReportsContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Reportes y Análisis</h4>
                <p>Genera reportes de ventas, producción y análisis de negocio.</p>
                <button class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Generar Reporte</button>
            </div>
        </div>
    `;
}

function getConfigContent() {
    return `
        <div class="row">
            <div class="col-md-12">
                <h4>Configuración del Sistema</h4>
                <p>Configura parámetros del sistema, usuarios y permisos.</p>
                <button class="btn btn-primary"><i class="fa fa-cog"></i> Configurar</button>
            </div>
        </div>
    `;
}