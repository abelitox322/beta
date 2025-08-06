<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Detalle de Consulta <p><?php if (isset($consultation['doctor']) && isset($consultation['doctor']['name'])): ?>
        <div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Información de la Consulta</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($consultation['consultation_date'])) ?>
            </div>
            <div class="col-md-6">
                <strong>Médico:</strong> <?= htmlspecialchars($consultation['doctor_name'] ?? 'No especificado') ?>
            </div>
        </div>
        
        <!-- Resto del contenido de la consulta -->
    </div>
</div>
<?php else: ?>
<div class="mb-3">
    <strong>Doctor:</strong> 
    <span><?php 
                if (isset($consultation['doctor_name'])) {
                    echo htmlspecialchars($consultation['doctor_name']);
                } else {
                    echo 'No especificado (doctor_name no está presente)';
                    // Mostrar claves disponibles para depuración
                    echo '<br><small>Claves disponibles: ' . implode(', ', array_keys($consultation)) . '</small>';
                }
                ?></span>
</div>
<?php endif; ?></p></h1>
    <div>
        <a href="index.php?controller=patient&action=viewPatient&id=<?= $patient['id'] ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Volver al Paciente
        </a>
        <a href="index.php?controller=consultation&action=edit&id=<?= $consultation['id'] ?>&patient_id=<?= $patient['id'] ?>" class="btn btn-primary ms-2">
            <i class="bi bi-pencil"></i> Editar
        </a>
    </div>
</div>

<div class="alert alert-info">
    <div class="d-flex align-items-center">
        <img src="assets/uploads/<?= $patient['image'] ?? 'defaultUser.png' ?>" alt="<?= htmlspecialchars($patient['name']) ?>" class="me-3" style="width: 60px; height: 60px; border-radius: 50%;">
        <div>
            <h5 class="mb-0"><?= htmlspecialchars($patient['name']) ?></h5>
            <p class="mb-0">
                <?= !empty($patient['dob']) ? date('d/m/Y', strtotime($patient['dob'])) : 'Sin fecha' ?> 
                (<?= !empty($patient['dob']) ? floor((time() - strtotime($patient['dob'])) / 31557600) : '?' ?> años)
                · <?= $patient['gender'] == 'male' ? 'Masculino' : 'Femenino' ?>
            </p>
        </div>
        <div class="ms-auto">
            <span class="badge bg-info">
                <?= date('d/m/Y H:i', strtotime($consultation['consultation_date'])) ?>
            </span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Motivo de la consulta</h5>
            </div>
            <div class="card-body">
                <p><?= nl2br(htmlspecialchars($consultation['reason'])) ?></p>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Diagnóstico y tratamiento</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($consultation['diagnosis'])): ?>
                    <div class="mb-3">
                        <h6>Diagnóstico:</h6>
                        <p><?= nl2br(htmlspecialchars($consultation['diagnosis'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($consultation['treatment'])): ?>
                    <div class="mb-3">
                        <h6>Tratamiento:</h6>
                        <p><?= nl2br(htmlspecialchars($consultation['treatment'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($consultation['observations'])): ?>
                    <div class="mb-3">
                        <h6>Observaciones:</h6>
                        <p><?= nl2br(htmlspecialchars($consultation['observations'])) ?></p>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($consultation['next_appointment'])): ?>
                    <div>
                        <h6>Próxima cita:</h6>
                        <p><?= date('d/m/Y H:i', strtotime($consultation['next_appointment'])) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if (!empty($consultation['prescriptions'])): ?>
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Prescripciones</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($consultation['prescriptions'] as $prescription): ?>
                        <div class="prescription-item">
                            <div class="prescription-medicine"><?= htmlspecialchars($prescription['medicine_name']) ?></div>
                            <div class="prescription-details">
                                <span><strong>Dosis:</strong> <?= htmlspecialchars($prescription['dose']) ?></span> · 
                                <span><strong>Frecuencia:</strong> <?= htmlspecialchars($prescription['frequency']) ?></span> · 
                                <span><strong>Duración:</strong> <?= htmlspecialchars($prescription['duration']) ?></span>
                            </div>
                            <?php if (!empty($prescription['instructions'])): ?>
                                <div class="prescription-details">
                                    <strong>Instrucciones:</strong> <?= htmlspecialchars($prescription['instructions']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-md-5">
        <?php if (!empty($consultation['vital_signs'])): ?>
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Signos vitales</h5>
                </div>
                <div class="card-body">
                    <div class="vital-signs-container">
                        <?php if (!empty($consultation['vital_signs']['weight'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['weight'] ?> kg</div>
                                <div class="vital-sign-label">Peso</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['height'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['height'] ?> cm</div>
                                <div class="vital-sign-label">Estatura</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['bmi'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value">
                                    <?= $consultation['vital_signs']['bmi'] ?>
                                    <?php
                                    $bmi = $consultation['vital_signs']['bmi'];
                                    $bmiClass = '';
                                    $bmiText = '';
                                    
                                    if ($bmi < 18.5) {
                                        $bmiClass = 'text-warning';
                                        $bmiText = 'Bajo peso';
                                    } elseif ($bmi < 25) {
                                        $bmiClass = 'text-success';
                                        $bmiText = 'Normal';
                                    } elseif ($bmi < 30) {
                                        $bmiClass = 'text-warning';
                                        $bmiText = 'Sobrepeso';
                                    } else {
                                        $bmiClass = 'text-danger';
                                        $bmiText = 'Obesidad';
                                    }
                                    ?>
                                </div>
                                <div class="vital-sign-label">IMC <span class="<?= $bmiClass ?>">(<?= $bmiText ?>)</span></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['temperature'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['temperature'] ?> °C</div>
                                <div class="vital-sign-label">Temperatura</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['blood_pressure_systolic']) && !empty($consultation['vital_signs']['blood_pressure_diastolic'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['blood_pressure_systolic'] ?>/<?= $consultation['vital_signs']['blood_pressure_diastolic'] ?></div>
                                <div class="vital-sign-label">Presión Arterial</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['heart_rate'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['heart_rate'] ?> lpm</div>
                                <div class="vital-sign-label">Frecuencia Cardíaca</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['respiratory_rate'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['respiratory_rate'] ?> rpm</div>
                                <div class="vital-sign-label">Frecuencia Respiratoria</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($consultation['vital_signs']['oxygen_saturation'])): ?>
                            <div class="vital-sign-card">
                                <div class="vital-sign-value"><?= $consultation['vital_signs']['oxygen_saturation'] ?> %</div>
                                <div class="vital-sign-label">Saturación de Oxígeno</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="d-flex justify-content-end mb-5">
    <form action="index.php?controller=consultation&action=delete&id=<?= $consultation['id'] ?>&patient_id=<?= $patient['id'] ?>" method="POST" onsubmit="return confirm('¿Está seguro de eliminar esta consulta? Esta acción no se puede deshacer.')">
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash"></i> Eliminar Consulta
        </button>
    </form>
</div>