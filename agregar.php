<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./public/bootstrap5/bootstrap.min.css">
    <link rel="stylesheet" href="./public/fontawesome-free-6.1.1-web/css/all.css">
    <title>Agregar Animal</title>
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
                    <h2>Agregar nuevo animal</h2>
                    <form action="procesos/insertar.php" method="POST">
                        <label for="nombre_mascota">Nombre de la mascota</label>
                        <input type="text" class="form-control" id="nombre_mascota" name="nombre_mascota" required>
                        
                        <label for="edad">Edad</label>
                        <input type="number" class="form-control" id="edad" name="edad" min="0" required>
                        
                        <label for="especie">Especie</label>
                        <input type="text" class="form-control" id="especie" name="especie" required>
                        
                        <label for="raza">Raza</label>
                        <input type="text" class="form-control" id="raza" name="raza" required>
                        
                        <label for="nombre_dueno">Nombre del dueño</label>
                        <input type="text" class="form-control" id="nombre_dueno" name="nombre_dueno" required>
                        
                        <button class="btn btn-primary mt-3">
                            <i class="fa-solid fa-floppy-disk"></i> Agregar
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