index
<?php

require 'config/database.php';
$db = new Database();
$con = $db->conectar("https://supportindeed.com/phpMyAdmin/index.php?route=/server/databases");

$sql = $con->prepare("SELECT id, nombre, precio FROM productos WHERE activo=1");
$sql->execute("");
$resultado = $sql->fetchAll(PDO::FETCH_ASSOC);

?>
index
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda en linea</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
    rel="stylesheet" 
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" 
    crossorigin="anonymous">
    <link rel="stylesheet" href="css/estilos.css">


</head>
<body>
    
    <header data-bs-theme="dark">

        <div class="navbar navbar-expand-lg navbar-dark bg-dark">
          <div class="container">
            <a href="#" class="navbar-brand">
              <img src="img/productos/Logotipo.png" width="70" height="70" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" aria-hidden="true" class="me-2" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></img>
              <strong>Tienda Infotep</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarHeader" aria-controls="navbarHeader" 
            aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarHeader">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">Catalogo</a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">Contacto</a>
                    </li>
                </ul>

                <a href="carrito.php" class="btn btn-primary">Carrito</a>
            </div>
          </div>
        </div>
      </header>

      <!-- Contenido-->

      <main>
        <br>
        <div class="container">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
              <?php foreach($resultado as $row) { ?>
                <div class="col">
                  <div class="card shadow-sm">
                    <?php

                    $id = $row['id'];
                    $imagen = "img/productos/" .$id . "/principal.jpg";

                    if(!file_exists($imagen)){
                      $imagen = "img/productos/no-photo.png";
                    }

                    ?>
                    <img src="<?php echo $imagen; ?>">
                    <div class="card-body">
                      <h5 class="card-title"><?php echo $row['nombre']; ?></h5>
                        <p class="card-text"><?php echo $row['precio']; ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group">
                          <a href="" class="btn btn-primary">Detalles</a>
                        </div>
                        <a href="" class="btn btn-success">Agregar</a>
                    </div>
                      </div>
                    </div>
                  </div>
                  <?php } ?>
                </div>
        </div>
        </div>

      </main>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" 
integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" 
crossorigin="anonymous"></script>

</html>