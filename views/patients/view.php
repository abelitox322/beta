<!-- Información del paciente con signos vitales en un solo recuadro -->
<style>
.patient-image-wrapper {
    position: relative;
    width: 130px;
    height: 130px;
    margin: 0 auto;
}

.patient-status {
    position: absolute;
    bottom: 5px;
    right: 5px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.patient-status.online {
    background-color: #4CAF50;
}

.patient-status.inactive {
    background-color: #F44336;
}
</style>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-person-vcard me-2"></i>Información del Paciente</h5>
        <div class="ms-auto">
            <a href="index.php?controller=consultation&action=create&medical_record_id=<?= $medicalRecordId ?? '' ?>&patient_id=<?= $_GET['id'] ?>" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Nueva Consulta
            </a>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#printOptionsModal">
                <i class="bi bi-printer me-1"></i> Imprimir
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <!-- Columna de información personal mejorada -->
            <div class="col-md-4">
                <div class="text-center mb-4 position-relative">
                    <div class="patient-image-wrapper">
                        <img src="assets/uploads/<?= $patient['image'] ?? 'defaultUser.png' ?>" alt="<?= htmlspecialchars($patient['name']) ?>" class="patient-image">
                        <div class="patient-status online" data-bs-toggle="tooltip" title="Paciente activo"></div>
                    </div>
                    <h4 class="mt-3 mb-0 fw-bold"><?= htmlspecialchars($patient['name']) ?></h4>
                    <p class="text-muted">ID: <?= htmlspecialchars($patient['id'] ?? 'N/A') ?></p>
                </div>
                
                <div class="patient-data">
                    <div class="mb-2">
                        <strong><i class="bi bi-calendar-date"></i> Fecha de Nacimiento:</strong> 
                        <?= !empty($patient['dob']) ? date('d/m/Y', strtotime($patient['dob'])) : 'No disponible' ?>
                    </div>
                    
                    <div class="mb-2">
                        <strong><i class="bi bi-person-badge"></i> Edad:</strong> 
                        <?= floor((time() - strtotime($patient['dob'])) / 31557600) ?> años
                    </div>
                    
                    <div class="mb-2">
                        <strong><i class="bi bi-gender-<?= $patient['gender'] == 'male' ? 'male' : 'female' ?>"></i> Género:</strong> 
                        <?= $patient['gender'] == 'male' ? 'Masculino' : 'Femenino' ?>
                    </div>
                    
                    <div class="mb-2">
                        <strong><i class="bi bi-envelope"></i> Email:</strong> 
                        <?= htmlspecialchars($patient['email']) ?>
                    </div>
                    
                    <div class="mb-2">
                        <strong><i class="bi bi-telephone"></i> Teléfono:</strong> 
                        <?= htmlspecialchars($patient['phone']) ?>
                    </div>
                    
                    <?php if (!empty($addresses)): ?>
                    <div class="mb-2">
                        <strong><i class="bi bi-geo-alt"></i> Dirección:</strong> 
                        <?= htmlspecialchars($addresses[0]['address']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Botones de acción adicionales -->
                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-pencil-square me-1"></i> Editar información
                    </button>
                </div>
            </div>
            
            <!-- Columna de signos vitales -->
            <div class="col-md-8">
                <?php if (!empty($lastConsultation)): ?>
                <div class="card shadow-sm rounded-3 border-0 mb-4">
                    <div class="card-header bg-gradient-light d-flex justify-content-between align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <div class="vital-sign-icon-header me-2">
                                <i class="bi bi-clipboard2-pulse"></i>
                            </div>
                            <h5 class="mb-0 fw-bold text-primary">Signos Vitales</h5>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="me-2 text-primary">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div>
                                <div class="fw-bold"><?= date('d/m/Y', strtotime($lastConsultation['consultation_date'])) ?></div>
                                <small class="text-muted">Dr. <?= htmlspecialchars($lastConsultation['doctor_name'] ?? 'No especificado') ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row row-cols-2 row-cols-md-4 g-4">
                            <?php if (!empty($lastConsultation['weight'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['weight']) ?></div>
                                        <div class="vital-sign-unit">kg</div>
                                        <div class="vital-sign-label">Peso</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['height'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-rulers"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['height']) ?></div>
                                        <div class="vital-sign-unit">cm</div>
                                        <div class="vital-sign-label">Estatura</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['bmi'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-calculator"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['bmi']) ?></div>
                                        <div class="vital-sign-unit">IMC</div>
                                        <div class="vital-sign-label">Índice de Masa Corporal</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['temperature'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-thermometer-half"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['temperature']) ?></div>
                                        <div class="vital-sign-unit">°C</div>
                                        <div class="vital-sign-label">Temperatura</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['blood_pressure_systolic']) && !empty($lastConsultation['blood_pressure_diastolic'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-heart-pulse"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value">
                                            <?= htmlspecialchars($lastConsultation['blood_pressure_systolic']) ?>/<?= htmlspecialchars($lastConsultation['blood_pressure_diastolic']) ?>
                                        </div>
                                        <div class="vital-sign-unit">mmHg</div>
                                        <div class="vital-sign-label">Presión Arterial</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['heart_rate'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-heart"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['heart_rate']) ?></div>
                                        <div class="vital-sign-unit">lpm</div>
                                        <div class="vital-sign-label">Frecuencia Cardíaca</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['respiratory_rate'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-lungs"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['respiratory_rate']) ?></div>
                                        <div class="vital-sign-unit">rpm</div>
                                        <div class="vital-sign-label">Frecuencia Respiratoria</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($lastConsultation['oxygen_saturation'])): ?>
                            <div class="col">
                                <div class="vital-sign-card">
                                    <div class="vital-sign-icon-container">
                                        <div class="vital-sign-icon-circle">
                                            <i class="bi bi-droplet"></i>
                                        </div>
                                    </div>
                                    <div class="vital-sign-info text-center">
                                        <div class="vital-sign-value"><?= htmlspecialchars($lastConsultation['oxygen_saturation']) ?></div>
                                        <div class="vital-sign-unit">%</div>
                                        <div class="vital-sign-label">Saturación de Oxígeno</div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Indicadores de alerta para valores anormales -->
                        <div class="d-flex justify-content-between mt-4">
                            <div>
                                <?php if (!empty($lastConsultation['temperature']) && $lastConsultation['temperature'] > 37.5): ?>
                                <span class="badge bg-warning me-2" data-bs-toggle="tooltip" title="Temperatura elevada">
                                    <i class="bi bi-thermometer-high me-1"></i> Fiebre
                                </span>
                                <?php endif; ?>
                                
                                <?php if (!empty($lastConsultation['blood_pressure_systolic']) && $lastConsultation['blood_pressure_systolic'] > 140): ?>
                                <span class="badge bg-danger me-2" data-bs-toggle="tooltip" title="Presión arterial elevada">
                                    <i class="bi bi-heart-pulse me-1"></i> Hipertensión
                                </span>
                                <?php endif; ?>
                            </div>
                            
                            <div>
                                <button class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Ver historial completo">
                                    <i class="bi bi-clock-history me-1"></i> Ver historial
                                </button>
                                <button class="btn btn-outline-primary ms-2" data-bs-toggle="tooltip" title="Imprimir signos vitales">
                                    <i class="bi bi-printer me-1"></i> Imprimir
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-info d-flex align-items-center p-4 mt-3">
                    <i class="bi bi-info-circle fs-1 me-3"></i>
                    <div>
                        <h6 class="mb-1">Sin registros disponibles</h6>
                        <p class="mb-2">No hay registros de signos vitales disponibles para este paciente.</p>
                        <a href="index.php?controller=consultation&action=create&medical_record_id=<?= $medicalRecordId ?? '' ?>&patient_id=<?= $_GET['id'] ?>" class="btn btn-primary btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Registrar signos vitales
                        </a>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<!-- Pestañas de navegación para consultas y antecedentes médicos -->
<ul class="nav nav-tabs mb-4" id="patientTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="consultations-tab" data-bs-toggle="tab" data-bs-target="#consultations" type="button" role="tab" aria-controls="consultations" aria-selected="true">Consultas</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="medical-history-tab" data-bs-toggle="tab" data-bs-target="#medical-history" type="button" role="tab" aria-controls="medical-history" aria-selected="false">Antecedentes Médicos</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="notas-tab" data-bs-toggle="tab" data-bs-target="#notas" type="button" role="tab" aria-controls="notas" aria-selected="false">Notas</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="vacunas-tab" data-bs-toggle="tab" data-bs-target="#vacunas" type="button" role="tab" aria-controls="vacunas" aria-selected="false">Vacunas</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="medicamentos-tab" data-bs-toggle="tab" data-bs-target="#medicamentos" type="button" role="tab" aria-controls="medicamentos" aria-selected="false">Medicamentos Activos</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="recetas-tab" data-bs-toggle="tab" data-bs-target="#recetas" type="button" role="tab" aria-controls="recetas" aria-selected="false">Recetas</button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="archivos-tab" data-bs-toggle="tab" data-bs-target="#archivos" type="button" role="tab" aria-controls="archivos" aria-selected="false">Archivos</button>
    </li>
</ul>

<!-- Contenido de las pestañas -->
<div class="tab-content" id="patientTabsContent">
    <!-- Pestaña de Consultas -->
    <div class="tab-pane fade show active" id="consultations" role="tabpanel" aria-labelledby="consultations-tab">
        <?php if (empty($consultations)): ?>
            <div class="alert alert-info">
                Este paciente no tiene consultas registradas.
                <a href="index.php?controller=consultation&action=create&medical_record_id=<?= $medicalRecordId ?>&patient_id=<?= $patient['id'] ?>" class="alert-link">Registrar primera consulta</a>
            </div>
        <?php else: ?>
            <div class="timeline">
                <?php foreach ($consultations as $consultation): ?>
                    <div class="timeline-item">
                        <div class="timeline-badge">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div class="timeline-panel">
                            <div class="timeline-heading d-flex justify-content-between">
                                <h4><?= htmlspecialchars($consultation['reason']) ?></h4>
                                <span class="timeline-date"><?= date('d/m/Y H:i', strtotime($consultation['consultation_date'])) ?></span>
                            </div>
                            <div class="timeline-body">
                                <?php if (!empty($consultation['diagnosis'])): ?>
                                    <p><strong>Diagnóstico:</strong> <?= htmlspecialchars($consultation['diagnosis']) ?></p>
                                <?php endif; ?>
                                
                                <?php if (!empty($consultation['treatment'])): ?>
                                    <p><strong>Tratamiento:</strong> <?= htmlspecialchars($consultation['treatment']) ?></p>
                                <?php endif; ?>
                                
                                <!-- Mostrar el nombre del doctor que realizó la consulta -->
                                <p><strong>Médico:</strong> <?= htmlspecialchars($consultation['doctor_name'] ?? 'No especificado') ?></p>
                                
                                <div class="mt-2">
                                    <a href="index.php?controller=consultation&action=viewConsultation&id=<?= $consultation['id'] ?>&patient_id=<?= $patient['id'] ?>" class="btn btn-sm btn-outline-primary">Ver detalles</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Pestaña de Antecedentes Médicos -->

    <div class="tab-pane fade" id="medical-history" role="tabpanel" aria-labelledby="medical-history-tab">
        <!-- El contenido de los antecedentes médicos (sin cambios) -->
        <div class="accordion" id="accordionMedicalHistory">
            <!-- Antecedentes Patológicos -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingPathological">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePathological" aria-expanded="true" aria-controls="collapsePathological">
                        Antecedentes Patológicos
                    </button>
                </h2>
                <div id="collapsePathological" class="accordion-collapse collapse show" aria-labelledby="headingPathological" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['pathological'])): ?>
                            <p class="text-muted">No hay antecedentes patológicos registrados.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['pathological'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar antecedente patológico -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formPathological">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formPathological">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Antecedente Patológico</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="pathological">
                                    
                                    <div class="mb-3">
                                        <label for="description-pathological" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-pathological" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Antecedentes No Patológicos -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingNonPathological">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNonPathological" aria-expanded="false" aria-controls="collapseNonPathological">
                        Antecedentes No Patológicos
                    </button>
                </h2>
                <div id="collapseNonPathological" class="accordion-collapse collapse" aria-labelledby="headingNonPathological" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['non_pathological'])): ?>
                            <p class="text-muted">No hay antecedentes no patológicos registrados.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['non_pathological'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar antecedente no patológico -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formNonPathological">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formNonPathological">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Antecedente No Patológico</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="non_pathological">
                                    
                                    <div class="mb-3">
                                        <label for="description-non-pathological" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-non-pathological" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Antecedentes Heredo-Familiares -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingHereditary">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHereditary" aria-expanded="false" aria-controls="collapseHereditary">
                        Antecedentes Heredo-Familiares
                    </button>
                </h2>
                <div id="collapseHereditary" class="accordion-collapse collapse" aria-labelledby="headingHereditary" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['hereditary'])): ?>
                            <p class="text-muted">No hay antecedentes heredo-familiares registrados.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['hereditary'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar antecedente heredo-familiar -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formHereditary">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formHereditary">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Antecedente Heredo-Familiar</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="hereditary">
                                    
                                    <div class="mb-3">
                                        <label for="description-hereditary" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-hereditary" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Alergias -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingAllergies">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAllergies" aria-expanded="false" aria-controls="collapseAllergies">
                        Alergias
                    </button>
                </h2>
                <div id="collapseAllergies" class="accordion-collapse collapse" aria-labelledby="headingAllergies" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['allergies'])): ?>
                            <p class="text-muted">No hay alergias registradas.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['allergies'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar alergia -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formAllergies">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formAllergies">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Alergia</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="allergies">
                                    
                                    <div class="mb-3">
                                        <label for="description-allergies" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-allergies" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


  <div class="tab-pane fade" id="medical-history" role="tabpanel" aria-labelledby="medical-history-tab">
        <!-- El contenido de los antecedentes médicos (sin cambios) -->
        <div class="accordion" id="accordionMedicalHistory">
            <!-- Antecedentes Patológicos -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingPathological">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePathological" aria-expanded="true" aria-controls="collapsePathological">
                        Antecedentes Patológicos
                    </button>
                </h2>
                <div id="collapsePathological" class="accordion-collapse collapse show" aria-labelledby="headingPathological" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['pathological'])): ?>
                            <p class="text-muted">No hay antecedentes patológicos registrados.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['pathological'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar antecedente patológico -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formPathological">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formPathological">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Antecedente Patológico</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="pathological">
                                    
                                    <div class="mb-3">
                                        <label for="description-pathological" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-pathological" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Antecedentes No Patológicos -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingNonPathological">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNonPathological" aria-expanded="false" aria-controls="collapseNonPathological">
                        Antecedentes No Patológicos
                    </button>
                </h2>
                <div id="collapseNonPathological" class="accordion-collapse collapse" aria-labelledby="headingNonPathological" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['non_pathological'])): ?>
                            <p class="text-muted">No hay antecedentes no patológicos registrados.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['non_pathological'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar antecedente no patológico -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formNonPathological">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formNonPathological">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Antecedente No Patológico</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="non_pathological">
                                    
                                    <div class="mb-3">
                                        <label for="description-non-pathological" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-non-pathological" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Antecedentes Heredo-Familiares -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingHereditary">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHereditary" aria-expanded="false" aria-controls="collapseHereditary">
                        Antecedentes Heredo-Familiares
                    </button>
                </h2>
                <div id="collapseHereditary" class="accordion-collapse collapse" aria-labelledby="headingHereditary" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['hereditary'])): ?>
                            <p class="text-muted">No hay antecedentes heredo-familiares registrados.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['hereditary'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar antecedente heredo-familiar -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formHereditary">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formHereditary">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Antecedente Heredo-Familiar</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="hereditary">
                                    
                                    <div class="mb-3">
                                        <label for="description-hereditary" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-hereditary" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Alergias -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingAllergies">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAllergies" aria-expanded="false" aria-controls="collapseAllergies">
                        Alergias
                    </button>
                </h2>
                <div id="collapseAllergies" class="accordion-collapse collapse" aria-labelledby="headingAllergies" data-bs-parent="#accordionMedicalHistory">
                    <div class="accordion-body">
                        <?php if (empty($medicalHistory['allergies'])): ?>
                            <p class="text-muted">No hay alergias registradas.</p>
                        <?php else: ?>
                            <ul class="list-group">
                                <?php foreach ($medicalHistory['allergies'] as $item): ?>
                                    <li class="list-group-item">
                                        <?= htmlspecialchars($item['description']) ?>
                                        <small class="text-muted d-block">Agregado el <?= date('d/m/Y', strtotime($item['created_at'])) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        
                        <!-- Formulario para agregar alergia -->
                        <button class="btn btn-sm btn-outline-primary mt-3" type="button" data-bs-toggle="collapse" data-bs-target="#formAllergies">
                            <i class="bi bi-plus-lg"></i> Agregar
                        </button>
                        <div class="collapse mt-3" id="formAllergies">
                            <div class="card card-body">
                                <form action="index.php?controller=patient&action=addMedicalHistory" method="POST" class="add-medical-history-form">
                                    <h5 class="form-title">Agregar Alergia</h5>
                                    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
                                    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
                                    <input type="hidden" name="type" value="allergies">
                                    
                                    <div class="mb-3">
                                        <label for="description-allergies" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="description-allergies" name="description" rows="2" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
.medical-notes-editor {
    border: 1px solid #dee2e6;
    border-radius: 0.25rem;
    display: flex;
    flex-direction: column;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}

.editor-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 1rem;
    border-bottom: 1px solid #dee2e6;
    background-color: #f8f9fa;
}

.editor-header h4 {
    margin: 0;
    font-size: 0.9rem;
    color: #495057;
    font-weight: 600;
}

.editor-actions {
    display: flex;
    gap: 0.5rem;
}

.editor-toolbar {
    display: flex;
    padding: 0.5rem;
    border-bottom: 1px solid #dee2e6;
    flex-wrap: wrap;
    gap: 2px;
}

.toolbar-btn {
    border: none;
    background: none;
    padding: 0.25rem 0.5rem;
    font-size: 1rem;
    cursor: pointer;
    border-radius: 0.25rem;
}

.toolbar-btn:hover {
    background-color: #f0f0f0;
}

.toolbar-separator {
    width: 1px;
    background-color: #dee2e6;
    margin: 0 0.5rem;
}

.editor-content {
    padding: 1rem;
    min-height: 200px;
    border: none;
    outline: none;
    flex-grow: 1;
}

.editor-placeholder {
    color: #adb5bd;
    margin: 0;
}

.editor-footer {
    display: flex;
    padding: 0.75rem;
    border-top: 1px solid #dee2e6;
    align-items: center;
}

.spacer {
    flex-grow: 1;
}

#save-note {
    margin-right: 0.5rem;
}

