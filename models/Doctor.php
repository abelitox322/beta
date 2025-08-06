<?php
/**
 * Modelo para gestionar doctores
 */
class Doctor extends Model
{
    protected $table = 'doctor';
    protected $primaryKey = 'id';
    
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Obtener doctor por ID de usuario
     * @param int $userId
     * @return array|false
     */
    public function getByUserId($userId)
    {
        $sql = "SELECT * FROM doctor WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $userId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener información del doctor por ID
     * @param int $doctorId
     * @return array|false
     */
    public function getDoctorWithDetails($doctorId)
    {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.dob, u.gender, u.image, h.name as hospital_name, h.address
                FROM doctor d
                JOIN users u ON d.user_id = u.id
                LEFT JOIN hospital h ON d.hospital_id = h.id
                WHERE d.id = :doctor_id";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':doctor_id', $doctorId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener horario de trabajo del doctor
     * @param int $doctorId
     * @return array
     */
    public function getWorkingHours($doctorId)
    {
        $sql = "SELECT * FROM working_hour WHERE doctor_id = :doctor_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':doctor_id', $doctorId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener pacientes atendidos por el doctor
     * @param int $doctorId
     * @return array
     */
    public function getPatients($doctorId)
    {
        $sql = "SELECT DISTINCT u.id, u.name, u.email, u.phone, u.dob, u.gender, u.image, COUNT(a.id) as appointment_count
                FROM users u
                JOIN appointment a ON u.id = a.user_id
                WHERE a.doctor_id = :doctor_id
                GROUP BY u.id
                ORDER BY appointment_count DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':doctor_id', $doctorId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Obtener lista de todos los doctores
     * @return array
     */
    public function getAllDoctors()
    {
        $sql = "SELECT d.*, u.name, u.email, u.phone, u.image, t.name as treatment_name, c.name as category_name
                FROM doctor d
                JOIN users u ON d.user_id = u.id
                LEFT JOIN treatments t ON d.treatment_id = t.id
                LEFT JOIN category c ON d.category_id = c.id
                WHERE d.status = 1
                ORDER BY d.name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}