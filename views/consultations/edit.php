<h1 class="mb-4">Editar Consulta Médica</h1>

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

<form action="index.php?controller=consultation&action=update" method="POST" class="needs-validation" novalidate>
    <input type="hidden" name="consultation_id" value="<?= $consultation['id'] ?>">
    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Motivo de la consulta</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="reason" class="form-label">Motivo *</label>
                <textarea class="form-control" id="reason" name="reason" rows="3" readonly><?= htmlspecialchars($consultation['reason']) ?></textarea>
                <small class="text-muted">El motivo de la consulta no se puede editar.</small>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Signos vitales</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="weight" class="form-label">Peso (kg)</label>
                    <input type="number" class="form-control" id="weight" name="weight" step="0.01" value="<?= !empty($consultation['vital_signs']['weight']) ? $consultation['vital_signs']['weight'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="height" class="form-label">Estatura (cm)</label>
                    <input type="number" class="form-control" id="height" name="height" value="<?= !empty($consultation['vital_signs']['height']) ? $consultation['vital_signs']['height'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="bmi-result" class="form-label">IMC</label>
                    <div class="input-group">
                        <span class="form-control" id="bmi-result"><?= !empty($consultation['vital_signs']['bmi']) ? $consultation['vital_signs']['bmi'] : '--' ?></span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="temperature" class="form-label">Temperatura (°C)</label>
                    <input type="number" class="form-control" id="temperature" name="temperature" step="0.1" value="<?= !empty($consultation['vital_signs']['temperature']) ? $consultation['vital_signs']['temperature'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="blood_pressure_systolic" class="form-label">P.A. Sistólica (mmHg)</label>
                    <input type="number" class="form-control" id="blood_pressure_systolic" name="blood_pressure_systolic" value="<?= !empty($consultation['vital_signs']['blood_pressure_systolic']) ? $consultation['vital_signs']['blood_pressure_systolic'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="blood_pressure_diastolic" class="form-label">P.A. Diastólica (mmHg)</label>
                    <input type="number" class="form-control" id="blood_pressure_diastolic" name="blood_pressure_diastolic" value="<?= !empty($consultation['vital_signs']['blood_pressure_diastolic']) ? $consultation['vital_signs']['blood_pressure_diastolic'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="heart_rate" class="form-label">Frecuencia cardíaca (lpm)</label>
                    <input type="number" class="form-control" id="heart_rate" name="heart_rate" value="<?= !empty($consultation['vital_signs']['heart_rate']) ? $consultation['vital_signs']['heart_rate'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="respiratory_rate" class="form-label">Frecuencia respiratoria (rpm)</label>
                    <input type="number" class="form-control" id="respiratory_rate" name="respiratory_rate" value="<?= !empty($consultation['vital_signs']['respiratory_rate']) ? $consultation['vital_signs']['respiratory_rate'] : '' ?>">
                </div>
                <div class="col-md-3">
                    <label for="oxygen_saturation" class="form-label">Saturación de oxígeno (%)</label>
                    <input type="number" class="form-control" id="oxygen_saturation" name="oxygen_saturation" value="<?= !empty($consultation['vital_signs']['oxygen_saturation']) ? $consultation['vital_signs']['oxygen_saturation'] : '' ?>">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Diagnóstico y tratamiento</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="diagnosis" class="form-label">Diagnóstico</label>
                <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3"><?= htmlspecialchars($consultation['diagnosis'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label for="treatment" class="form-label">Tratamiento</label>
                <textarea class="form-control" id="treatment" name="treatment" rows="3"><?= htmlspecialchars($consultation['treatment'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label for="observations" class="form-label">Observaciones</label>
                <textarea class="form-control" id="observations" name="observations" rows="3"><?= htmlspecialchars($consultation['observations'] ?? '') ?></textarea>
            </div>
            <div class="mb-3">
                <label for="next_appointment" class="form-label">Próxima cita</label>
                <input type="datetime-local" class="form-control" id="next_appointment" name="next_appointment" value="<?= !empty($consultation['next_appointment']) ? date('Y-m-d\TH:i', strtotime($consultation['next_appointment'])) : '' ?>">
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Prescripciones</h5>
            <button type="button" class="btn btn-sm btn-primary" id="add-prescription">
                <i class="bi bi-plus-lg"></i> Agregar medicamento
            </button>
        </div>
        <div class="card-body">
            <div id="prescriptions-container">
                <?php if (!empty($consultation['prescriptions'])): ?>
                    <?php foreach ($consultation['prescriptions'] as $index => $prescription): ?>
                        <div class="prescription-item mb-3 p-3 border rounded">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Medicamento</label>
                                    <input type="text" name="prescriptions[<?= $index ?>][medicine_name]" class="form-control" value="<?= htmlspecialchars($prescription['medicine_name']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Dosis</label>
                                    <input type="text" name="prescriptions[<?= $index ?>][dose]" class="form-control" value="<?= htmlspecialchars($prescription['dose']) ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Frecuencia</label>
                                    <input type="text" name="prescriptions[<?= $index ?>][frequency]" class="form-control" value="<?= htmlspecialchars($prescription['frequency']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">Duración</label>
                                    <input type="text" name="prescriptions[<?= $index ?>][duration]" class="form-control" value="<?= htmlspecialchars($prescription['duration']) ?>" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Instrucciones</label>
                                <textarea name="prescriptions[<?= $index ?>][instructions]" class="form-control" rows="2"><?= htmlspecialchars($prescription['instructions'] ?? '') ?></textarea>
                            </div>
                            <button type="button" class="btn btn-sm btn-danger remove-prescription">Eliminar</button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-5">
    <a href="index.php?controller=consultation&action=viewConsultation&id=<?= $consultation['id'] ?>&patient_id=<?= $patient['id'] ?>" class="btn btn-secondary">Cancelar</a>
    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
    </div>
</form>