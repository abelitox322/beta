<?php
/**
 * Controlador para la gestión de autenticación
 */
class AuthController extends Controller
{
    /**
     * Muestra el formulario de login
     */
    public function login()
    {
        // Si ya está logueado, redirigir al listado de pacientes
        if ($this->isLoggedIn()) {
            $this->redirect('index.php?controller=patient&action=index');
        }
        
        $this->view('auth/login', [
            'title' => 'Iniciar Sesión'
        ]);
    }
    
    /**
     * Procesa el formulario de login
     */
    public function authenticate()
    {
        if (!$this->isPost()) {
            $this->redirect('index.php?controller=auth&action=login');
        }
        
        $email = $this->post('email');
        $password = $this->post('password');
        
        // Validar campos
        if (empty($email) || empty($password)) {
            $this->view('auth/login', [
                'title' => 'Iniciar Sesión',
                'error' => 'Por favor, ingrese correo y contraseña',
                'email' => $email
            ]);
            return;
        }
        
        // Obtener conexión directa a la BD
        $db = Database::getInstance()->getConnection();
        
        // Buscar usuario por email
        $stmt = $db->prepare("SELECT u.*, d.id as doctor_id FROM users u LEFT JOIN doctor d ON u.id = d.user_id WHERE u.email = :email AND u.status = 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verificar si existe el usuario
        if (!$user) {
            $this->view('auth/login', [
                'title' => 'Iniciar Sesión',
                'error' => 'Credenciales incorrectas',
                'email' => $email
            ]);
            return;
        }
        
        // Verificar si la contraseña es correcta
        if (!password_verify($password, $user['password'])) {
            $this->view('auth/login', [
                'title' => 'Iniciar Sesión',
                'error' => 'Credenciales incorrectas',
                'email' => $email
            ]);
            return;
        }
        
        // Iniciar sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['doctor_id'] ? 'doctor' : 'admin';
        
        if ($user['doctor_id']) {
            $_SESSION['doctor_id'] = $user['doctor_id'];
        }
        
        // Redireccionar
        $_SESSION['success_message'] = 'Bienvenido/a ' . $user['name'];
        $this->redirect('index.php?controller=patient&action=index');
    }
    
    /**
     * Cierra sesión
     */
    public function logout()
    {
        // Destruir sesión
        session_unset();
        session_destroy();
        
        // Redireccionar al login
        $this->redirect('index.php?controller=auth&action=login');
    }
}