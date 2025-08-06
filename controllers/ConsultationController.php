<?php
/**
 * Controlador para gestionar consultas médicas
 */
class ConsultationController extends Controller
{
    private $consultationModel;
    private $medicalRecordModel;
    private $patientModel;
    
    public function __construct()
    {
        $this->consultationModel = new Consultation();
        $this->medicalRecordModel = new MedicalRecord();
        $this->patientModel = new Patient();
        
        // Verificar si el usuario está logueado
        if (!$this->isLoggedIn()) {
            $this->redirect('index.php?controller=auth&action=login');
        }
    }
    
    /**
     * Mostrar formulario para crear una nueva consulta
     */
    public function create()
    {
        $medicalRecordId = $this->get('medical_record_id');
        $patientId = $this->get('patient_id');
        
        if (!$medicalRecordId || !$patientId) {
            $_SESSION['error_message'] = 'Parámetros inválidos';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener datos del paciente
        $patient = $this->patientModel->findById($patientId);
        
        if (!$patient) {
            $_SESSION['error_message'] = 'Paciente no encontrado';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $this->view('consultations/create', [
            'title' => 'Nueva Consulta',
            'patient' => $patient,
            'medicalRecordId' => $medicalRecordId
        ]);
    }
    
    /**
     * Procesar formulario para crear una consulta
     */
    public function store()
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $data = $this->post();
        
        // Validar datos
        if (empty($data['medical_record_id']) || empty($data['reason'])) {
            $_SESSION['error_message'] = 'El motivo de la consulta es obligatorio';
            $this->redirect('index.php?controller=consultation&action=create&medical_record_id=' . $data['medical_record_id'] . '&patient_id=' . $data['user_id']);
        }
        
        try {
            // Procesar signos vitales
            $vitalSigns = [];
            
            if (!empty($data['weight'])) $vitalSigns['weight'] = $data['weight'];
            if (!empty($data['height'])) $vitalSigns['height'] = $data['height'];
            if (!empty($data['temperature'])) $vitalSigns['temperature'] = $data['temperature'];
            if (!empty($data['blood_pressure_systolic'])) $vitalSigns['blood_pressure_systolic'] = $data['blood_pressure_systolic'];
            if (!empty($data['blood_pressure_diastolic'])) $vitalSigns['blood_pressure_diastolic'] = $data['blood_pressure_diastolic'];
            if (!empty($data['heart_rate'])) $vitalSigns['heart_rate'] = $data['heart_rate'];
            if (!empty($data['respiratory_rate'])) $vitalSigns['respiratory_rate'] = $data['respiratory_rate'];
            if (!empty($data['oxygen_saturation'])) $vitalSigns['oxygen_saturation'] = $data['oxygen_saturation'];
            
            // Calcular IMC si hay peso y altura
            if (!empty($data['weight']) && !empty($data['height'])) {
                $heightInMeters = $data['height'] / 100;
                $bmi = $data['weight'] / ($heightInMeters * $heightInMeters);
                $vitalSigns['bmi'] = round($bmi, 2);
            }
            
            // Crear los datos de consulta con signos vitales
            $consultationData = [
                'medical_record_id' => $data['medical_record_id'],
                'reason' => $data['reason'],
                'diagnosis' => $data['diagnosis'] ?? null,
                'treatment' => $data['treatment'] ?? null,
                'observations' => $data['observations'] ?? null,
                'next_appointment' => !empty($data['next_appointment']) ? $data['next_appointment'] : null
            ];
            
            if (!empty($vitalSigns)) {
                $consultationData['vital_signs'] = $vitalSigns;
            }
            
            // Procesar prescripciones si existen
            if (isset($data['prescriptions']) && is_array($data['prescriptions'])) {
                $consultationData['prescriptions'] = $data['prescriptions'];
            }
            
            // Crear consulta
            $consultationId = $this->consultationModel->createConsultation($consultationData);
            
            // Redireccionar a la vista del paciente con mensaje de éxito
            $_SESSION['success_message'] = 'Consulta médica registrada correctamente';
            $this->redirect('index.php?controller=patient&action=viewPatient&id=' . $data['user_id']);
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error al crear la consulta: ' . $e->getMessage();
            $this->redirect('index.php?controller=consultation&action=create&medical_record_id=' . $data['medical_record_id'] . '&patient_id=' . $data['user_id']);
        }
    }
    
/**
 * Mostrar detalles de una consulta
 */
public function viewConsultation()
{
    $id = $this->get('id');
    $patientId = $this->get('patient_id');
    
    if (!$id || !$patientId) {
        $_SESSION['error_message'] = 'Parámetros inválidos';
        $this->redirect('index.php?controller=patient&action=index');
    }
    
    // Obtener datos de la consulta
    $consultation = $this->consultationModel->getConsultationWithDetails($id);
    
    if (!$consultation) {
        $_SESSION['error_message'] = 'Consulta no encontrada';
        $this->redirect('index.php?controller=patient&action=viewPatient&id=' . $patientId);
    }
    
    // Obtener datos del paciente
    $patient = $this->patientModel->findById($patientId);
    
    $this->view('consultations/view', [
        'title' => 'Detalle de Consulta',
        'consultation' => $consultation,
        'patient' => $patient
    ]);
}
    
    /**
     * Mostrar formulario para editar una consulta
     */
    public function edit()
    {
        $id = $this->get('id');
        $patientId = $this->get('patient_id');
        
        if (!$id || !$patientId) {
            $_SESSION['error_message'] = 'Parámetros inválidos';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener datos de la consulta
        $consultation = $this->consultationModel->getConsultationWithDetails($id);
        
        if (!$consultation) {
            $_SESSION['error_message'] = 'Consulta no encontrada';
            $this->redirect('index.php?controller=patient&action=viewPatient&id=' . $patientId);
        }
        
        // Obtener datos del paciente
        $patient = $this->patientModel->findById($patientId);
        
        $this->view('consultations/edit', [
            'title' => 'Editar Consulta',
            'consultation' => $consultation,
            'patient' => $patient
        ]);
    }
    
    /**
     * Procesar formulario para actualizar una consulta
     */
    public function update()
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $data = $this->post();
        $id = $data['consultation_id'] ?? null;
        $patientId = $data['user_id'] ?? null;
        
        if (!$id || !$patientId) {
            $_SESSION['error_message'] = 'Parámetros inválidos';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        try {
            // Procesar signos vitales
            $vitalSigns = [];
            
            if (isset($data['weight'])) $vitalSigns['weight'] = $data['weight'];
            if (isset($data['height'])) $vitalSigns['height'] = $data['height'];
            if (isset($data['temperature'])) $vitalSigns['temperature'] = $data['temperature'];
            if (isset($data['blood_pressure_systolic'])) $vitalSigns['blood_pressure_systolic'] = $data['blood_pressure_systolic'];
            if (isset($data['blood_pressure_diastolic'])) $vitalSigns['blood_pressure_diastolic'] = $data['blood_pressure_diastolic'];
            if (isset($data['heart_rate'])) $vitalSigns['heart_rate'] = $data['heart_rate'];
            if (isset($data['respiratory_rate'])) $vitalSigns['respiratory_rate'] = $data['respiratory_rate'];
            if (isset($data['oxygen_saturation'])) $vitalSigns['oxygen_saturation'] = $data['oxygen_saturation'];
            
            // Calcular IMC si hay peso y altura
            if (!empty($data['weight']) && !empty($data['height'])) {
                $heightInMeters = $data['height'] / 100;
                $bmi = $data['weight'] / ($heightInMeters * $heightInMeters);
                $vitalSigns['bmi'] = round($bmi, 2);
            }
            
            // Crear los datos de actualización
            $updateData = [
                'diagnosis' => $data['diagnosis'] ?? null,
                'treatment' => $data['treatment'] ?? null,
                'observations' => $data['observations'] ?? null,
                'next_appointment' => !empty($data['next_appointment']) ? $data['next_appointment'] : null
            ];
            
            if (!empty($vitalSigns)) {
                $updateData['vital_signs'] = $vitalSigns;
            }
            
            // Procesar prescripciones si existen
            if (isset($data['prescriptions']) && is_array($data['prescriptions'])) {
                $updateData['prescriptions'] = $data['prescriptions'];
            }
            
            // Actualizar consulta
            $this->consultationModel->updateConsultation($id, $updateData);
            
            // Redireccionar a la vista de la consulta con mensaje de éxito
            $_SESSION['success_message'] = 'Consulta médica actualizada correctamente';
            $this->redirect('index.php?controller=consultation&action=viewConsultation&id=' . $id . '&patient_id=' . $patientId);
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error al actualizar la consulta: ' . $e->getMessage();
            $this->redirect('index.php?controller=consultation&action=edit&id=' . $id . '&patient_id=' . $patientId);
        }
    }
    
    /**
     * Eliminar una consulta
     */
    public function delete()
    {
        $id = $this->get('id');
        $patientId = $this->get('patient_id');
        
        if (!$id || !$patientId) {
            $_SESSION['error_message'] = 'Parámetros inválidos';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        try {
            // Eliminar consulta
            $this->consultationModel->delete($id);
            
            // Redireccionar a la vista del paciente con mensaje de éxito
            $_SESSION['success_message'] = 'Consulta médica eliminada correctamente';
            $this->redirect('index.php?controller=patient&action=viewPatient&id=' . $patientId);
            
        } catch (Exception $e) {
            $_SESSION['error_message'] = 'Error al eliminar la consulta: ' . $e->getMessage();
            $this->redirect('index.php?controller=patient&action=viewPatient&id=' . $patientId);
        }
    }
    
    /**
     * Mostrar lista de consultas recientes
     */
    public function recentConsultations()
    {
        // Obtener doctor actual
        $currentDoctor = $this->getCurrentDoctor();
        
        if (!$currentDoctor) {
            $_SESSION['error_message'] = 'No se encontró información del doctor actual';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener consultas recientes del médico (últimos 30 días)
        $startDate = date('Y-m-d', strtotime('-30 days'));
        $endDate = date('Y-m-d');
        
        $consultations = $this->consultationModel->getConsultationsByDoctorAndDateRange(
            $currentDoctor['id'],
            $startDate,
            $endDate
        );
        
        $this->view('consultations/recent', [
            'title' => 'Consultas Recientes',
            'consultations' => $consultations,
            'startDate' => $startDate,
            'endDate' => $endDate
        ]);
    }
    
    /**
     * Mostrar lista de consultas pendientes (próximas citas)
     */
    public function pendingConsultations()
    {
        // Obtener doctor actual
        $currentDoctor = $this->getCurrentDoctor();
        
        if (!$currentDoctor) {
            $_SESSION['error_message'] = 'No se encontró información del doctor actual';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener consultas con próximas citas
        $consultations = $this->consultationModel->getPendingConsultations($currentDoctor['id']);
        
        $this->view('consultations/pending', [
            'title' => 'Consultas Pendientes',
            'consultations' => $consultations
        ]);
    }
    
    /**
     * Mostrar lista de consultas completadas
     */
    public function completedConsultations()
    {
        // Obtener doctor actual
        $currentDoctor = $this->getCurrentDoctor();
        
        if (!$currentDoctor) {
            $_SESSION['error_message'] = 'No se encontró información del doctor actual';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener consultas completadas
        $consultations = $this->consultationModel->getCompletedConsultations($currentDoctor['id']);
        
        $this->view('consultations/completed', [
            'title' => 'Consultas Completadas',
            'consultations' => $consultations
        ]);
    }
    
    /**
     * Mostrar historial de consultas de un paciente
     */
    public function history()
    {
        $patientId = $this->get('patient_id');
        
        if (!$patientId) {
            $_SESSION['error_message'] = 'Parámetros inválidos';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener datos del paciente
        $patient = $this->patientModel->findById($patientId);
        
        if (!$patient) {
            $_SESSION['error_message'] = 'Paciente no encontrado';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener doctor actual
        $currentDoctor = $this->getCurrentDoctor();
        
        if (!$currentDoctor) {
            $_SESSION['error_message'] = 'No se encontró información del doctor actual';
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        // Obtener o verificar historia médica
        $medicalRecordModel = new MedicalRecord();
        $medicalRecordId = $medicalRecordModel->createOrGet($patientId, $currentDoctor['id']);
        
        // Obtener todas las consultas del paciente
        $consultations = $medicalRecordModel->getConsultations($medicalRecordId);
        
        $this->view('consultations/history', [
            'title' => 'Historial de Consultas',
            'patient' => $patient,
            'consultations' => $consultations,
            'medicalRecordId' => $medicalRecordId
        ]);
    }
}