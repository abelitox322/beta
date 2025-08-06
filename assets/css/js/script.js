/**
 * Script principal para el sistema de historias médicas
 */
document.addEventListener('DOMContentLoaded', function() {
    // Auto ocultar alertas después de 5 segundos
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
    
    // Inicializar tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Manejar formulario dinámico de prescripciones
    const addPrescriptionBtn = document.querySelector('#add-prescription');
    if (addPrescriptionBtn) {
        addPrescriptionBtn.addEventListener('click', function() {
            const prescriptionsContainer = document.querySelector('#prescriptions-container');
            const index = document.querySelectorAll('.prescription-item').length;
            
            const template = `
                <div class="prescription-item mb-3 p-3 border rounded">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Medicamento</label>
                            <input type="text" name="prescriptions[${index}][medicine_name]" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Dosis</label>
                            <input type="text" name="prescriptions[${index}][dose]" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Frecuencia</label>
                            <input type="text" name="prescriptions[${index}][frequency]" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Duración</label>
                            <input type="text" name="prescriptions[${index}][duration]" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Instrucciones</label>
                        <textarea name="prescriptions[${index}][instructions]" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="button" class="btn btn-sm btn-danger remove-prescription">Eliminar</button>
                </div>
            `;
            
            // Insertar template
            prescriptionsContainer.insertAdjacentHTML('beforeend', template);
            
            // Agregar evento para eliminar prescripción
            document.querySelectorAll('.remove-prescription').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.prescription-item').remove();
                });
            });
        });
    }
    
    // Manejador para formulario de antecedentes médicos
    const addMedicalHistoryForms = document.querySelectorAll('.add-medical-history-form');
    addMedicalHistoryForms.forEach(form => {
        const typeSelect = form.querySelector('select[name="type"]');
        const formTitle = form.querySelector('.form-title');
        
        if (typeSelect && formTitle) {
            typeSelect.addEventListener('change', function() {
                // Actualizar título del formulario basado en la selección
                const selectedOption = this.options[this.selectedIndex];
                formTitle.textContent = `Agregar ${selectedOption.text}`;
            });
        }
    });
    
    // Validación básica de formularios
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        });
    });
    
    // Cálculo automático de IMC
    const weightInput = document.getElementById('weight');
    const heightInput = document.getElementById('height');
    const bmiOutput = document.getElementById('bmi-result');
    
    if (weightInput && heightInput && bmiOutput) {
        const calculateBMI = () => {
            const weight = parseFloat(weightInput.value);
            const height = parseFloat(heightInput.value);
            
            if (weight > 0 && height > 0) {
                const heightInMeters = height / 100;
                const bmi = weight / (heightInMeters * heightInMeters);
                bmiOutput.textContent = bmi.toFixed(2);
                
                // Clasificación IMC
                let bmiClass = '';
                if (bmi < 18.5) bmiClass = 'text-warning';
                else if (bmi < 25) bmiClass = 'text-success';
                else if (bmi < 30) bmiClass = 'text-warning';
                else bmiClass = 'text-danger';
                
                bmiOutput.className = bmiClass;
            } else {
                bmiOutput.textContent = '--';
                bmiOutput.className = '';
            }
        };
        
        weightInput.addEventListener('input', calculateBMI);
        heightInput.addEventListener('input', calculateBMI);
        
        // Calcular IMC inicial
        if (weightInput.value && heightInput.value) {
            calculateBMI();
        }
    }
});