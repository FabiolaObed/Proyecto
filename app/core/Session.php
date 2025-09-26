<?php
namespace App\Core;

class Session {

    /**
     * Inicia la sesión de PHP si aún no está iniciada.
     */
    public static function init() {
        if (session_status() == PHP_SESSION_NONE) {
            // Configuración de seguridad: HTTP-only para prevenir scripts maliciosos (XSS)
            ini_set('session.cookie_httponly', 1);
            session_start();
        }
    }

    /**
     * Crea una nueva sesión para el usuario logueado.
     * Previene el Session Fixation y guarda datos esenciales.
     * @param object $usuario Objeto con datos del usuario (id, nombre, rol, etc.)
     * @param string|null $authToken Token único generado por UserModel para persistencia.
     */
    public static function create($usuario, $authToken = null) {
        self::init();
        
        // 1. Prevención de Session Fixation: Genera un nuevo ID de sesión.
        session_regenerate_id(true); 
        
        // 2. Guardar datos de la sesión
        $_SESSION['user_id'] = $usuario->id_usuario;
        $_SESSION['user_nombre'] = $usuario->nombre;
        $_SESSION['user_role_id'] = $usuario->id_rol;
        $_SESSION['logged_in'] = true;

        // 3. Token de Persistencia (Autenticación por Token)
        if ($authToken) {
            $_SESSION['auth_token'] = $authToken;
        }

        // 4. Token CSRF: Obligatorio para todos los formularios POST.
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); 
    }

    /**
     * Verifica si el usuario tiene una sesión activa.
     * @return bool
     */
    public static function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    /**
     * Obtiene el ID del rol del usuario actual. Vital para el Control de Acceso (ACL).
     * @return int|null
     */
    public static function getRoleId() {
        return self::isLoggedIn() ? $_SESSION['user_role_id'] : null;
    }
    
    /**
     * Añade un valor a la sesión.
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    /**
     * Obtiene un valor de la sesión.
     */
    public static function get($key) {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : null;
    }

    // =======================================================
    // 💡 SOPORTE PARA MENSAJES FLASH (NOTIFICACIONES TEMPORALES)
    // =======================================================

    /**
     * Establece un mensaje flash (temporal) para mostrar en la próxima carga de página.
     * @param string $message El contenido del mensaje.
     * @param string $type El tipo de mensaje (success, error, warning).
     */
    public static function setFlash($message, $type = 'success') {
        self::set('flash_message', [
            'message' => $message,
            'type' => $type
        ]);
    }

    /**
     * Obtiene el mensaje flash y lo elimina inmediatamente de la sesión.
     * @return array|null Retorna el array del mensaje o null si no existe.
     */
    public static function getFlash() {
        $flash = self::get('flash_message');
        
        // Es crucial eliminar el mensaje después de recuperarlo
        if ($flash) {
            unset($_SESSION['flash_message']);
        }
        
        return $flash;
    }
    
    // =======================================================
    // 💡 DESTRUCCIÓN
    // =======================================================

    /**
     * Destruye la sesión actual completamente.
     */
    public static function destroy() {
        $_SESSION = array(); // Elimina todos los datos de la sesión
        session_unset();
        session_destroy();
    }
}