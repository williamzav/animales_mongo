<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . "/../clases/Crud.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $crud = new Crud();
    $id = $_POST['id'];
    
    $respuesta = $crud->eliminar($id);
    
    if ($respuesta->getDeletedCount() > 0) {
        $_SESSION['mensaje_crud'] = 'delete';
    }
}

header("Location: ../index.php");
exit();
?>