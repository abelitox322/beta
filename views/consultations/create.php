<h1 class="mb-4">Nueva Consulta Médica</h1>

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
    </div>
</div>

<form action="index.php?controller=consultation&action=store" method="POST" class="needs-validation" novalidate>
    <input type="hidden" name="medical_record_id" value="<?= $medicalRecordId ?>">
    <input type="hidden" name="user_id" value="<?= $patient['id'] ?>">
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Motivo de la consulta</h5>
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label for="reason" class="form-label">Motivo *</label>
                <textarea class="form-control" id="reason" name="reason" rows="3" required></textarea>
                <div class="invalid-feedback">
                    Por favor, ingrese el motivo de la consulta.
                </div>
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
                    <input type="number" class="form-control" id="weight" name="weight" step="0.01">
                </div>
                <div class="col-md-3">
                    <label for="height" class="form-label">Estatura (cm)</label>
                    <input type="number" class="form-control" id="height" name="height">
                </div>
                <div class="col-md-3">
                    <label for="bmi-result" class="form-label">IMC</label>
                    <div class="input-group">
                        <span class="form-control" id="bmi-result">--</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="temperature" class="form-label">Temperatura (°C)</label>
                    <input type="number" class="form-control" id="temperature" name="temperature" step="0.1">
                </div>
                <div class="col-md-3">
                    <label for="blood_pressure_systolic" class="form-label">P.A. Sistólica (mmHg)</label>
                    <input type="number" class="form-control" id="blood_pressure_systolic" name="blood_pressure_systolic">
                </div>
                <div class="col-md-3">
                    <label for="blood_pressure_diastolic" class="form-label">P.A. Diastólica (mmHg)</label>
                    <input type="number" class="form-control" id="blood_pressure_diastolic" name="blood_pressure_diastolic">
                </div>
                <div class="col-md-3">
                    <label for="heart_rate" class="form-label">Frecuencia cardíaca (lpm)</label>
                    <input type="number" class="form-control" id="heart_rate" name="heart_rate">
                </div>
                <div class="col-md-3">
                    <label for="respiratory_rate" class="form-label">Frecuencia respiratoria (rpm)</label>
                    <input type="number" class="form-control" id="respiratory_rate" name="respiratory_rate">
                </div>
                <div class="col-md-3">
                    <label for="oxygen_saturation" class="form-label">Saturación de oxígeno (%)</label>
                    <input type="number" class="form-control" id="oxygen_saturation" name="oxygen_saturation">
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
                <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="treatment" class="form-label">Tratamiento</label>
                <textarea class="form-control" id="treatment" name="treatment" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="observations" class="form-label">Observaciones</label>
                <textarea class="form-control" id="observations" name="observations" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="next_appointment" class="form-label">Próxima cita</label>
                <input type="datetime-local" class="form-control" id="next_appointment" name="next_appointment">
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
                <!-- Las prescripciones se agregarán aquí dinámicamente -->
            </div>
        </div>
    </div>
    
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-5">
        <a href="index.php?controller=patient&action=viewPatient&id=<?= $patient['id'] ?>" class="btn btn-secondary">Cancelar</a>
        <button type="submit" class="btn btn-primary">Guardar Consulta</button>
    </div>
</form>