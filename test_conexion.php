<?php 
    require_once $_SERVER['DOCUMENT_ROOT'] . "/crud_php_mongodb/vendor/autoload.php";

    echo "<h2>Probando conexión a MongoDB</h2>";

    try {
        $servidor = "127.0.0.1";
        $puerto = "27017";
        $usuario = "mongoadmin";
        $password = "123456";
        $BD = "crud_animales";
        
        echo "Intentando conectar...<br>";
        
        $cadenaConexion = "mongodb://" . 
                            $usuario . ":" . 
                            $password . "@". 
                            $servidor .":". 
                            $puerto ."/". 
                            $BD;
        
        echo "Cadena de conexión: " . $cadenaConexion . "<br><br>";
        
        $cliente = new MongoDB\Client($cadenaConexion);
        $database = $cliente->selectDatabase($BD);
        
        echo "✅ Conexión exitosa a la base de datos: " . $BD . "<br><br>";
        
        // Listar colecciones
        echo "<strong>Colecciones disponibles:</strong><br>";
        foreach ($database->listCollections() as $collectionInfo) {
            echo "- " . $collectionInfo->getName() . "<br>";
        }
        
        echo "<br><strong>Documentos en la colección 'animales':</strong><br>";
        $coleccion = $database->animales;
        $count = $coleccion->countDocuments();
        echo "Total de documentos: " . $count . "<br><br>";
        
        if ($count > 0) {
            $datos = $coleccion->find();
            foreach ($datos as $item) {
                echo "ID: " . $item->_id . "<br>";
                echo "Nombre: " . $item->nombre_mascota . "<br>";
                echo "Especie: " . $item->especie . "<br>";
                echo "---<br>";
            }
        } else {
            echo "⚠️ La colección está vacía. Necesitas insertar datos.<br>";
        }
        
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "❌ Error de MongoDB: " . $e->getMessage() . "<br>";
    } catch (Exception $e) {
        echo "❌ Error general: " . $e->getMessage() . "<br>";
    }
?>