<?php

/**
 * Clase que se encarga de la conexion con la base de datos y devolver la instancia de PDO
 * 
 */
class Connection
{
    /**
     * Credenciales para desarrollo local. En el hosting se reemplazan con las de `config.php`
     * (ver `config.example.php`), que no se sube al repositorio.
     */
    private const LOCAL_CONFIG = [
        "db_server" => "localhost",
        "db_user" => "root",
        "db_pass" => "",
        "db_name" => "terry_store",
    ];

    private static ?PDO $db = null;
    /**
     * Establece una conexión PDO a la base de datos y la asigna a una propiedad estática.
     * 
     * Si la conexión falla, detiene la ejecución con un mensaje de error.
     * 
     * @return void
     */
    public static function createConnection()
    {
        try {
            $configFile = __DIR__ . "/../config.php";
            $config = array_merge(self::LOCAL_CONFIG, file_exists($configFile) ? require $configFile : []);

            $dsn = "mysql:host={$config['db_server']};dbname={$config['db_name']};charset=utf8mb4";
            self::$db = new PDO($dsn, $config['db_user'], $config['db_pass']);
        } catch (Exception $e) {
            die("hubo un error al conectarse con la base de datos");
        }
    }

    /**
     * Retorna una instancia activa de la conexión PDO.
     * 
     * Si aún no hay conexión, la crea automáticamente.
     * 
     * @return PDO Instancia de la conexión a la base de datos.
     */

    public static function getConnection(): PDO
    {
        if (self::$db === null) {
            self::createConnection();
        }
        return self::$db;
    }

    /**
     * Ejecuta una consulta SELECT SQL y devuelve los resultados como una lista de objetos o como un `PDOStatement`.
     *
     * @param string $query Consulta SQL a ejecutar.
     * @param string $class Nombre de la clase en la que se mapearán los resultados (si $complexClass es false).
     * @param array $params Parámetros asociados a la consulta preparada.
     * @param bool $complexClass Si es true, devuelve un `PDOStatement` con resultados en formato asociativo (ideal para joins o estructuras complejas).
     * 
     * @return mixed Array de objetos instanciados o `PDOStatement` si $complexClass es true.
     */

    public static function selectBuilder(string $query, string $class, array $params = [], bool $complexClass = false): mixed
    {
        try {
            self::getConnection();
            $PDOStatement = self::$db->prepare($query);
            if ($complexClass) {
                $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
                $PDOStatement->execute($params);

                return $PDOStatement;
            } else {
                $PDOStatement->setFetchMode(PDO::FETCH_CLASS, $class);
                $PDOStatement->execute($params);

                return $PDOStatement->fetchAll();
            }
        } catch (Exception $e) {
            throw new Exception("Ocurrió un error al ejecutar la consulta: " . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Ejecuta una sentencia SQL de tipo INSERT, UPDATE o DELETE.
     *
     * @param string $query Consulta SQL a ejecutar.
     * @param array $params Parámetros asociados a la consulta preparada.
     * @param bool $lastId Si es true, retorna el último ID insertado.
     * 
     * @return mixed Retorna el ID del último registro insertado si $lastId es true, de lo contrario null.
     */
    public static function insertBuilder(string $query, array $params = [], bool $lastId = false): mixed
    {
        try {
            self::getConnection();
            $PDOStatement = self::$db->prepare($query);
            $PDOStatement->execute($params);
            if ($lastId) return self::$db->lastInsertId();
            return null;
        } catch (Exception $e) {
            throw new Exception("Ocurrió un error al ejecutar la consulta: " . $e->getMessage(), 0, $e);
        }
    }
}