#add-template {
    color: #007bff;
    background-color: transparent;
    border-color: transparent;
}

#add-template:hover {
    color: #0056b3;
    background-color: rgba(0, 123, 255, 0.1);
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.btn-outline-primary {
    color: #007bff;
    border-color: #007bff;
    background-color: transparent;
}
</style>
   <!-- Tab pane for medical notes -->
<div class="tab-pane fade" id="notas" role="tabpanel" aria-labelledby="notas-tab">
    <!-- Medical notes content with proper accordion structure -->
    <div class="accordion" id="accordionMedicalHistory">
        <!-- Accordion item -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingNotes">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseNotes" aria-expanded="true" 
                        aria-controls="collapseNotes">
                    Notas médicas
                </button>
            </h2>
            <div id="collapseNotes" class="accordion-collapse collapse show" 
                 aria-labelledby="headingNotes" data-bs-parent="#accordionMedicalHistory">
                <div class="accordion-body p-0">
                    <!-- The medical notes editor inside the accordion body -->
                    <div class="medical-notes-editor">
                        <div class="editor-header">
                            <h4>NOTAS DE HISTORIA CLÍNICA</h4>
                            <div class="editor-actions">
                                <button class="btn btn-outline-primary btn-sm" title="Imprimir">
                                    <i class="bi bi-printer"></i>
                                </button>
                                <button class="btn btn-outline-primary btn-sm dropdown-toggle" title="Plantillas">
                                    <i class="bi bi-file-text"></i> PLANTILLAS
                                </button>
                            </div>
                        </div>
                        
                        <div class="editor-toolbar">
                            <button class="toolbar-btn" title="Encabezado"><i class="bi bi-type-h1"></i></button>
                            <button class="toolbar-btn" title="Negrita"><i class="bi bi-type-bold"></i></button>
                            <button class="toolbar-btn" title="Cursiva"><i class="bi bi-type-italic"></i></button>
                            <button class="toolbar-btn" title="Subrayado"><i class="bi bi-type-underline"></i></button>
                            <div class="toolbar-separator"></div>
                            <button class="toolbar-btn" title="Lista con viñetas"><i class="bi bi-list-ul"></i></button>
                            <button class="toolbar-btn" title="Lista numerada"><i class="bi bi-list-ol"></i></button>
                            <button class="toolbar-btn" title="Marca de verificación"><i class="bi bi-check2-square"></i></button>
                            <button class="toolbar-btn" title="Aumentar sangría"><i class="bi bi-text-indent-left"></i></button>
                            <button class="toolbar-btn" title="Disminuir sangría"><i class="bi bi-text-indent-right"></i></button>
                            <div class="toolbar-separator"></div>
                            <button class="toolbar-btn" title="Insertar tabla"><i class="bi bi-table"></i></button>
                            <button class="toolbar-btn" title="Insertar enlace"><i class="bi bi-link-45deg"></i></button>
                            <button class="toolbar-btn" title="Insertar imagen"><i class="bi bi-image"></i></button>
                        </div>
                        
                        <div class="editor-content" contenteditable="true">
                            <p class="editor-placeholder">Empieza a escribir...</p>
                        </div>
                        
                        <div class="editor-footer">
                            <button class="btn btn-primary btn-sm" id="add-template">
                                <i class="bi bi-plus"></i> AGREGAR COMO PLANTILLA
                            </button>
                            <div class="spacer"></div>
                            <button class="btn btn-primary" id="save-note">GUARDAR</button>
                            <button class="btn btn-primary" id="save-options">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- You can add more accordion items here for previous notes -->
        
    </div>
