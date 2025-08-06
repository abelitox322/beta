<?php
/**
 * Controlador para gestionar pacientes
 */
class PatientController extends Controller
{
    private $patientModel;
    
    public function __construct()
    {
        $this->patientModel = new Patient();
        
        // Verificar si el usuario está logueado
        if (!$this->isLoggedIn() && !in_array($this->get('action'), ['login'])) {
            $this->redirect('index.php?controller=auth&action=login');
        }
    }
/**
 * Mostrar lista de pacientes
 */
public function index()
{
    // Verificar si el usuario actual es un doctor
    $isDoctor = false;
    if (isset($_SESSION['user']) && isset($_SESSION['user']['role']) && $_SESSION['user']['role'] == 'doctor') {
        $isDoctor = true;
    }
    
    $patients = $this->patientModel->getAllPatients();
    $this->view('patients/index', [
        'title' => 'Lista de Pacientes',
        'patients' => $patients,
        'isDoctor' => $isDoctor
    ]);
}
    
    /**
     * Mostrar formulario para crear un paciente
     */
    public function create()
    {
        $this->view('patients/create', [
            'title' => 'Nuevo Paciente'
        ]);
    }
    
    /**
     * Procesar formulario para crear un paciente
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=patient&action=create');
        }
        
        $data = $this->post();
        
        // Validar datos
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'El nombre es obligatorio';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'El correo electrónico es obligatorio';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El correo electrónico no es válido';
        }
        
        if (empty($data['phone'])) {
            $errors[] = 'El teléfono es obligatorio';
        }
        
        if (empty($data['password'])) {
            $errors[] = 'La contraseña es obligatoria';
        } elseif (strlen($data['password']) < 6) {
            $errors[] = 'La contraseña debe tener al menos 6 caracteres';
        }
        
        if (!empty($errors)) {
            $this->view('patients/create', [
                'title' => 'Nuevo Paciente',
                'errors' => $errors,
                'data' => $data
            ]);
            return;
        }
        
        try {
            // Crear paciente
            $patientId = $this->patientModel->createPatient($data);
            
            // Redireccionar a la lista de pacientes con mensaje de éxito
            $_SESSION['success_message'] = 'Paciente creado correctamente';
            $this->redirect('index.php?controller=patient&action=index');
            
        } catch (Exception $e) {
            $this->view('patients/create', [
                'title' => 'Nuevo Paciente',
                'errors' => [$e->getMessage()],
                'data' => $data
            ]);
        }
    }
    
/**
 * Mostrar detalles de un paciente
 */
public function viewPatient()
{
    $id = $this->get('id');
    
    if (!$id) {
        $this->redirect('index.php?controller=patient&action=index');
    }
    
    $patient = $this->patientModel->findById($id);
    
    if (!$patient) {
        $_SESSION['error_message'] = 'Paciente no encontrado';
        $this->redirect('index.php?controller=patient&action=index');
    }
    
    // Obtener direcciones del paciente
    $addresses = $this->patientModel->getPatientAddresses($id);
    
    // Obtener doctor actual
    $currentDoctor = $this->getCurrentDoctor();
    
    if (!$currentDoctor) {
        $_SESSION['error_message'] = 'No se encontró información del doctor actual';
        $this->redirect('index.php?controller=patient&action=index');
    }
    
    // Obtener o crear historia médica
    $medicalRecordModel = new MedicalRecord();
    $medicalRecordId = $medicalRecordModel->createOrGet($id, $currentDoctor['id']);
    
    // Verificar si el usuario actual es un doctor
    $isDoctor = isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'doctor';
    
    // Obtener consultas según el rol
    if ($isDoctor) {
        // Si es doctor, obtener todas las consultas del paciente
        $consultations = $medicalRecordModel->getAllPatientConsultations($id);
    } else {
        // Si no es doctor, obtener solo las consultas de este registro médico
        $consultations = $medicalRecordModel->getConsultations($medicalRecordId);
    }
    
    // Obtener la última consulta con signos vitales
    $lastConsultation = $medicalRecordModel->getLastConsultationWithVitalSigns($id);
    
    // Obtener antecedentes médicos
    $medicalHistory = [
        'pathological' => $medicalRecordModel->getMedicalHistory($medicalRecordId, 'pathological'),
        'non_pathological' => $medicalRecordModel->getMedicalHistory($medicalRecordId, 'non_pathological'),
        'hereditary' => $medicalRecordModel->getMedicalHistory($medicalRecordId, 'hereditary'),
        'allergies' => $medicalRecordModel->getMedicalHistory($medicalRecordId, 'allergies'),
        'psychiatric' => $medicalRecordModel->getMedicalHistory($medicalRecordId, 'psychiatric'),
        'diet' => $medicalRecordModel->getMedicalHistory($medicalRecordId, 'diet'),
    ];
    
    $this->view('patients/view', [
        'title' => 'Información del Paciente',
        'patient' => $patient,
        'addresses' => $addresses,
        'medicalRecordId' => $medicalRecordId,
        'consultations' => $consultations,
        'medicalHistory' => $medicalHistory,
        'lastConsultation' => $lastConsultation,
        'isDoctor' => $isDoctor
    ]);
}
    /**
     * Procesar la adición de un antecedente médico
     */
    public function addMedicalHistory()
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $data = $this->post();
        
