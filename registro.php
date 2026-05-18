<?php

require_once "conexion.php";

$mensaje = "";
$tipo = "";

if($_POST){

    $cedula = trim($_POST['cedula']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $confirmar_password = trim($_POST['confirmar_password']);

    if(
        empty($cedula) ||
        empty($nombre) ||
        empty($correo) ||
        empty($password) ||
        empty($confirmar_password)
    ){
        $mensaje = "Todos los campos son obligatorios";
        $tipo = "danger";
    }
    elseif(!preg_match('/^[0-9]{10}$/', $cedula)){
        $mensaje = "La cédula debe tener 10 dígitos";
        $tipo = "danger";
    }
    elseif(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $mensaje = "Correo inválido";
        $tipo = "danger";
    }
    elseif(strlen($password) < 6){
        $mensaje = "La contraseña debe tener mínimo 6 caracteres";
        $tipo = "danger";
    }
    elseif($password != $confirmar_password){
        $mensaje = "Las contraseñas no coinciden";
        $tipo = "danger";
    }
    else{
        try {
            // Verificar si el correo ya existe (Prepared Statement)
            $verificar = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $verificar->execute([$correo]);
            
            if($verificar->rowCount() > 0){
                $mensaje = "El correo ya está registrado";
                $tipo = "danger";
            } else {
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                
                $sql = $conexion->prepare("INSERT INTO usuarios (cedula, nombre, correo, password) VALUES (?, ?, ?, ?)");
                
                if($sql->execute([$cedula, $nombre, $correo, $passwordHash])){
                    $mensaje = "Usuario registrado correctamente";
                    $tipo = "success";
                    // Limpiar formulario
                    echo '<script>setTimeout(function(){ window.location.href = "login.php"; }, 2000);</script>';
                } else {
                    $mensaje = "Error al registrar";
                    $tipo = "danger";
                }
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

    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-body">

                <h2 class="text-center mb-4">
                    Registro de Usuario
                </h2>

                <?php if($mensaje != "") { ?>
                    <div class="alert alert-<?php echo $tipo; ?> alert-dismissible fade show" role="alert">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <form method="POST">

                    <div class="mb-3">
                        <label>Cédula</label>
                        <input type="text" name="cedula" class="form-control" maxlength="10" pattern="[0-9]{10}" required>
                        <small class="text-muted">10 dígitos numéricos</small>
                    </div>

                    <div class="mb-3">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Correo</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                        <small class="text-muted">Mínimo 6 caracteres</small>
                    </div>

                    <div class="mb-3">
                        <label>Confirmar Contraseña</label>
                        <input type="password" name="confirmar_password" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">
                        Registrarse
                    </button>

                </form>

                <div class="text-center mt-3">
                    <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
                </div>

            </div>

        </div>

    </div>

</div>

<?php include "template/pie.php"; ?>