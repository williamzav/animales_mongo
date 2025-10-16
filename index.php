<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . "/clases/Crud.php";

$crud = new Crud();
$datos = $crud->mostrarDatos();

$mensaje = '';
if (isset($_SESSION['mensaje_crud'])) {
    $mensaje = $crud->mensajesCrud($_SESSION['mensaje_crud']);
    unset($_SESSION['mensaje_crud']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/bootstrap5/bootstrap.min.css">
    <link rel="stylesheet" href="./public/fontawesome-free-6.1.1-web/css/all.css">
    <link rel="stylesheet" href="./public/css/estilo.css">
    <title>CRUD Animales - MongoDB con PHP</title>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-4">
                <div class="card-body">
                    <h2>CRUD de Animales con MongoDB y PHP</h2>
                    <a href="agregar.php" class="btn btn-primary">
                        <i class="fa-solid fa-paw"></i> Agregar nuevo animal
                    </a>
                    <hr>

                    <table class="table table-sm table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>Nombre Mascota</th>
                                <th>Edad</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Nombre del Dueño</th>
                                <th>Editar</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($datos as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item->nombre_mascota); ?></td>
                                <td><?php echo htmlspecialchars($item->edad); ?></td>
                                <td><?php echo htmlspecialchars($item->especie); ?></td>
                                <td><?php echo htmlspecialchars($item->raza); ?></td>
                                <td><?php echo htmlspecialchars($item->nombre_dueno); ?></td>
                                <td class="text-center">
                                    <form action="actualizar.php" method="POST">
                                        <input type="hidden" value="<?php echo $item->_id; ?>" name="id">
                                        <button class="btn btn-warning btn-sm">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="text-center">
                                    <form action="eliminar.php" method="POST">
                                        <input type="hidden" value="<?php echo $item->_id; ?>" name="id">
                                        <button class="btn btn-danger btn-sm">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="./public/bootstrap5/bootstrap.bundle.min.js"></script>
<script src="./public/sweetalert.min.js"></script>
<?php if($mensaje): ?>
<script>
    <?php echo $mensaje; ?>;
</script>
<?php endif; ?>
</body>
</html>