</div>


<!-- SECCIÓN DE MEDICAMENTOS ACTIVOS -->
<div class="tab-pane fade" id="medicamentos" role="tabpanel" aria-labelledby="medicamentos-tab">
    <div class="accordion" id="accordionMedicamentos">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingMedicamentos">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseMedicamentos" aria-expanded="true" 
                        aria-controls="collapseMedicamentos">
                    <i class="bi bi-capsule me-2"></i> Medicamentos activos
                </button>
            </h2>
            <div id="collapseMedicamentos" class="accordion-collapse collapse show" 
                 aria-labelledby="headingMedicamentos" data-bs-parent="#accordionMedicamentos">
                <div class="accordion-body">
                    <div class="form-container">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="medication-name" class="form-label">Nombre del medicamento</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-capsule"></i></span>
                                    <input type="text" class="form-control" id="medication-name" placeholder="Ej: Paracetamol, Omeprazol">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="medication-dose" class="form-label">Dosis</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-eyedropper"></i></span>
                                    <input type="text" class="form-control" id="medication-dose" placeholder="Ej: 500mg, 10ml">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="medication-frequency" class="form-label">Frecuencia</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                    <select class="form-select" id="medication-frequency">
                                        <option selected>Seleccionar...</option>
                                        <option value="once">Una vez al día</option>
                                        <option value="twice">Dos veces al día</option>
                                        <option value="three">Tres veces al día</option>
                                        <option value="four">Cuatro veces al día</option>
                                        <option value="as-needed">Según sea necesario</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="medication-duration" class="form-label">Duración</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-range"></i></span>
                                    <input type="text" class="form-control" id="medication-duration" placeholder="Ej: 7 días, 2 semanas, continuo">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="medication-start" class="form-label">Fecha de inicio</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-plus"></i></span>
                                    <input type="date" class="form-control" id="medication-start">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="medication-end" class="form-label">Fecha de finalización</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-minus"></i></span>
                                    <input type="date" class="form-control" id="medication-end">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="medication-instructions" class="form-label">Instrucciones</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <textarea class="form-control" id="medication-instructions" rows="3" placeholder="Instrucciones especiales, tomar con alimentos, etc."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </button>
                                <button type="button" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Lista de medicamentos activos -->
                    <div class="mt-4">
                        <h5><i class="bi bi-list-check me-2"></i>Medicamentos activos</h5>
                        <div class="row">
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="prescription-item">
                                    <div class="prescription-medicine">Atorvastatina 20mg</div>
                                    <div class="prescription-details">
                                        <i class="bi bi-clock me-1"></i> Una vez al día
                                    </div>
                                    <div class="prescription-details">
                                        <i class="bi bi-calendar-range me-1"></i> Continuo
                                    </div>
                                    <div class="prescription-details">
                                        <i class="bi bi-card-text me-1"></i> Tomar por la noche
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="prescription-item">
                                    <div class="prescription-medicine">Levotiroxina 100mcg</div>
                                    <div class="prescription-details">
                                        <i class="bi bi-clock me-1"></i> Una vez al día
                                    </div>
                                    <div class="prescription-details">
                                        <i class="bi bi-calendar-range me-1"></i> Continuo
                                    </div>
                                    <div class="prescription-details">
                                        <i class="bi bi-card-text me-1"></i> En ayunas, 30 min antes del desayuno
                                    </div>
                                    <div class="mt-2">
                                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SECCIÓN DE VACUNAS -->
