<?php
namespace App\Models;

use PDO;
use PDOException;

class DB {
    private static $conexion = null;

    /**
     * Establece la conexión PDO con PostgreSQL (Singleton Pattern).
     * @return PDO
     */
    public static function conectar() {
        if (self::$conexion === null) {
            // DSN usa DB_DRIVER (pgsql) y las constantes definidas en config.php
            $dsn = DB_DRIVER . ':host=' . DB_HOST . ';dbname=' . DB_NAME;
            $opciones = [
                // Esencial para manejo de errores
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
                // Devuelve los resultados como objetos
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ, 
                // Deshabilita la emulación de sentencias preparadas (¡Seguridad!)
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            try {
                self::$conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
            } catch (PDOException $e) {
                // Registrar o lanzar un error fatal si la conexión falla
                die("Error CRÍTICO de conexión a PostgreSQL. Por favor, revise config.php. Detalle: " . $e->getMessage());
            }
        }
        return self::$conexion;
    }

    /**
     * Prepara y ejecuta una consulta SQL de forma segura.
     * @param string $sql La consulta SQL
     * @param array $params Los parámetros a enlazar
     * @return PDOStatement
     */
    public static function ejecutar($sql, $params = []) {
        $stmt = self::conectar()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}