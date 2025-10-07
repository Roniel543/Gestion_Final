<?php

// Clase de ayuda para manejar la conexión a la base de datos usando PDO
// Implementa el patrón Singleton para reutilizar UNA sola conexión
class BD{
    // Mantiene una única instancia de PDO para toda la aplicación
    private static $instancia=NULL;

    // Retorna una instancia activa de PDO (crea una si no existe)
    public static function crearInstancia(){
        // Si aún no se creó la conexión, la creamos
        if(!isset(self::$instancia)){
            
            // Configurar PDO para lanzar excepciones ante errores
            $opciones[PDO::ATTR_ERRMODE]=PDO::ERRMODE_EXCEPTION;

            // DSN: motor=mysql, host=localhost, base de datos=gestion_user
            // Usuario: root | Contraseña: (vacía). Ajusta según tu entorno
            self::$instancia=new PDO("mysql:host=localhost;dbname=gestion_user", "root", "", $opciones);

            // Forzar conjunto de caracteres a UTF-8 para evitar problemas de acentos/ñ
            self::$instancia->exec("SET CHARACTER SET utf8");
        }

        // Devuelve siempre la misma instancia (Singleton)
        return self::$instancia;
    }
}


?>

