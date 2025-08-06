<?php
/**
 * Modelo para gestionar pacientes
 */
class Patient extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    public function __construct()
    {
        parent::__construct();
    }
    
    /**
     * Obtener la lista de pacientes
     * @return array
     */
    public function getAllPatients()
    {
        // Consulta para obtener solo los usuarios que son pacientes (que no son doctores ni admin)
        $sql = "SELECT u.* FROM users u 
                LEFT JOIN model_has_roles mhr ON u.id = mhr.model_id 
                LEFT JOIN roles r ON mhr.role_id = r.id 
                WHERE mhr.role_id IS NULL OR r.name NOT IN ('doctor', 'super admin', 'pharmacy', 'laboratory')
                ORDER BY u.name ASC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Crear un nuevo paciente
     * @param array $data
     * @return int ID del paciente creado
     */
    public function createPatient(array $data)
    {
        // Verificar si el correo electrónico ya existe
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':email', $data['email']);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['count'] > 0) {
            throw new Exception("El correo electrónico ya está en uso.");
        }
        
        // Datos para la tabla users
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'phone' => $data['phone'],
            'phone_code' => $data['phone_code'] ?? '+506',
            'verify' => 1,
            'dob' => $data['dob'] ?? null,
            'gender' => $data['gender'] ?? null,
            'image' => 'defaultUser.png',
            'status' => 1,
            'language' => 'Espanol',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->beginTransaction();
        
        try {
            // Insertar en la tabla users
            $stmt = $this->db->prepare("INSERT INTO users (name, email, password, phone, phone_code, verify, dob, gender, image, status, language, created_at, updated_at) 
                                        VALUES (:name, :email, :password, :phone, :phone_code, :verify, :dob, :gender, :image, :status, :language, :created_at, :updated_at)");
            
            foreach ($userData as $key => $value) {
                $stmt->bindValue(":{$key}", $value);
            }
            
            $stmt->execute();
            $userId = $this->db->lastInsertId();
            
            // Si se proporcionó una dirección, insertarla en user_address
            if (!empty($data['address'])) {
                $addressData = [
                    'address' => $data['address'],
                    'lat' => $data['lat'] ?? '40.7127281',
                    'lang' => $data['lang'] ?? '-74.0060152',
                    'user_id' => $userId,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $stmt = $this->db->prepare("INSERT INTO user_address (address, lat, lang, user_id, created_at, updated_at) 
                                           VALUES (:address, :lat, :lang, :user_id, :created_at, :updated_at)");
                
                foreach ($addressData as $key => $value) {
                    $stmt->bindValue(":{$key}", $value);
                }
                
                $stmt->execute();
            }
            
            $this->db->commit();
            return $userId;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
    
    /**
     * Obtener las direcciones de un paciente
     * @param int $patientId
     * @return array
     */
    public function getPatientAddresses($patientId)
    {
        $sql = "SELECT * FROM user_address WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $patientId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}