<div class="tab-pane fade" id="vacunas" role="tabpanel" aria-labelledby="vacunas-tab">
    <div class="accordion" id="accordionVacunas">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingVacunas">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseVacunas" aria-expanded="true" 
                        aria-controls="collapseVacunas">
                    <i class="bi bi-shield-fill-check me-2"></i> Registro de vacunas
                </button>
            </h2>
            <div id="collapseVacunas" class="accordion-collapse collapse show" 
                 aria-labelledby="headingVacunas" data-bs-parent="#accordionVacunas">
                <div class="accordion-body">
                    <div class="form-container">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="vaccine-name" class="form-label">Nombre de la vacuna</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-capsule"></i></span>
                                    <input type="text" class="form-control" id="vaccine-name" placeholder="Ej: Influenza, COVID-19, Hepatitis B">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="vaccine-date" class="form-label">Fecha de aplicación</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
                                    <input type="date" class="form-control" id="vaccine-date">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="vaccine-dose" class="form-label">Dosis</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-123"></i></span>
                                    <select class="form-select" id="vaccine-dose">
                                        <option selected>Seleccionar...</option>
                                        <option value="1">Primera dosis</option>
                                        <option value="2">Segunda dosis</option>
                                        <option value="3">Tercera dosis</option>
                                        <option value="booster">Refuerzo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="vaccine-location" class="form-label">Lugar de aplicación</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" class="form-control" id="vaccine-location" placeholder="Ej: Hospital Regional, Clínica Santa María">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="vaccine-notes" class="form-label">Observaciones</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <textarea class="form-control" id="vaccine-notes" rows="3" placeholder="Detalles adicionales, reacciones, etc."></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </button>
                                <button type="button" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Guardar
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Historial de vacunas -->
                    <div class="mt-4">
                        <h5><i class="bi bi-clipboard-data me-2"></i>Historial de vacunas</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Vacuna</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Dosis</th>
                                        <th scope="col">Lugar</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>COVID-19 (Pfizer)</td>
                                        <td>23/01/2023</td>
                                        <td>Refuerzo</td>
                                        <td>Hospital Regional</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Influenza</td>
                                        <td>15/03/2023</td>
                                        <td>Única</td>
                                        <td>Clínica Santa María</td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- SECCIÓN DE RECETAS -->
