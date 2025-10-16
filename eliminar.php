<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/clases/Crud.php";

$crud = new Crud();
$id = $_POST['id'];
$datos = $crud->obtenerDocumento($id);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/bootstrap5/bootstrap.min.css">
    <link rel="stylesheet" href="./public/fontawesome-free-6.1.1-web/css/all.css">
    <title>Eliminar Animal</title>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-4 fondoDelete">
                <div class="card-body">
                    <a href="index.php" class="btn btn-outline-info">
                        <i class="fa-solid fa-angles-left"></i> Regresar
                    </a>
                    <h2>Eliminar registro de animal</h2>
                    
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre Mascota</th>
                                <th>Edad</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Nombre del Dueño</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo htmlspecialchars($datos->nombre_mascota); ?></td>
                                <td><?php echo htmlspecialchars($datos->edad); ?></td>
                                <td><?php echo htmlspecialchars($datos->especie); ?></td>
                                <td><?php echo htmlspecialchars($datos->raza); ?></td>
                                <td><?php echo htmlspecialchars($datos->nombre_dueno); ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    <div class="alert alert-danger" role="alert">
                        <p>¿Está seguro de eliminar este registro?</p>
                        <p>Una vez eliminado no podrá ser recuperado!!</p>
                    </div>
                    <form action="procesos/eliminar.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $datos->_id; ?>">
                        <button class="btn btn-danger">
                            <i class="fa-solid fa-trash"></i> Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="./public/bootstrap5/bootstrap.bundle.min.js"></script>
</body>
</html>