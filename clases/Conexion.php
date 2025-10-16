<?php 
require_once $_SERVER['DOCUMENT_ROOT'] . "/b221190069/animales_mongo/vendor/autoload.php";

class Conexion {
    public static function conectar() {
        try {
            // Configuración del servidor
            $servidor = "localhost";
            $puerto = "27017";
            $BD = "b221190069_crud";
            $usuario = "backend";
            $password = "backend2025";
            
            // Cadena de conexión con autenticación
            $cadenaConexion = "mongodb://$usuario:$password@$servidor:$puerto/$BD?authSource=admin";
            
            // Crear cliente MongoDB
            $cliente = new MongoDB\Client($cadenaConexion);
            
            // Seleccionar base de datos
            $database = $cliente->selectDatabase($BD);
            
            // Probar conexión
            $database->command(['ping' => 1]);
            
            return $database;
            
        } catch (MongoDB\Driver\Exception\AuthenticationException $e) {
            die("❌ Error de autenticación MongoDB: " . $e->getMessage());
        } catch (MongoDB\Driver\Exception\ConnectionException $e) {
            die("❌ Error de conexión MongoDB: " . $e->getMessage());
        } catch (\Throwable $th) {
            die("❌ Error: " . $th->getMessage());
        }
    }
}
?>