<div class="tab-pane fade" id="recetas" role="tabpanel" aria-labelledby="recetas-tab">
    <div class="accordion" id="accordionRecetas">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingRecetas">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseRecetas" aria-expanded="true" 
                        aria-controls="collapseRecetas">
                    <i class="bi bi-file-earmark-medical me-2"></i> Recetas médicas
                </button>
            </h2>
            <div id="collapseRecetas" class="accordion-collapse collapse show" 
                 aria-labelledby="headingRecetas" data-bs-parent="#accordionRecetas">
                <div class="accordion-body">
                    <div class="form-container">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0"><i class="bi bi-journal-plus me-2"></i>Nueva receta</h5>
                            <div>
                                <button class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-printer me-1"></i> Imprimir
                                </button>
                                <button class="btn btn-outline-primary btn-sm ms-2">
                                    <i class="bi bi-envelope me-1"></i> Enviar
                                </button>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="prescription-date" class="form-label">Fecha</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" class="form-control" id="prescription-date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="prescription-type" class="form-label">Tipo de receta</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                    <select class="form-select" id="prescription-type">
                                        <option selected>Seleccionar...</option>
                                        <option value="regular">Receta simple</option>
                                        <option value="controlled">Medicamento controlado</option>
                                        <option value="chronic">Tratamiento crónico</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="prescription-validity" class="form-label">Validez</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-hourglass-split"></i></span>
                                    <select class="form-select" id="prescription-validity">
                                        <option selected>Seleccionar...</option>
                                        <option value="30">30 días</option>
                                        <option value="60">60 días</option>
                                        <option value="90">90 días</option>
                                        <option value="180">6 meses</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Sección para agregar medicamentos -->
                        <div class="mb-3 p-3 border rounded bg-light">
                            <h6><i class="bi bi-plus-circle me-2"></i>Agregar medicamento</h6>
                            <div class="row mb-2">
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-capsule"></i></span>
                                        <input type="text" class="form-control" placeholder="Medicamento">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-eyedropper"></i></span>
                                        <input type="text" class="form-control" placeholder="Dosis">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-box"></i></span>
                                        <input type="text" class="form-control" placeholder="Cantidad">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-primary w-100">
                                        <i class="bi bi-plus-lg"></i> Añadir
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Lista de medicamentos en la receta -->
                        <div class="mb-3">
                            <h6><i class="bi bi-list-ul me-2"></i>Medicamentos en receta</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Medicamento</th>
                                            <th>Dosis</th>
                                            <th>Cantidad</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Amoxicilina</td>
                                            <td>500mg cada 8h</td>
                                            <td>21 cápsulas</td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Ibuprofeno</td>
                                            <td>400mg cada 8h</td>
                                            <td>15 tabletas</td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Instrucciones adicionales -->
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="prescription-instructions" class="form-label">Instrucciones adicionales</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <textarea class="form-control" id="prescription-instructions" rows="3" placeholder="Indicaciones especiales, dieta, reposo, etc."></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </button>
                                <button type="button" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Guardar receta
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Historial de recetas -->
                    <div class="mt-4">
                        <h5><i class="bi bi-clock-history me-2"></i>Historial de recetas</h5>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Tipo</th>
                                        <th scope="col">Medicamentos</th>
                                        <th scope="col">Estado</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>12/04/2023</td>
                                        <td>Tratamiento crónico</td>
                                        <td>Atorvastatina, Levotiroxina</td>
                                        <td><span class="badge bg-success">Activa</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i></button>
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>25/02/2023</td>
                                        <td>Receta simple</td>
                                        <td>Amoxicilina, Ibuprofeno</td>
                                        <td><span class="badge bg-secondary">Expirada</span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                                            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i></button>
                                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- SECCIÓN DE ARCHIVOS -->
