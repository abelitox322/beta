/**
 * Script principal para el sistema de historias médicas
 */
document.addEventListener('DOMContentLoaded', function() {
    // Auto ocultar alertas después de 5 segundos
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            if (alert && typeof bootstrap !== 'undefined') {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        });
    }, 5000);
    
    // Inicializar tooltips
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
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
    
    // Búsqueda de pacientes en tiempo real
    const searchInput = document.getElementById('searchPatient');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const patientCards = document.querySelectorAll('#patients-container .col');
            
            patientCards.forEach(card => {
                const name = card.querySelector('.card-title')?.textContent.toLowerCase() || '';
                const email = card.querySelector('.card-text:nth-of-type(2)')?.textContent.toLowerCase() || '';
                const phone = card.querySelector('.card-text:nth-of-type(3)')?.textContent.toLowerCase() || '';
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || phone.includes(searchTerm)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    // Tabs para historial médico
    const tabLinks = document.querySelectorAll('.nav-tabs .nav-link');
    tabLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Desactivar todos los tabs
            tabLinks.forEach(l => l.classList.remove('active'));
            
            // Activar el tab actual
            this.classList.add('active');
            
            // Ocultar todos los contenidos de tabs
            const tabContents = document.querySelectorAll('.tab-pane');
            tabContents.forEach(content => content.classList.remove('show', 'active'));
            
            // Mostrar el contenido del tab seleccionado
            const target = document.querySelector(this.getAttribute('data-bs-target'));
            if (target) {
                target.classList.add('show', 'active');
            }
        });
    });
    
    // Confirmación para eliminar elementos
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('¿Está seguro de que desea eliminar este elemento? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });
    
    // Manejador para filtrar consultas por fecha
    const dateFilterForm = document.getElementById('dateFilterForm');
    if (dateFilterForm) {
        dateFilterForm.addEventListener('submit', function(e) {
            const startDate = document.getElementById('startDate')?.value;
            const endDate = document.getElementById('endDate')?.value;
            
            if (!startDate && !endDate) {
                e.preventDefault();
                alert('Por favor, seleccione al menos una fecha para filtrar');
            }
        });
    }
    
    // Inicializar selects con búsqueda
    const selects = document.querySelectorAll('select.searchable');
    selects.forEach(select => {
        if (typeof bootstrap !== 'undefined') {
            new bootstrap.Select(select, {
                liveSearch: true,
                liveSearchPlaceholder: 'Buscar...',
                noneResultsText: 'No se encontraron resultados'
            });
        }
    });
    
    // Formatear campos de fecha automáticamente
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        // Si no tiene valor y no es un campo de filtro, establecer la fecha actual
        if (!input.value && !input.classList.contains('filter-date')) {
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            input.value = `${yyyy}-${mm}-${dd}`;
        }
    });
    
    // Mostrar médico asignado al paciente
    const doctorSelect = document.getElementById('doctor_id');
    const doctorInfo = document.getElementById('doctorInfo');
    
    if (doctorSelect && doctorInfo) {
        doctorSelect.addEventListener('change', function() {
            // Obtener el elemento option seleccionado
            const selectedOption = this.options[this.selectedIndex];
            const doctorName = selectedOption.text;
            const doctorSpecialty = selectedOption.getAttribute('data-specialty');
            
            // Actualizar información del médico
            doctorInfo.innerHTML = `
                <div class="alert alert-info">
                    <strong>Médico seleccionado:</strong> ${doctorName}
                    ${doctorSpecialty ? `<br><strong>Especialidad:</strong> ${doctorSpecialty}` : ''}
                </div>
            `;
        });
    }
    
    // Expandir y contraer secciones
    const toggleButtons = document.querySelectorAll('.toggle-section');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                const isVisible = targetSection.style.display !== 'none';
                targetSection.style.display = isVisible ? 'none' : 'block';
                
                // Cambiar icono
                const icon = this.querySelector('i');
                if (icon) {
                    icon.classList.toggle('bi-chevron-down');
                    icon.classList.toggle('bi-chevron-up');
                }
            }
        });
    });
});