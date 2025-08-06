<?php
/**
 * Modelo para gestionar consultas médicas
 */
class Consultation extends Model
{
    protected $table = 'medical_consultations';
    protected $primaryKey = 'id';
    
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Crear una nueva consulta médica
     * @param array $data
     * @return int ID de la consulta creada
     */
    public function createConsultation($data)
    {
        $this->db->beginTransaction();
        
        try {
            // Datos para la tabla medical_consultations
            $consultationData = [
                'medical_record_id' => $data['medical_record_id'],
                'consultation_date' => date('Y-m-d H:i:s'),
                'reason' => $data['reason'],
                'diagnosis' => $data['diagnosis'] ?? null,
                'treatment' => $data['treatment'] ?? null,
                'observations' => $data['observations'] ?? null,
                'next_appointment' => $data['next_appointment'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $sql = "INSERT INTO medical_consultations 
                    (medical_record_id, consultation_date, reason, diagnosis, treatment, observations, next_appointment, created_at, updated_at) 
                    VALUES 
                    (:medical_record_id, :consultation_date, :reason, :diagnosis, :treatment, :observations, :next_appointment, :created_at, :updated_at)";
            
            $stmt = $this->db->prepare($sql);
            foreach ($consultationData as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            $stmt->execute();
            
            $consultationId = $this->db->lastInsertId();
            
            // Si hay signos vitales, insertarlos
            if (isset($data['vital_signs']) && is_array($data['vital_signs'])) {
                $vitalSigns = $data['vital_signs'];
                $vitalSigns['consultation_id'] = $consultationId;
                $vitalSigns['created_at'] = date('Y-m-d H:i:s');
                $vitalSigns['updated_at'] = date('Y-m-d H:i:s');
                
                $columns = implode(', ', array_keys($vitalSigns));
                $placeholders = ':' . implode(', :', array_keys($vitalSigns));
                
                $sql = "INSERT INTO vital_signs ({$columns}) VALUES ({$placeholders})";
                $stmt = $this->db->prepare($sql);
                
                foreach ($vitalSigns as $key => $value) {
                    $stmt->bindValue(":{$key}", $value);
                }
                
                $stmt->execute();
            }
            
            // Si hay prescripciones, insertarlas
            if (isset($data['prescriptions']) && is_array($data['prescriptions'])) {
                foreach ($data['prescriptions'] as $prescription) {
                    $prescription['consultation_id'] = $consultationId;
                    $prescription['created_at'] = date('Y-m-d H:i:s');
                    $prescription['updated_at'] = date('Y-m-d H:i:s');
                    
                    $columns = implode(', ', array_keys($prescription));
                    $placeholders = ':' . implode(', :', array_keys($prescription));
                    
                    $sql = "INSERT INTO prescriptions ({$columns}) VALUES ({$placeholders})";
                    $stmt = $this->db->prepare($sql);
                    
                    foreach ($prescription as $key => $value) {
                        $stmt->bindValue(":{$key}", $value);
                    }
                    
                    $stmt->execute();
                }
            }
            
            $this->db->commit();
            return $consultationId;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
/**
 * Obtener una consulta por ID con todos sus detalles
 * @param int $id
 * @return array
 */
public function getConsultationWithDetails($id)
{
    // Obtener datos de la consulta junto con el nombre del doctor
    $sql = "SELECT mc.*, d.name as doctor_name 
            FROM medical_consultations mc
            JOIN medical_records mr ON mc.medical_record_id = mr.id
            JOIN doctor d ON mr.doctor_id = d.id
            WHERE mc.id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':id', $id);
    $stmt->execute();
    $consultation = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$consultation) {
        return null;
    }
    
    // Obtener signos vitales
    $sql = "SELECT * FROM vital_signs WHERE consultation_id = :consultation_id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':consultation_id', $id);
    $stmt->execute();
    $consultation['vital_signs'] = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Obtener prescripciones
    $sql = "SELECT * FROM prescriptions WHERE consultation_id = :consultation_id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':consultation_id', $id);
    $stmt->execute();
    $consultation['prescriptions'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $consultation;
}
    
    /**
     * Actualizar una consulta médica
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function updateConsultation($id, array $data)
    {
        $this->db->beginTransaction();
        
        try {
            // Actualizar datos de la consulta
            $fields = [];
            $params = [];
            
            foreach (['diagnosis', 'treatment', 'observations', 'next_appointment'] as $field) {
                if (isset($data[$field])) {
                    $fields[] = "{$field} = :{$field}";
                    $params[":{$field}"] = $data[$field];
                }
            }
            
            if (!empty($fields)) {
                $fields[] = "updated_at = :updated_at";
                $params[':updated_at'] = date('Y-m-d H:i:s');
                $params[':id'] = $id;
                
                $sql = "UPDATE medical_consultations SET " . implode(', ', $fields) . " WHERE id = :id";
                $stmt = $this->db->prepare($sql);
                foreach ($params as $key => $value) {
                    $stmt->bindValue($key, $value);
                }
                $stmt->execute();
            }
            
            // Actualizar signos vitales si existen
            if (isset($data['vital_signs']) && is_array($data['vital_signs'])) {
                // Verificar si ya existen signos vitales
                $sql = "SELECT id FROM vital_signs WHERE consultation_id = :consultation_id";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':consultation_id', $id);
                $stmt->execute();
                $vitalSignsRecord = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($vitalSignsRecord) {
                    // Actualizar
                    $fields = [];
                    $params = [];
                    
                    foreach ($data['vital_signs'] as $field => $value) {
                        $fields[] = "{$field} = :{$field}";
                        $params[":{$field}"] = $value;
                    }
                    
                    $fields[] = "updated_at = :updated_at";
                    $params[':updated_at'] = date('Y-m-d H:i:s');
                    $params[':id'] = $vitalSignsRecord['id'];
                    
                    $sql = "UPDATE vital_signs SET " . implode(', ', $fields) . " WHERE id = :id";
                    $stmt = $this->db->prepare($sql);
                    foreach ($params as $key => $value) {
                        $stmt->bindValue($key, $value);
                    }
                    $stmt->execute();
                } else {
                    // Insertar
                    $vitalSigns = $data['vital_signs'];
                    $vitalSigns['consultation_id'] = $id;
                    $vitalSigns['created_at'] = date('Y-m-d H:i:s');
                    $vitalSigns['updated_at'] = date('Y-m-d H:i:s');
                    
                    $columns = implode(', ', array_keys($vitalSigns));
                    $placeholders = ':' . implode(', :', array_keys($vitalSigns));
                    
                    $sql = "INSERT INTO vital_signs ({$columns}) VALUES ({$placeholders})";
                    $stmt = $this->db->prepare($sql);
                    
                    foreach ($vitalSigns as $key => $value) {
                        $stmt->bindValue(":{$key}", $value);
                    }
                    
                    $stmt->execute();
                }
            }
            
            // Manejar prescripciones si existen
            if (isset($data['prescriptions']) && is_array($data['prescriptions'])) {
                // Eliminar prescripciones existentes
                $sql = "DELETE FROM prescriptions WHERE consultation_id = :consultation_id";
                $stmt = $this->db->prepare($sql);
                $stmt->bindValue(':consultation_id', $id);
                $stmt->execute();
                
                // Insertar nuevas prescripciones
                foreach ($data['prescriptions'] as $prescription) {
                    $prescription['consultation_id'] = $id;
                    $prescription['created_at'] = date('Y-m-d H:i:s');
                    $prescription['updated_at'] = date('Y-m-d H:i:s');
                    
                    $columns = implode(', ', array_keys($prescription));
                    $placeholders = ':' . implode(', :', array_keys($prescription));
                    
                    $sql = "INSERT INTO prescriptions ({$columns}) VALUES ({$placeholders})";
                    $stmt = $this->db->prepare($sql);
                    
                    foreach ($prescription as $key => $value) {
                        $stmt->bindValue(":{$key}", $value);
                    }
                    
                    $stmt->execute();
                }
            }
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}