<div class="tab-pane fade" id="archivos" role="tabpanel" aria-labelledby="archivos-tab">
    <div class="accordion" id="accordionArchivos">
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingArchivos">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" 
                        data-bs-target="#collapseArchivos" aria-expanded="true" 
                        aria-controls="collapseArchivos">
                    <i class="bi bi-folder2-open me-2"></i> Documentos y archivos
                </button>
            </h2>
            <div id="collapseArchivos" class="accordion-collapse collapse show" 
                 aria-labelledby="headingArchivos" data-bs-parent="#accordionArchivos">
                <div class="accordion-body">
                    <!-- Sección para subir archivos -->
                    <div class="form-container mb-4">
                        <h5 class="mb-3"><i class="bi bi-cloud-upload me-2"></i>Subir documentos</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="file-type" class="form-label">Tipo de documento</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                    <select class="form-select" id="file-type">
                                        <option selected>Seleccionar...</option>
                                        <option value="lab-results">Resultados de laboratorio</option>
                                        <option value="imaging">Imágenes diagnósticas</option>
                                        <option value="referrals">Remisiones</option>
                                        <option value="discharge">Nota de alta</option>
                                        <option value="other">Otro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="file-date" class="form-label">Fecha del documento</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" class="form-control" id="file-date">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <label for="file-description" class="form-label">Descripción</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                    <input type="text" class="form-control" id="file-description" placeholder="Ej: Hemograma completo, Radiografía de tórax">
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <div class="border rounded p-4 text-center bg-light">
                                    <i class="bi bi-cloud-arrow-up display-4 text-primary"></i>
                                    <h5 class="mt-2">Arrastre archivos aquí o haga clic para seleccionar</h5>
                                    <p class="text-muted">Formatos aceptados: PDF, JPG, PNG, DICOM</p>
                                    <input type="file" class="d-none" id="file-upload">
                                    <button class="btn btn-outline-primary" onclick="document.getElementById('file-upload').click()">
                                        <i class="bi bi-folder"></i> Seleccionar archivos
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 text-end">
                                <button type="button" class="btn btn-outline-primary me-2">
                                    <i class="bi bi-x-circle"></i> Cancelar
                                </button>
                                <button type="button" class="btn btn-primary">
                                    <i class="bi bi-cloud-upload"></i> Subir archivos
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sección de archivos existentes -->
                    <div class="row">
                        <div class="col-12 mb-3">
                            <h5><i class="bi bi-folder me-2"></i>Documentos del paciente</h5>
                        </div>
                        
                        <!-- Filtros y búsqueda -->
                        <div class="col-12 mb-3">
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <div class="input-group me-2" style="max-width: 300px;">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" class="form-control" placeholder="Buscar documentos...">
                                </div>
                                <select class="form-select me-2" style="max-width: 200px;">
                                    <option selected>Todos los tipos</option>
                                    <option>Resultados de laboratorio</option>
                                    <option>Imágenes diagnósticas</option>
                                    <option>Remisiones</option>
                                    <option>Notas de alta</option>
                                </select>
                                <button class="btn btn-outline-primary me-2">
                                    <i class="bi bi-funnel"></i> Filtrar
                                </button>
                                <div class="ms-auto">
                                    <button class="btn btn-outline-primary">
                                        <i class="bi bi-sort-down"></i> Más recientes<button class="btn btn-outline-primary">
                                        <i class="bi bi-sort-down"></i> Más recientes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tarjetas de archivos -->
                    <div class="row">
                        <!-- Documento 1 -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light d-flex align-items-center">
                                    <i class="bi bi-file-earmark-pdf text-danger me-2 fs-4"></i>
                                    <div>
                                        <h6 class="mb-0">Resultados Hemograma</h6>
                                        <small class="text-muted">PDF - 1.2 MB</small>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Hemograma completo realizado en Laboratorio Central. Incluye química sanguínea completa y electrolitos.</p>
                                    <p class="small text-muted mb-0">
                                        <i class="bi bi-calendar me-1"></i> 15/03/2023
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-top">
                                    <div class="btn-group w-100">
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download"></i> Descargar
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Documento 2 -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light d-flex align-items-center">
                                    <i class="bi bi-file-earmark-image text-primary me-2 fs-4"></i>
                                    <div>
                                        <h6 class="mb-0">Radiografía de Tórax</h6>
                                        <small class="text-muted">DICOM - 8.5 MB</small>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Radiografía de tórax anteroposterior y lateral. Sin hallazgos significativos. Control anual.</p>
                                    <p class="small text-muted mb-0">
                                        <i class="bi bi-calendar me-1"></i> 27/02/2023
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-top">
                                    <div class="btn-group w-100">
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download"></i> Descargar
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Documento 3 -->
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100">
                                <div class="card-header bg-light d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text text-success me-2 fs-4"></i>
                                    <div>
                                        <h6 class="mb-0">Nota de Remisión</h6>
                                        <small class="text-muted">PDF - 0.5 MB</small>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Remisión a especialista en Cardiología para evaluación de soplo cardíaco grado I/VI.</p>
                                    <p class="small text-muted mb-0">
                                        <i class="bi bi-calendar me-1"></i> 10/01/2023
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-top">
                                    <div class="btn-group w-100">
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Ver
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-download"></i> Descargar
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Paginación -->
                    <div class="row mt-3">
                        <div class="col-12">
                            <nav aria-label="Paginación de documentos">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item disabled">
                                        <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Anterior</a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#">Siguiente</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script para inicializar los componentes interactivos -->