        // Validar datos
        if (empty($data['medical_record_id']) || empty($data['type']) || empty($data['description'])) {
            $_SESSION['error_message'] = 'Todos los campos son obligatorios';
            $this->redirect('index.php?controller=patient&action=view&id=' . $data['user_id']);
        }
        
        try {
            // Agregar antecedente médico
            $medicalRecordModel = new MedicalRecord();
            $medicalRecordModel->addMedicalHistory($data['medical_record_id'], $data['type'], $data['description']);
            
            // Redireccionar a la vista del paciente con mensaje de éxito
            $_SESSION['success_message'] = 'Antecedente médico agregado correctamente';
            $this->redirect('index.php?controller=patient&action=viewPatient&id=' . $data['user_id']);
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error al agregar antecedente médico: ' . $e->getMessage();
            $this->redirect('index.php?controller=patient&action=view&id=' . $data['user_id']);
        }
    }
    
    /**
     * Mostrar formulario para editar un paciente
     */
    public function edit()
    {
        $id = $this->get('id');
        
        if (!$id) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $patient = $this->patientModel->findById($id);
        
        if (!$patient) {
            $_SESSION['error_message'] = 'Paciente no encontrado';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener direcciones del paciente
        $addresses = $this->patientModel->getPatientAddresses($id);
        
        $this->view('patients/edit', [
            'title' => 'Editar Paciente',
            'patient' => $patient,
            'addresses' => $addresses
        ]);
    }
    
    /**
     * Procesar formulario para actualizar un paciente
     */
    public function update()
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $id = $this->post('id');
        $data = $this->post();
        
        if (!$id) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Validar datos
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'El nombre es obligatorio';
        }
        
        if (empty($data['email'])) {
            $errors[] = 'El correo electrónico es obligatorio';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'El correo electrónico no es válido';
        }
        
        if (empty($data['phone'])) {
            $errors[] = 'El teléfono es obligatorio';
        }
        
        if (!empty($errors)) {
            $this->view('patients/edit', [
                'title' => 'Editar Paciente',
                'errors' => $errors,
                'patient' => $data
            ]);
            return;
        }
        
        try {
            // Datos a actualizar
            $updateData = [
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'dob' => $data['dob'] ?? null,
                'gender' => $data['gender'] ?? null,
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Actualizar contraseña si se proporcionó
            if (!empty($data['password'])) {
                $updateData['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }
            
            // Actualizar paciente
            $this->patientModel->update($id, $updateData);
            
            // Actualizar dirección si se proporcionó
            if (!empty($data['address']) && !empty($data['address_id'])) {
                $addressData = [
                    'address' => $data['address'],
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $addressModel = new AddressModel();
                $addressModel->update($data['address_id'], $addressData);
            } elseif (!empty($data['address']) && empty($data['address_id'])) {
                // Crear nueva dirección
                $addressData = [
                    'address' => $data['address'],
                    'lat' => $data['lat'] ?? '40.7127281',
                    'lang' => $data['lang'] ?? '-74.0060152',
                    'user_id' => $id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $addressModel = new AddressModel();
                $addressModel->create($addressData);
            }
            
            // Redireccionar a la vista del paciente con mensaje de éxito
            $_SESSION['success_message'] = 'Paciente actualizado correctamente';
            $this->redirect('index.php?controller=patient&action=view&id=' . $id);
            
        } catch (Exception $e) {
            $this->view('patients/edit', [
                'title' => 'Editar Paciente',
                'errors' => [$e->getMessage()],
                'patient' => $data
            ]);
        }
    }
    
    /**
     * Eliminar un paciente
     */
    public function delete()
    {
        $id = $this->get('id');
        
        if (!$id) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        try {
            // Verificar si el paciente existe
            $patient = $this->patientModel->findById($id);
            
            if (!$patient) {
                $_SESSION['error_message'] = 'Paciente no encontrado';
                $this->redirect('index.php?controller=patient&action=index');
            }
            
            // En este caso, solo desactivaremos el paciente en lugar de eliminarlo
            // para mantener la integridad de los datos
            $this->patientModel->update($id, [
                'status' => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $_SESSION['success_message'] = 'Paciente desactivado correctamente';
            $this->redirect('index.php?controller=patient&action=index');
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error al desactivar paciente: ' . $e->getMessage();
            $this->redirect('index.php?controller=patient&action=index');
        }
    }
    
    /**
     * Buscar pacientes
     */
    public function search()
    {
        $term = $this->get('term');
        
        if (empty($term)) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Realizar búsqueda en el modelo
        $patients = $this->patientModel->searchPatients($term);
        
        $this->view('patients/index', [
            'title' => 'Resultados de búsqueda: ' . $term,
            'patients' => $patients,
            'searchTerm' => $term
        ]);
    }
}