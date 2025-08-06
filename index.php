<?php
/**
 * Punto de entrada del sistema
 */

// Iniciar sesión
session_start();

// Cargar configuraciones
$config = require_once __DIR__ . '/config/config.php';

// Configurar errores según modo
if ($config['debug']) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    error_reporting(0);
}

// Autoload de clases simple
spl_autoload_register(function ($class) {
    // Convertir namespace a ruta de archivo
    $prefix = '';
    
    // Ruta base
    $base_dir = __DIR__ . '/';
    
    // Identificar el tipo de clase y su ubicación
    if (strpos($class, 'Controller') !== false) {
        $file = $base_dir . 'controllers/' . $class . '.php';
    } elseif (in_array($class, ['Database'])) {
        $file = $base_dir . 'config/' . $class . '.php';
    } else {
        $file = $base_dir . 'models/' . $class . '.php';
    }
    
    // Incluir archivo si existe
    if (file_exists($file)) {
        require_once $file;
    }
});

// Obtener controller y action de la URL
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'Patient';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Sanitizar controller y action
$controller = preg_replace('/[^a-zA-Z]/', '', $controller);
$action = preg_replace('/[^a-zA-Z]/', '', $action);

// Nombres de clase y método
$controllerClass = ucfirst($controller) . 'Controller';
$actionMethod = lcfirst($action);

// Verificar si el controlador existe
if (!class_exists($controllerClass)) {
    die("Controlador '{$controllerClass}' no encontrado.");
}

// Crear instancia del controlador
$controllerInstance = new $controllerClass();

// Verificar si el método existe
if (!method_exists($controllerInstance, $actionMethod)) {
    die("Acción '{$actionMethod}' no encontrada en el controlador '{$controllerClass}'.");
}

// Ejecutar acción del controlador
$controllerInstance->$actionMethod();

?>
