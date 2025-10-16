<?php 
    // Buscar autoload.php en diferentes ubicaciones
    $autoloadPaths = [
        __DIR__ . "/../vendor/autoload.php",
        __DIR__ . "/../../vendor/autoload.php",
        __DIR__ . "/../../../vendor/autoload.php",
    ];

    $autoloadFound = false;
    foreach ($autoloadPaths as $path) {
        if (file_exists($path)) {
            require_once $path;
            $autoloadFound = true;
            break;
        }
    }

    if (!$autoloadFound) {
        die("Error: No se encontró vendor/autoload.php. Ejecuta 'composer install' en la raíz del proyecto.");
    }

    class Conexion {
        public static function conectar() {
           try {
                $cliente = new MongoDB\Client("mongodb://mongoadmin:123456@127.0.0.1:27017/?authSource=admin");
                return $cliente->selectDatabase("b221190069_crud");
           } catch (\Throwable $th) {
               die("Error de conexión: " . $th->getMessage());
           }
        }
    }
?>