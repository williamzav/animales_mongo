<?php 
class Conexion {
    public static function conectar() {
        try {
            // Detectar si estamos en servidor o local
            $esServidor = strpos($_SERVER['DOCUMENT_ROOT'], 'b221190069') !== false;
            
            if ($esServidor) {
                // ========================================
                // CONFIGURACIÓN PARA SERVIDOR
                // ========================================
                require_once $_SERVER['DOCUMENT_ROOT'] . "/b221190069/animales_mongo/vendor/autoload.php";
                
                $servidor = "localhost";
                $puerto = "27017";
                $BD = "b221190069_crud";
                $usuario = "backend";
                $password = "backend2025";
                $cadenaConexion = "mongodb://$usuario:$password@$servidor:$puerto/$BD?authSource=admin";
                
            } else {
                // ========================================
                // CONFIGURACIÓN PARA LOCAL
                // ========================================
                require_once __DIR__ . "/../vendor/autoload.php";
                
                $servidor = "127.0.0.1";
                $puerto = "27017";
                $BD = "crud_animales";
                $usuario = "mongoadmin";
                $password = "123456";
                $cadenaConexion = "mongodb://$usuario:$password@$servidor:$puerto/$BD?authSource=admin";
            }
            
            // Crear cliente MongoDB
            $cliente = new MongoDB\Client($cadenaConexion);
            
            // Seleccionar base de datos
            $database = $cliente->selectDatabase($BD);
            
            // Probar conexión
            $database->command(['ping' => 1]);
            
            return $database;
            
        } catch (MongoDB\Driver\Exception\AuthenticationException $e) {
            die("❌ Error de autenticación MongoDB: " . $e->getMessage() . 
                "<br>Verifica usuario y contraseña en la base de datos.");
        } catch (MongoDB\Driver\Exception\ConnectionException $e) {
            die("❌ Error de conexión MongoDB: Asegúrate de que MongoDB esté corriendo. " . $e->getMessage());
        } catch (\Throwable $th) {
            die("❌ Error: " . $th->getMessage());
        }
    }
}
?>
