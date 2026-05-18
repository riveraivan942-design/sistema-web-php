<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Web</title>

    <link rel="stylesheet" href="CSS/bootstrap.min.css">
    <style>
        body { 
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .container {
            flex: 1;
        }
        .navbar-brand {
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            📚 Ciencia
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="articulos.php">Artículos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="nosotros.php">Nosotros</a>
                </li>

                <?php if(!isset($_SESSION['usuario'])) { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="registro.php">📝 Registro</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="login.php">🔑 Login</a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link text-warning">
                            👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?>
                        </a>
                    </li>

                <?php } ?>

            </ul>
        </div>

    </div>

</nav>

<div class="container mt-4">