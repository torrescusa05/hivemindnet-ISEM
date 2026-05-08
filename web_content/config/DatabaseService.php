<?php

/* Conexión con la BD HIVEMINDNET*/
class DatabaseService
{
    private $db_host = "172.16.1.4";
    private $db_name = "hivemindnet";
    private $db_user = "hivicoders";
    private $db_password = "Cartaya00_";
    private $charset = "utf8mb4";
    private $connection = null;

    public function getConnection()
    {
        if ($this->connection == null) {

            // Bloque try para comprobar que la conexión se ha realizado correctamente,
            // con el bloque catch encapsulamos que el código PHP nos chive la IP y el usuario
            // de la base de datos.
            try {

                // Data Source Name (Origen de los datos), por seguridad las credenciales no se incluyen en esta cadena.
                $dsn = "mysql:host={$this->db_host};dbname={$this->db_name};charset={$this->charset}";

                // Evitamos que salten errores.
                $opciones = [

                    // Lanza excepciones cuando hay errores.
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    // Devuelve los datos en un array asociativo.
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    // Evita inyecciones SQL.
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];

                $this->connection = new PDO($dsn, $this->db_user, $this->db_password, $opciones);
            } catch (PDOException $e) {

                // Error que saltará en la consola, y al usuario le pasamos un texto simple.
                error_log("Error en la conexión a la BD: " . $e->getMessage());
                die("Error interno del servidor. No se pudo conectar con la base de datos.");
            }
        }
        return $this->connection;
    }
}