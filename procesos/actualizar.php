<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . "/../clases/Crud.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $crud = new Crud();
    $id = $_POST['id'];
    
    $datos = [
        "nombre_mascota" => trim($_POST['nombre_mascota']),
        "edad" => (int)$_POST['edad'],
        "especie" => trim($_POST['especie']),
        "raza" => trim($_POST['raza']),
        "nombre_dueno" => trim($_POST['nombre_dueno'])
    ];
    
    $respuesta = $crud->actualizar($id, $datos);
    
    if ($respuesta->getModifiedCount() > 0) {
        $_SESSION['mensaje_crud'] = 'update';
    }
}

header("Location: ../index.php");
exit();
?>