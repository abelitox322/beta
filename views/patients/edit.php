<!-- Vista para editar un paciente -->
<div class="container">
    <h1 class="mb-4">Editar Paciente</h1>
    
    <!-- Mostrar mensajes de error si existen -->
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
    
    <form action="index.php?controller=patient&action=update" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="id" value="<?= $patient['id'] ?>">
        
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Información Personal</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre Completo</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($patient['name']) ?>" required>
                            <div class="invalid-feedback">
                                Por favor ingrese el nombre completo del paciente.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Fecha de Nacimiento</label>
                            <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?= !empty($patient['dob']) ? date('Y-m-d', strtotime($patient['dob'])) : '' ?>" required>
                            <div class="invalid-feedback">
                                Por favor ingrese la fecha de nacimiento.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="gender" class="form-label">Género</label>
                            <select class="form-select" id="gender" name="gender" disabled required>
                                <option value="">Seleccione...</option>
                                <option value="M" <?= $patient['gender'] === 'male' ? 'selected' : '' ?>>Masculino</option>
                                <option value="F" <?= $patient['gender'] === 'female' ? 'selected' : '' ?>>Femenino</option>
                                <option value="O" <?= $patient['gender'] === 'O' ? 'selected' : '' ?>>Otro</option>
                            </select>
                            <div class="invalid-feedback">
                                Por favor seleccione el género.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card mb-3">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Información de Contacto</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($patient['email']) ?>" disabled>
                            <div class="invalid-feedback">
                                Por favor ingrese un correo electrónico válido.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">Teléfono</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($patient['phone']) ?>">
                            <div class="invalid-feedback">
                                Por favor ingrese un número de teléfono válido.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Dirección</label>
                            <textarea class="form-control" id="address" name="address" rows="2"><?= htmlspecialchars($addresses[0]['address']) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Información Médica</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="blood_type" class="form-label">Tipo de Sangre</label>
                                    <select class="form-select" id="blood_type" name="blood_type">
                                        <option value="">Seleccione...</option>
                                        <option value="A+" <?= $patient['blood_type'] === 'A+' ? 'selected' : '' ?>>A+</option>
                                        <option value="A-" <?= $patient['blood_type'] === 'A-' ? 'selected' : '' ?>>A-</option>
                                        <option value="B+" <?= $patient['blood_type'] === 'B+' ? 'selected' : '' ?>>B+</option>
                                        <option value="B-" <?= $patient['blood_type'] === 'B-' ? 'selected' : '' ?>>B-</option>
                                        <option value="AB+" <?= $patient['blood_type'] === 'AB+' ? 'selected' : '' ?>>AB+</option>
                                        <option value="AB-" <?= $patient['blood_type'] === 'AB-' ? 'selected' : '' ?>>AB-</option>
                                        <option value="O+" <?= $patient['blood_type'] === 'O+' ? 'selected' : '' ?>>O+</option>
                                        <option value="O-" <?= $patient['blood_type'] === 'O-' ? 'selected' : '' ?>>O-</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="allergies" class="form-label">Alergias</label>
                                    <textarea class="form-control" id="allergies" name="allergies" rows="2"><?= htmlspecialchars($patient['allergies'] ?? '') ?></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="chronic_diseases" class="form-label">Enfermedades Crónicas</label>
                                    <textarea class="form-control" id="chronic_diseases" name="chronic_diseases" rows="2"><?= htmlspecialchars($patient['chronic_diseases'] ?? '') ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="medications" class="form-label">Medicamentos Actuales</label>
                                    <textarea class="form-control" id="medications" name="medications" rows="2"><?= htmlspecialchars($patient['medications'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notas Adicionales</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"><?= htmlspecialchars($patient['notes'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between">
        <a href="index.php?controller=patient&action=view&id=<?= $patient['id'] ?>" class="btn btn-secondary">Cancelar</a>

            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        </div>
    </form>
</div>

<script>
// Script para validación del formulario Bootstrap
(function () {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })
})()
</script>