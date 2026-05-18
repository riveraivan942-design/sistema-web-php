<?php

session_start();

if(isset($_SESSION['usuario'])){
    header("Location: perfil.php");
    exit();
}

require_once "conexion.php";

$mensaje = "";
$tipo = "";

if($_POST){

    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);

    if(empty($correo) || empty($password)){
        $mensaje = "Todos los campos son obligatorios";
        $tipo = "danger";
    }
    elseif(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $mensaje = "Correo inválido";
        $tipo = "danger";
    }
    else{
        try {
            $sql = $conexion->prepare("SELECT id, nombre, correo, password FROM usuarios WHERE correo = ?");
            $sql->execute([$correo]);
            
            if($sql->rowCount() > 0){
                $usuario = $sql->fetch();
                
                if(password_verify($password, $usuario['password'])){
                    $_SESSION['usuario'] = $usuario['nombre'];
                    $_SESSION['correo'] = $usuario['correo'];
                    $_SESSION['id'] = $usuario['id'];
                    
                    header("Location: perfil.php");
                    exit();
                } else {
                    $mensaje = "Contraseña incorrecta";
                    $tipo = "danger";
                }
            } else {
                $mensaje = "Usuario no encontrado";
                $tipo = "danger";
            }
        } catch(PDOException $e) {
            $mensaje = "Error en la base de datos";
            $tipo = "danger";
        }
    }
}

include "template/cabecera.php";
?>

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow">

            <div class="card-body">

                <h2 class="text-center mb-4">
                    Iniciar Sesión
                </h2>

                <?php if($mensaje != "") { ?>
                    <div class="alert alert-<?php echo $tipo; ?> alert-dismissible fade show" role="alert">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <form method="POST">

                    <div class="mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-success w-100">
                        Ingresar
                    </button>

                </form>

                <div class="text-center mt-3">
                    <a href="registro.php">¿No tienes cuenta? Regístrate</a>
                </div>

            </div>

        </div>

    </div>

</div>

<?php include "template/pie.php"; ?>