<script>
    // Código para inicializar los tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
    
    // Código para el placeholder del editor de contenido
    const editorContent = document.querySelector('.editor-content');
    const editorPlaceholder = document.querySelector('.editor-placeholder');
    
    if (editorContent && editorPlaceholder) {
        editorContent.addEventListener('focus', function() {
            editorPlaceholder.style.display = 'none';
        });
        
        editorContent.addEventListener('blur', function() {
            if (editorContent.textContent.trim() === '') {
                editorPlaceholder.style.display = 'block';
            }
        });
    }
    
    // Código para manejar los botones de formato en el editor
    const toolbarButtons = document.querySelectorAll('.toolbar-btn');
    
    toolbarButtons.forEach(button => {
        button.addEventListener('click', function() {
            const command = this.getAttribute('data-command');
            if (command) {
                document.execCommand(command, false, null);
                editorContent.focus();
            }
        });
    });
    
    // Mapeo de botones a comandos de execCommand
    document.querySelector('.toolbar-btn[title="Negrita"]')?.setAttribute('data-command', 'bold');
    document.querySelector('.toolbar-btn[title="Cursiva"]')?.setAttribute('data-command', 'italic');
    document.querySelector('.toolbar-btn[title="Subrayado"]')?.setAttribute('data-command', 'underline');
    document.querySelector('.toolbar-btn[title="Lista con viñetas"]')?.setAttribute('data-command', 'insertUnorderedList');
    document.querySelector('.toolbar-btn[title="Lista numerada"]')?.setAttribute('data-command', 'insertOrderedList');
</script>


</div>

<!-- Agrega este código para depuración temporal (elimínalo después) -->
<?php if (isset($lastConsultation)): ?>
<div class="d-none">
    <h3>Debug: Estructura de lastConsultation</h3>
    <pre><?php print_r($lastConsultation); ?></pre>
</div>
<?php endif; ?>