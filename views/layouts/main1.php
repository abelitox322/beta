<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Historias Médicas - BuscoDoctor' ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- CSS Personalizado -->
    <link rel="stylesheet" href="assets/css/styles.css">
        <link rel="stylesheet" href="assets/css/styles-rtl.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-hospital"></i> Historias Médicas - BuscoDoctor
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <?php if (isset($_SESSION['user_id'])): ?>
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'patient' && (!isset($_GET['action']) || $_GET['action'] == 'index')) ? 'active' : '' ?>" href="index.php?controller=patient&action=index">
                            <i class="bi bi-people"></i> Pacientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['controller']) && $_GET['controller'] == 'patient' && isset($_GET['action']) && $_GET['action'] == 'create') ? 'active' : '' ?>" href="index.php?controller=patient&action=create">
                            <i class="bi bi-person-plus"></i> Nuevo Paciente
                        </a>
                    </li>
                    
                   
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-journal-medical"></i> Consultas
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="index.php?controller=consultation&action=recentConsultations">
                                    <i class="bi bi-clock-history"></i> Consultas Recientes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=consultation&action=pendingConsultations">
                                    <i class="bi bi-hourglass-split"></i> Consultas Pendientes
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=consultation&action=completedConsultations">
                                    <i class="bi bi-check-circle"></i> Consultas Completadas
                                </a>
                            </li>
                        </ul>
                    </li>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-file-earmark-text"></i> Reportes
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="index.php?controller=report&action=dailyConsultations">
                                    <i class="bi bi-calendar-day"></i> Consultas Diarias
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=report&action=monthlyConsultations">
                                    <i class="bi bi-calendar-month"></i> Consultas Mensuales
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=report&action=patientStatistics">
                                    <i class="bi bi-graph-up"></i> Estadísticas de Pacientes
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <!-- Acciones rápidas -->
                    <?php if (isset($_GET['controller']) && $_GET['controller'] == 'patient' && isset($_GET['action']) && $_GET['action'] == 'viewPatient' && isset($_GET['id'])): ?>
                    <li class="nav-item dropdown me-2">
                        <a class="nav-link dropdown-toggle btn btn-outline-light btn-sm" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-gear"></i> Acciones Rápidas
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="index.php?controller=patient&action=edit&id=<?= $_GET['id'] ?>">
                                    <i class="bi bi-pencil"></i> Editar Paciente
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=consultation&action=history&patient_id=<?= $_GET['id'] ?>">
                                    <i class="bi bi-list-ul"></i> Ver Historial Completo
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#printOptionsModal">
                                    <i class="bi bi-printer"></i> Imprimir
                                </a>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?? 'Usuario' ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="index.php?controller=doctor&action=profile">
                                    <i class="bi bi-person"></i> Mi Perfil
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=doctor&action=settings">
                                    <i class="bi bi-gear"></i> Configuración
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="index.php?controller=auth&action=logout">
                                    <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <?php endif; ?>
                
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i> <?= $_SESSION['success_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= $_SESSION['error_message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>

        <?php if (isset($_GET['controller']) && $_GET['controller'] == 'patient' && isset($_GET['action']) && $_GET['action'] == 'viewPatient' && isset($_GET['id'])): ?>
        <!-- Información del paciente que se está visualizand
        <div class="current-patient-info mb-4 p-2 bg-light rounded">
            <div class="d-flex align-items-center">
                <img src="assets/uploads/<?= $patient['image'] ?? 'defaultUser.png' ?>" alt="<?= htmlspecialchars($patient['name'] ?? 'Paciente') ?>" style="width: 40px; height: 40px; border-radius: 50%;" class="me-2">
                <div>
                    <h5 class="mb-0"><?= htmlspecialchars($patient['name'] ?? 'Paciente') ?></h5>
                    <small class="text-muted">
                        <?php if (!empty($patient['dob'])): ?>
                            <?= date('d/m/Y', strtotime($patient['dob'])) ?> (<?= floor((time() - strtotime($patient['dob'])) / 31557600) ?> años)
                        <?php endif; ?>
                    </small>
                </div>
             
            </div>
        </div>
        ualmente -->
        <?php endif; ?>

        <?= $content ?>
    </div>

    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-start py-3">
                    <p class="mb-0">© <?= date('Y') ?> Historias Médicas - BuscoDoctor</p>
                </div>
                <div class="col-lg-6 text-end py-3">
                    <a href="#" class="text-decoration-none text-muted me-3">
                        <i class="bi bi-question-circle"></i> Ayuda
                    </a>
                    <a href="#" class="text-decoration-none text-muted">
                        <i class="bi bi-shield-check"></i> Política de Privacidad
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modal para opciones de impresión -->
    <div class="modal fade" id="printOptionsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Opciones de Impresión</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group">
                        <a href="index.php?controller=report&action=historyReport&id=<?= $_GET['id'] ?? '' ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-file-text"></i> Historia Clínica Completa
                        </a>
                        <a href="index.php?controller=report&action=lastConsultationReport&id=<?= $_GET['id'] ?? '' ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-file-medical"></i> Última Consulta
                        </a>
                        <a href="index.php?controller=report&action=prescriptionsReport&id=<?= $_GET['id'] ?? '' ?>" class="list-group-item list-group-item-action">
                            <i class="bi bi-file-earmark-medical"></i> Receta Médica
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script personalizado -->
    <script src="script.js"></script>
</body>
</html>