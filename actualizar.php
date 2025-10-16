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
    <title>Actualizar Animal</title>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col">
            <div class="card mt-4">
                <div class="card-body">
                    <a href="index.php" class="btn btn-outline-info">
                        <i class="fa-solid fa-angles-left"></i> Regresar
                    </a>
                    <h2>Actualizar registro de animal</h2>

                    <form action="procesos/actualizar.php" method="POST">
                        <input type="hidden" value="<?php echo $datos->_id; ?>" name="id">
                        
                        <label for="nombre_mascota">Nombre de la mascota</label>
                        <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" 
                               value="<?php echo htmlspecialchars($datos->nombre_mascota); ?>" required>
                        
                        <label for="edad">Edad</label>
                        <input type="number" class="form-control" id="edad" name="edad" min="0" 
                               value="<?php echo htmlspecialchars($datos->edad); ?>" required>
                        
                        <label for="especie">Especie</label>
                        <input type="text" class="form-control" id="especie" name="especie" 
                               value="<?php echo htmlspecialchars($datos->especie); ?>" required>
                        
                        <label for="raza">Raza</label>
                        <input type="text" class="form-control" id="raza" name="raza" 
                               value="<?php echo htmlspecialchars($datos->raza); ?>" required>
                        
                        <label for="nombre_dueno">Nombre del dueño</label>
                        <input type="text" class="form-control" id="nombre_dueno" name="nombre_dueno" 
                               value="<?php echo htmlspecialchars($datos->nombre_dueno); ?>" required>
                        
                        <button class="btn btn-warning mt-3">
                            <i class="fa-solid fa-floppy-disk"></i> Actualizar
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