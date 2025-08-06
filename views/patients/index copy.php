<h1 class="mb-4">Lista de Pacientes</h1>

<div class="row mb-4">
    <div class="col">
        <a href="index.php?controller=patient&action=create" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Nuevo Paciente
        </a>
    </div>
    <div class="col-md-4">
        <div class="input-group">
            <input type="text" id="searchPatient" class="form-control" placeholder="Buscar paciente...">
            <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
</div>

<?php if (empty($patients)): ?>
    <div class="alert alert-info">
        No hay pacientes registrados todavía.
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4" id="patients-container">
        <?php foreach ($patients as $patient): ?>
            <div class="col">
                <div class="card patient-card h-100">
                    <div class="card-body text-center">
                        <img src="assets/uploads/<?= $patient['image'] ?? 'defaultUser.png' ?>" class="patient-image mb-3" alt="<?= htmlspecialchars($patient['name']) ?>">
                        <h5 class="card-title"><?= htmlspecialchars($patient['name']) ?></h5>
                        <p class="card-text">
                            <small class="text-muted">
                                <?= !empty($patient['dob']) ? date('d/m/Y', strtotime($patient['dob'])) : 'Fecha de nacimiento no disponible' ?>
                                (<?= !empty($patient['dob']) ? floor((time() - strtotime($patient['dob'])) / 31557600) : '?' ?> años)
                            </small>
                        </p>
                        <p class="card-text">
                            <i class="bi bi-envelope"></i> <?= htmlspecialchars($patient['email']) ?><br>
                            <i class="bi bi-telephone"></i> <?= htmlspecialchars($patient['phone']) ?>
                        </p>
                        <div class="d-grid">
                            <a href="index.php?controller=patient&action=viewPatient&id=<?= $patient['id'] ?>" class="btn btn-primary">
                                Ver Historial
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
    // Funcionalidad de búsqueda
    document.getElementById('searchPatient').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const patientCards = document.querySelectorAll('#patients-container .col');
        
        patientCards.forEach(card => {
            const name = card.querySelector('.card-title').textContent.toLowerCase();
            const email = card.querySelector('.card-text:nth-of-type(2)').textContent.toLowerCase();
            
            if (name.includes(searchTerm) || email.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>