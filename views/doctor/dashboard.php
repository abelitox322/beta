<?php
// views/doctor/dashboard.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - BuscoDoctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .stats-card {
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
        .stats-icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .chart-container {
            height: 300px;
        }
        .notification-item {
            border-left: 4px solid #007bff;
            padding: 12px;
            margin-bottom: 8px;
            background: #f8f9fa;
            border-radius: 0 5px 5px 0;
        }
        .appointment-status {
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 500;
        }
    </style>
</head>
<body class="bg-light">
    <?php include 'layouts/navbar.php'; ?>
    
    <div class="container-fluid">
        <div class="row">
            <?php include 'layouts/sidebar.php'; ?>
            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">
                        <i class="fas fa-tachometer-alt text-primary"></i>
                        Dashboard
                    </h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <span class="text-muted">
                            Bienvenido, Dr. <?= htmlspecialchars($doctor_name ?? 'Doctor') ?>
                        </span>
                    </div>
                </div>

                <!-- Estadísticas principales -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card stats-card text-primary">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-primary bg-opacity-10 text-primary me-3">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold"><?= $stats['total_patients'] ?></div>
                                        <div class="text-muted small">Total Pacientes</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card stats-card text-success">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-success bg-opacity-10 text-success me-3">
                                        <i class="fas fa-stethoscope"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold"><?= $stats['total_consultations'] ?></div>
                                        <div class="text-muted small">Total Consultas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card stats-card text-warning">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-warning bg-opacity-10 text-warning me-3">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold"><?= $stats['pending_appointments'] ?></div>
                                        <div class="text-muted small">Citas Pendientes</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 mb-3">
                        <div class="card stats-card text-info">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-info bg-opacity-10 text-info me-3">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold"><?= $stats['today_appointments'] ?></div>
                                        <div class="text-muted small">Citas Hoy</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estadísticas mensuales -->
                <div class="row mb-4">
                    <div class="col-xl-4 col-md-6 mb-3">
                        <div class="card stats-card text-purple">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-secondary bg-opacity-10 text-secondary me-3">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold"><?= $stats['monthly_consultations'] ?></div>
                                        <div class="text-muted small">Consultas Este Mes</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-4 col-md-6 mb-3">
                        <div class="card stats-card text-success">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-success bg-opacity-10 text-success me-3">
                                        <i class="fas fa-dollar-sign"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold">₡<?= $stats['monthly_earnings'] ?></div>
                                        <div class="text-muted small">Ingresos Este Mes</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-4 col-md-6 mb-3">
                        <div class="card stats-card text-primary">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="stats-icon bg-primary bg-opacity-10 text-primary me-3">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div>
                                        <div class="fs-4 fw-bold"><?= $stats['new_patients'] ?></div>
                                        <div class="text-muted small">Nuevos Pacientes</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Citas de Hoy -->
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                    Citas de Hoy
                                </h5>
                                <a href="?controller=doctor&action=citas" class="btn btn-sm btn-outline-primary">
                                    Ver todas
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($today_appointments)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($today_appointments as $appointment): ?>
                                            <div class="list-group-item border-0 px-0">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1"><?= htmlspecialchars($appointment['patient_name']) ?></h6>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="fas fa-clock"></i> <?= $appointment['formatted_time'] ?>
                                                        </p>
                                                        <small class="text-muted"><?= htmlspecialchars($appointment['appointment_for']) ?></small>
                                                    </div>
                                                    <span class="appointment-status bg-<?= $appointment['status_class'] ?> text-white">
                                                        <?= $appointment['status_text'] ?>
                                                    </span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No tienes citas programadas para hoy</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Próximas Citas -->
                    <div class="col-lg-6 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-alt text-info"></i>
                                    Próximas Citas
                                </h5>
                                <a href="?controller=doctor&action=citas&view=upcoming" class="btn btn-sm btn-outline-info">
                                    Ver todas
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($upcoming_appointments)): ?>
                                    <div class="list-group list-group-flush">
                                        <?php foreach ($upcoming_appointments as $appointment): ?>
                                            <div class="list-group-item border-0 px-0">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <h6 class="mb-1"><?= htmlspecialchars($appointment['patient_name']) ?></h6>
                                                        <p class="mb-1 text-muted small">
                                                            <i class="fas fa-calendar"></i> <?= $appointment['formatted_datetime'] ?>
                                                        </p>
                                                        <small class="text-muted">
                                                            En <?= $appointment['days_until'] ?> día(s)
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-calendar-plus fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No tienes próximas citas programadas</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Consultas Recientes -->
                    <div class="col-lg-8 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="fas fa-notes-medical text-success"></i>
                                    Consultas Recientes
                                </h5>
                                <a href="/doctor/consultas/recientes" class="btn btn-sm btn-outline-success">
                                    Ver todas
                                </a>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($recent_consultations)): ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Paciente</th>
                                                    <th>Motivo</th>
                                                    <th>Fecha</th>
                                                    <th>Hace</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($recent_consultations as $consultation): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($consultation['patient_name']) ?></td>
                                                        <td><?= htmlspecialchars(substr($consultation['reason'], 0, 50)) ?>...</td>
                                                        <td><?= $consultation['formatted_date'] ?></td>
                                                        <td>
                                                            <?php if ($consultation['hours_ago'] < 24): ?>
                                                                Hace <?= $consultation['hours_ago'] ?> horas
                                                            <?php else: ?>
                                                                Hace <?= floor($consultation['hours_ago'] / 24) ?> días
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="/doctor/consultas/detalle?id=<?= $consultation['id'] ?>" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No hay consultas recientes</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Notificaciones -->
                    <div class="col-lg-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="fas fa-bell text-warning"></i>
                                    Notificaciones
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (!empty($notifications)): ?>
                                    <div style="max-height: 400px; overflow-y: auto;">
                                        <?php foreach ($notifications as $notification): ?>
                                            <div class="notification-item">
                                                <h6 class="mb-1"><?= htmlspecialchars($notification['title']) ?></h6>
                                                <p class="mb-1 small"><?= htmlspecialchars($notification['message']) ?></p>
                                                <small class="text-muted">
                                                    <?php if ($notification['hours_ago'] < 24): ?>
                                                        Hace <?= $notification['hours_ago'] ?> horas
                                                    <?php else: ?>
                                                        <?= $notification['formatted_date'] ?>
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No hay notificaciones</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Actualizar estadísticas cada 5 minutos
        setInterval(() => {
            location.reload();
        }, 300000);

        // Función para cargar datos de gráficos
        function loadChartData(type, period) {
            fetch(`/api/doctor/dashboard/chart?type=${type}&period=${period}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Aquí puedes implementar Chart.js o la librería de gráficos que prefieras
                        console.log('Chart data:', data.data);
                    }
                })
                .catch(error => console.error('Error loading chart data:', error));
        }

        // Auto-refrescar notificaciones cada 2 minutos
        setInterval(() => {
            fetch('/api/doctor/notifications')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.notifications.length > 0) {
                        // Actualizar contador de notificaciones si hay nuevas
                        updateNotificationBadge(data.notifications.length);
                    }
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }, 120000);

        function updateNotificationBadge(count) {
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'inline' : 'none';
            }
        }
    </script>
</body>
</html>