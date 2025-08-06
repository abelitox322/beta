<?php
/**
 * Modelo para gestionar historias médicas
 */
class MedicalRecord extends Model
{
    protected $table = 'medical_records';
    protected $primaryKey = 'id';
    
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Obtener una historia médica por ID de paciente y doctor
     * @param int $patientId
     * @param int $doctorId
     * @return array|false
     */
    public function getByPatientAndDoctor($patientId, $doctorId)
    {
        $sql = "SELECT * FROM medical_records WHERE user_id = :user_id AND doctor_id = :doctor_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $patientId);
        $stmt->bindValue(':doctor_id', $doctorId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Crear o obtener una historia médica
     * @param int $patientId
     * @param int $doctorId
     * @return int ID de la historia médica
     */
    public function createOrGet($patientId, $doctorId)
    {
        // Verificar si ya existe
        $record = $this->getByPatientAndDoctor($patientId, $doctorId);
        
        if ($record) {
            return $record['id'];
        }
        
        // Crear nueva historia médica
        $data = [
            'user_id' => $patientId,
            'doctor_id' => $doctorId,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->create($data);
    }
    
/**
 * Obtener consultas de un expediente médico
 * @param int $medicalRecordId
 * @return array
 */
public function getConsultations($medicalRecordId)
{
    // Consulta para obtener las consultas con el nombre del doctor
    $sql = "SELECT mc.*, d.name as doctor_name 
            FROM medical_consultations mc
            JOIN medical_records mr ON mc.medical_record_id = mr.id
            JOIN doctor d ON mr.doctor_id = d.id
            WHERE mc.medical_record_id = :medical_record_id
            ORDER BY mc.consultation_date DESC";
    
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':medical_record_id', $medicalRecordId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    /**
     * Obtener los antecedentes médicos
     * @param int $recordId
     * @param string|null $type Tipo de antecedente
     * @return array
     */
    public function getMedicalHistory($recordId, $type = null)
    {
        $sql = "SELECT * FROM medical_history WHERE medical_record_id = :record_id";
        $params = [':record_id' => $recordId];
        
        if ($type) {
            $sql .= " AND type = :type";
            $params[':type'] = $type;
        }
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Agregar antecedente médico
     * @param int $recordId
     * @param string $type
     * @param string $description
     * @return int
     */
    public function addMedicalHistory($recordId, $type, $description)
    {
        $data = [
            'medical_record_id' => $recordId,
            'type' => $type,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $sql = "INSERT INTO medical_history (medical_record_id, type, description, created_at, updated_at) 
                VALUES (:medical_record_id, :type, :description, :created_at, :updated_at)";
        
        $stmt = $this->db->prepare($sql);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->execute();
        return $this->db->lastInsertId();
    }
/**
 * Obtener todas las consultas de un paciente
 * @param int $patientId
 * @return array
 */
public function getAllPatientConsultations($patientId)
{
    $sql = "SELECT mc.*, d.name as doctor_name 
            FROM medical_consultations mc
            JOIN medical_records mr ON mc.medical_record_id = mr.id
            JOIN doctor d ON mr.doctor_id = d.id
            WHERE mr.user_id = :patient_id
            ORDER BY mc.consultation_date DESC";
    
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':patient_id', $patientId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Obtener la última consulta con signos vitales de un paciente
 * @param int $patientId
 * @return array|null
 */
public function getLastConsultationWithVitalSigns($patientId)
{
    $sql = "SELECT mc.*, vs.*, d.name as doctor_name 
            FROM medical_consultations mc
            JOIN medical_records mr ON mc.medical_record_id = mr.id
            JOIN doctor d ON mr.doctor_id = d.id
            LEFT JOIN vital_signs vs ON mc.id = vs.consultation_id
            WHERE mr.user_id = :patient_id AND vs.id IS NOT NULL
            ORDER BY mc.consultation_date DESC
            LIMIT 1";
    
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':patient_id', $patientId);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}