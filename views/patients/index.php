  <div class="card card-body bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="row">
              <div class="col-md-4 col-xl-3">
                <form class="position-relative">
                  <input type="text" class="form-control product-search ps-5 bg-white" id="searchPatient"
                    placeholder="Buscar Pacientes...">
                  <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
                </form>
              </div>
              <div class="col-md-8 col-xl-9 text-end d-flex justify-content-md-end justify-content-center mt-3 mt-md-0">

                <a  href="index.php?controller=patient&action=create"  class="btn btn-primary d-flex align-items-center">
                  <i class="ti ti-users text-white me-1 fs-5"></i> Nuevo Paciente
                </a>
              </div>
            </div>
          </div>

<?php if (empty($patients)): ?>
    <div class="alert alert-info">
        No hay pacientes registrados todavía.
    </div>
<?php else: ?>
    <div class="row" id="patients-container">
        <?php foreach ($patients as $patient): ?>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body p-4">
                        <img src="assets/uploads/<?= $patient['image'] ?? 'default.png' ?>" 
                             alt="modernize-img"
                             class="img-fluid rounded-circle mb-4" 
                             width="80" 
                             height="80">
                        
                        <h4 class="card-title"><?= htmlspecialchars($patient['name']) ?></h4>
                        
                        <p class="badge text-bg-light fs-2 py-1 px-2 lh-sm mt-0">
                            <?= htmlspecialchars($patient['email']) ?>
                        </p>
                        
                        <div class="d-flex align-items-center gap-4 mb-3">
                            <div class="vstack ms-0">
                                <div class="hstack gap-6">
                                    <i class="ti ti-phone text-dark fs-6"></i>
                                    <p class="mb-0"><?= htmlspecialchars($patient['phone']) ?></p>
                                </div>
                                <div class="hstack gap-6">
                                    <i class="ti ti-old text-dark fs-6"></i>
                                    <p class="mb-0">
                                        <?= !empty($patient['dob']) ? floor((time() - strtotime($patient['dob'])) / 31557600) : '?' ?> años
                                    </p>
                                </div>
                                <div class="hstack gap-6">
                                    <i class="ti ti-gender-bigender text-dark fs-6"></i>
                                    <p class="mb-0">
<?= isset($patient['gender']) 
    ? ($patient['gender'] === 'male' 
        ? 'Masculino' 
        : ($patient['gender'] === 'female' 
            ? 'Femenino' 
            : htmlspecialchars($patient['gender']))) 
    : 'No especificado' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                         <a href="index.php?controller=patient&action=viewPatient&id=<?= $patient['id'] ?>" 
                           class="btn bg-primary-subtle text-primary mb-3 w-100">
                            Historial
                        </a>
                        
                        <a href="index.php?controller=patient&action=viewPatient&id=<?= $patient['id'] ?>" 
                           class="btn bg-secondary-subtle text-secondary w-100">
                            Nueva Consulta
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
    // Funcionalidad de búsqueda adaptada para el nuevo HTML
    document.getElementById('searchPatient').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const patientCards = document.querySelectorAll('#patients-container .col-sm-6');
        
        patientCards.forEach(card => {
            const name = card.querySelector('.card-title').textContent.toLowerCase();
            const email = card.querySelector('.badge').textContent.toLowerCase();
            const phone = card.querySelector('.ti-phone').nextElementSibling.textContent.toLowerCase();
            
            if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    });

    // Funcionalidad adicional para los botones (opcional)
    document.addEventListener('DOMContentLoaded', function() {
        // Funcionalidad para el botón "Historial"
        document.querySelectorAll('.btn.bg-primary-subtle').forEach(button => {
            if (button.textContent.trim() === 'Historial') {
                button.addEventListener('click', function() {
                    // Obtener el ID del paciente desde el enlace "Nueva Consulta"
                    const consultaLink = this.nextElementSibling;
                    if (consultaLink && consultaLink.href) {
                        window.location.href = consultaLink.href;
                    }
                });
            }
        });
    });
</script>