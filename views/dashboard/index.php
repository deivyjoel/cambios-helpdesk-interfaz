<?php include __DIR__ . '/../layout/html.php'; ?>

<head>
    <?php $title = "Dashboard";
    include __DIR__ . '/../layout/head-meta.php'; ?>
    <?php include __DIR__ . '/../layout/head-css.php'; ?>
</head>

<body>
    <?php include __DIR__ . '/../layout/topbar.php'; ?>
    <?php include __DIR__ . '/../layout/sidebar.php'; ?>

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Page Title -->
                <div class="row">
                    <div class="col-sm-12">
                        <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                            <h4 class="page-title">Dashboard</h4>
                            <div>
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="#"><?php echo APP_NAME; ?></a></li>
                                    <li class="breadcrumb-item active">Dashboard</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ═══ 4 KPI Cards ═══ -->
                <div class="row">
                    <!-- KPI 1: Tiempo de Resolución -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card kpi-card animate-fadeInUp">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center">
                                    <div class="col">
                                        <p class="kpi-label mb-1">Tiempo de Resolución Promedio</p>
                                        <h3 class="kpi-value"><?php echo $kpi_tiempo; ?><small class="fs-14 fw-normal text-muted">h</small></h3>
                                        <p class="mb-0 text-truncate text-muted fs-13" title="Comparación antes y después (Horas)">
                                            <span class="text-<?php echo $kpi_tiempo <= 24 ? 'success' : 'danger'; ?>">
                                                <i class="las la-<?php echo $kpi_tiempo <= 24 ? 'trending-down' : 'trending-up'; ?>"></i>
                                            </span>
                                            (T. Cierre - T. Registro)
                                        </p>
                                    </div>
                                    <div class="col-auto align-self-center">
                                        <div class="kpi-icon bg-primary-subtle text-primary">
                                            <i class="iconoir-clock"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KPI 2: Trazabilidad -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card kpi-card animate-fadeInUp delay-1">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center">
                                    <div class="col">
                                        <p class="kpi-label mb-1" title="Nivel de seguimiento de cada solicitud">Nivel de Seguimiento</p>
                                        <h3 class="kpi-value"><?php echo $kpi_trazabilidad; ?><small class="fs-14 fw-normal text-muted">%</small></h3>
                                        <p class="mb-0 text-truncate text-muted fs-13" title="Tickets con flujo ininterrumpido">
                                            <span class="text-<?php echo $kpi_trazabilidad >= 80 ? 'success' : 'warning'; ?>">
                                                <i class="las la-route"></i>
                                            </span>
                                            Historial Completo
                                        </p>
                                    </div>
                                    <div class="col-auto align-self-center">
                                        <div class="kpi-icon bg-success-subtle text-success">
                                            <i class="iconoir-activity"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KPI 3: Productividad -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card kpi-card animate-fadeInUp delay-2">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center">
                                    <div class="col">
                                        <p class="kpi-label mb-1" title="Número de tickets gestionados en un periodo determinado">Numero de Tickets</p>
                                        <h3 class="kpi-value"><?php echo $kpi_productividad; ?></h3>
                                        <p class="mb-0 text-truncate text-muted fs-13" title="Total de tickets atendidos o cerrados mensualmente">
                                            <span class="text-info">
                                                <i class="las la-calendar-check"></i>
                                            </span>
                                            Total Mensual (30D)
                                        </p>
                                    </div>
                                    <div class="col-auto align-self-center">
                                        <div class="kpi-icon bg-info-subtle text-info">
                                            <i class="iconoir-reports"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KPI 4: Satisfacción -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card kpi-card animate-fadeInUp delay-3">
                            <div class="card-body">
                                <div class="row d-flex justify-content-center">
                                    <div class="col">
                                        <p class="kpi-label mb-1" title="Satisfacción con la atención recibida por TI">Nivel de Satisfacción</p>
                                        <h3 class="kpi-value"><?php echo $kpi_satisfaccion; ?><small class="fs-14 fw-normal text-muted">/5</small></h3>
                                        <p class="mb-0 text-truncate text-muted fs-13" title="Puntuación promedio otorgada por los usuarios tras cierre">
                                            <span class="text-warning">
                                                <i class="las la-star-half-alt"></i>
                                            </span>
                                            Puntuación promedio
                                        </p>
                                    </div>
                                    <div class="col-auto align-self-center">
                                        <div class="kpi-icon bg-warning-subtle text-warning">
                                            <i class="iconoir-star"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ═══ Resumen de estados + Gráfico ═══ -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="card-title">Tickets por Mes</h4>
                                    </div>
                                    <div class="col-auto">
                                        <?php 
                                           $lblPeriodo = "Último mes";
                                           if (isset($periodo)) {
                                               if ($periodo == 6) $lblPeriodo = "Últimos 6 meses";
                                               if ($periodo == 12) $lblPeriodo = "Último año";
                                           }
                                        ?>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-soft-primary dropdown-toggle shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" id="btnPeriodo">
                                                <?php echo $lblPeriodo; ?>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end cursor-pointer shadow-sm">
                                                <li><a class="dropdown-item filter-chart <?php echo (!isset($periodo) || $periodo == 1) ? 'active' : ''; ?>" href="javascript:void(0)" data-periodo="1">Último mes</a></li>
                                                <li><a class="dropdown-item filter-chart <?php echo (isset($periodo) && $periodo == 6) ? 'active' : ''; ?>" href="javascript:void(0)" data-periodo="6">Últimos 6 meses</a></li>
                                                <li><a class="dropdown-item filter-chart <?php echo (isset($periodo) && $periodo == 12) ? 'active' : ''; ?>" href="javascript:void(0)" data-periodo="12">Último año</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="chart_tickets_mes" class="apex-charts" style="min-height: 320px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Estado Actual</h4>
                            </div>
                            <div class="card-body">
                                <div id="chart_estados" class="apex-charts" style="min-height: 260px;"></div>
                                <div class="table-responsive mt-2">
                                    <table class="table table-sm mb-0">
                                        <tbody>
                                            <tr>
                                                <td><span class="badge bg-warning">●</span> Pendientes</td>
                                                <td class="text-end fw-semibold"><?php echo $resumen['pendientes']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><span class="badge bg-info">●</span> En Proceso</td>
                                                <td class="text-end fw-semibold"><?php echo $resumen['en_proceso']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><span class="badge bg-success">●</span> Atendidos</td>
                                                <td class="text-end fw-semibold"><?php echo $resumen['atendidos']; ?></td>
                                            </tr>
                                            <tr>
                                                <td><span class="badge bg-secondary">●</span> Cerrados</td>
                                                <td class="text-end fw-semibold"><?php echo $resumen['cerrados']; ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ═══ Cards rápidas + Últimos Tickets ═══ -->
                <div class="row">
                    <!-- Info cards -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-primary-subtle text-primary mb-2">Hoy</span>
                                        <h2 class="m-0"><?php echo $resumen['hoy']; ?></h2>
                                        <p class="text-muted mb-0">Tickets registrados hoy</p>
                                    </div>
                                    <div class="kpi-icon bg-primary-subtle text-primary">
                                        <i class="iconoir-page-plus fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-danger-subtle text-danger mb-2">SLA</span>
                                        <h2 class="m-0 <?php echo $resumen['sla_vencidos'] > 0 ? 'text-danger' : ''; ?>"><?php echo $resumen['sla_vencidos']; ?></h2>
                                        <p class="text-muted mb-0">Tickets con SLA vencido</p>
                                    </div>
                                    <div class="kpi-icon bg-danger-subtle text-danger">
                                        <i class="iconoir-clock fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge bg-success-subtle text-success mb-2">Total</span>
                                        <h2 class="m-0"><?php echo $resumen['total']; ?></h2>
                                        <p class="text-muted mb-0">Tickets totales en sistema</p>
                                    </div>
                                    <div class="kpi-icon bg-success-subtle text-success">
                                        <i class="iconoir-archive fs-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Últimos tickets -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h4 class="card-title">Últimos Tickets</h4>
                                    </div>
                                    <div class="col-auto">
                                        <a href="<?php echo BASE_URL; ?>?c=tickets&a=index" class="btn btn-sm btn-soft-primary">
                                            Ver todos <i class="las la-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>N° Ticket</th>
                                                <th>Asunto</th>
                                                <th>Tipo</th>
                                                <th>Estado</th>
                                                <th>Prioridad</th>
                                                <th>Fecha</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($ultimos_tickets)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-5">
                                                    <i class="las la-inbox fs-1 d-block mb-2 opacity-50"></i>
                                                    <p class="mb-0">No hay tickets registrados aún</p>
                                                </td>
                                            </tr>
                                            <?php else: ?>
                                            <?php foreach ($ultimos_tickets as $t): ?>
                                            <tr>
                                                <td><a href="<?php echo BASE_URL; ?>?c=tickets&a=ver&id=<?php echo $t['id']; ?>" class="fw-semibold text-primary"><?php echo $t['numero_ticket']; ?></a></td>
                                                <td class="text-truncate" style="max-width:200px;"><?php echo htmlspecialchars($t['asunto']); ?></td>
                                                <td><span class="badge <?php echo badgeTipo($t['tipo']); ?>"><?php echo labelTipo($t['tipo']); ?></span></td>
                                                <td><span class="badge <?php echo badgeEstado($t['estado']); ?>"><?php echo labelEstado($t['estado']); ?></span></td>
                                                <td>
                                                    <?php if ($t['prioridad_nombre']): ?>
                                                    <span class="badge" style="background-color: <?php echo $t['prioridad_color']; ?>; color: #fff;"><?php echo $t['prioridad_nombre']; ?></span>
                                                    <?php else: ?>
                                                    <span class="badge bg-secondary">—</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-muted fs-13"><?php echo formatearFecha($t['fecha_registro'], 'd/m/Y h:i A'); ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div><!-- container -->

            <?php include __DIR__ . '/../layout/endbar.php'; ?>
            <?php include __DIR__ . '/../layout/footer.php'; ?>
        </div>
    </div>

    <?php include __DIR__ . '/../layout/scripts.php'; ?>
    <script src="<?php echo BASE_URL; ?>assets/libs/apexcharts/apexcharts.min.js"></script>

    <script>
    // Variables globales para los gráficos
    var chartTicketsMes = null;
    var chartEstados = null;

    document.addEventListener('DOMContentLoaded', function() {
        // ═══ Gráfico: Tickets por mes (Bar Chart) ═══
        const meses = <?php echo json_encode(array_column($por_mes, 'mes')); ?>;
        const registrados = <?php echo json_encode(array_map('intval', array_column($por_mes, 'registrados'))); ?>;
        const atendidos = <?php echo json_encode(array_map('intval', array_column($por_mes, 'atendidos'))); ?>;

        if (document.getElementById('chart_tickets_mes')) {
            const optBar = {
                chart: { type: 'bar', height: 320, toolbar: { show: false } },
                series: [
                    { name: 'Registrados', data: registrados },
                    { name: 'Atendidos', data: atendidos }
                ],
                colors: ['#3b82f6', '#10b981'],
                xaxis: { categories: meses },
                plotOptions: {
                    bar: { borderRadius: 4, columnWidth: '50%' }
                },
                dataLabels: { enabled: false },
                legend: { position: 'top' }
            };
            chartTicketsMes = new ApexCharts(document.getElementById('chart_tickets_mes'), optBar);
            chartTicketsMes.render();
        }

        // ═══ Gráfico: Estados (Donut Chart) ═══
        const dataEstados = [
            <?php echo intval($resumen['pendientes']); ?>,
            <?php echo intval($resumen['en_proceso']); ?>,
            <?php echo intval($resumen['atendidos']); ?>,
            <?php echo intval($resumen['observados']); ?>,
            <?php echo intval($resumen['cerrados']); ?>
        ];

        if (document.getElementById('chart_estados')) {
            const optDonut = {
                chart: { type: 'donut', height: 260 },
                series: dataEstados,
                labels: ['Pendiente', 'En Proceso', 'Atendido', 'Observado', 'Cerrado'],
                colors: ['#ffc107', '#0dcaf0', '#198754', '#e67e22', '#6c757d'],
                legend: { show: false },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                total: { show: true, label: 'Total', fontSize: '14px' }
                            }
                        }
                    }
                },
                dataLabels: { enabled: false }
            };
            chartEstados = new ApexCharts(document.getElementById('chart_estados'), optDonut);
            chartEstados.render();
        }

        // ═══ Lógica de Filtro AJAX ═══
        const filterLinks = document.querySelectorAll('.filter-chart');
        filterLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const periodo = this.getAttribute('data-periodo');
                const label = this.innerText;

                // Marcar como activo en el dropdown
                filterLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('btnPeriodo').innerText = label;

                // Llamada AJAX
                fetch(`?c=dashboard&a=chart_data&periodo=${periodo}`)
                    .then(response => response.json())
                    .then(data => {
                        const newMeses = data.map(item => item.mes);
                        const newRegistrados = data.map(item => parseInt(item.registrados));
                        const newAtendidos = data.map(item => parseInt(item.atendidos));

                        // Actualizar el gráfico con animación
                        chartTicketsMes.updateOptions({
                            xaxis: { categories: newMeses }
                        });
                        chartTicketsMes.updateSeries([
                            { name: 'Registrados', data: newRegistrados },
                            { name: 'Atendidos', data: newAtendidos }
                        ]);
                    })
                    .catch(error => console.error('Error al cargar datos del gráfico:', error));
            });
        });
    });
    </script>
</body>
</html>
