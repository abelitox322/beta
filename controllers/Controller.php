<?php
/**
 * Controlador base para todos los controladores
 */
class Controller
{
    /**
     * Cargar una vista
     * @param string $view Nombre de la vista
     * @param array $data Datos para la vista
     * @return void
     */
    public function view(string $view, array $data = [])
    {
        // Extraer variables para que estén disponibles en la vista
        extract($data);
        
        // Incluir plantilla principal si existe
        $layoutPath = __DIR__ . '/../views/layouts/main.php';
        if (file_exists($layoutPath)) {
            // La variable $content se usará en la plantilla
            ob_start();
            include __DIR__ . '/../views/' . $view . '.php';
            $content = ob_get_clean();
            
            // Incluir plantilla con $content
            include $layoutPath;
        } else {
            // Si no hay plantilla, incluir directamente la vista
            include __DIR__ . '/../views/' . $view . '.php';
        }
    }
    
    /**
     * Redireccionar a otra página
     * @param string $url URL a redireccionar
     * @return void
     */
    protected function redirect(string $url)
    {
        header('Location: ' . $url);
        exit;
    }
    
    /**
     * Verificar si es una petición POST
     * @return bool
     */
    protected function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }
    
    /**
     * Obtener datos de la petición POST
     * @param string|null $key Clave específica
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    protected function post($key = null, $default = null)
    {
        if ($key === null) {
            return $_POST;
        }
        
        return isset($_POST[$key]) ? $_POST[$key] : $default;
    }
    
    /**
     * Obtener datos de la petición GET
     * @param string|null $key Clave específica
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    protected function get($key = null, $default = null)
    {
        if ($key === null) {
            return $_GET;
        }
        
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }
    
    /**
     * Verificar si el usuario ha iniciado sesión
     * @return bool
     */
    protected function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Obtener ID del usuario actual
     * @return int|null
     */
    protected function getCurrentUserId()
    {
        return $_SESSION['user_id'] ?? null;
    }
    
    /**
     * Obtener datos del doctor actual
     * @return array|null
     */
    protected function getCurrentDoctor()
    {
        $userId = $this->getCurrentUserId();
        if (!$userId) {
            return null;
        }
        
        $doctorModel = new Doctor();
        return $doctorModel->getByUserId($userId);
    }
    
    /**
     * Responder con JSON
     * @param mixed $data Datos a convertir a JSON
     * @param int $status Código de estado HTTP
     * @return void
     */
    protected function json($data, $status = 200)
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
    
    /**
     * Sanitizar datos de entrada
     * @param mixed $data Dato a sanitizar
     * @return mixed
     */
    protected function sanitize($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = $this->sanitize($value);
            }
            return $data;
        }
        
        if (is_string($data)) {
            // Eliminar espacios en blanco al inicio y final
            $data = trim($data);
            // Convertir caracteres especiales a entidades HTML
            $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        }
        
        return $data;
    }
    
    /**
     * Validar que los campos requeridos estén presentes
     * @param array $data Datos a validar
     * @param array $requiredFields Campos requeridos
     * @return array Errores encontrados
     */
    protected function validateRequired(array $data, array $requiredFields)
    {
        $errors = [];
        
        foreach ($requiredFields as $field => $message) {
            if (empty($data[$field])) {
                $errors[] = $message;
            }
        }
        
        return $errors;
    }
    
    /**
     * Validar dirección de correo electrónico
     * @param string $email Correo a validar
     * @return bool
     */
    protected function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Generar un mensaje de log
     * @param string $message Mensaje
     * @param string $level Nivel de log (info, warning, error)
     * @return void
     */
    protected function log($message, $level = 'info')
    {
        $logFile = __DIR__ . '/../logs/' . date('Y-m-d') . '.log';
        $logDir = dirname($logFile);
        
        // Crear directorio si no existe
        if (!is_dir($logDir)) {
            mkdir($logDir, 0777, true);
        }
        
        // Formato del mensaje
        $logMessage = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] ' . $message . PHP_EOL;
        
        // Escribir en archivo
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
    
    /**
     * Verificar si el usuario tiene un rol específico
     * @param string $role Rol a verificar
     * @return bool
     */
    protected function hasRole($role)
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
    }
    
    /**
     * Obtener el nombre del usuario actual
     * @return string|null
     */
    protected function getCurrentUserName()
    {
        return $_SESSION['user_name'] ?? null;
    }
    
    /**
     * Obtener el correo del usuario actual
     * @return string|null
     */
    protected function getCurrentUserEmail()
    {
        return $_SESSION['user_email'] ?? null;
    }
    
    /**
     * Obtener el ID del doctor actual (si existe)
     * @return int|null
     */
    protected function getCurrentDoctorId()
    {
        return $_SESSION['doctor_id'] ?? null;
    }
    
    /**
     * Generar un ID único
     * @param string $prefix Prefijo opcional
     * @return string
     */
    protected function generateUniqueId($prefix = '')
    {
        return $prefix . uniqid();
    }
    
    /**
     * Formatear fecha a formato legible
     * @param string $dateString Fecha en formato string
     * @param string $format Formato deseado
     * @return string
     */
    protected function formatDate($dateString, $format = 'd/m/Y')
    {
        return date($format, strtotime($dateString));
    }

    
}