<?php

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

require_once "conexion.php";

$id = $_SESSION['id'];
$mensaje = "";
$tipo = "";

try {
    $sql = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
    $sql->execute([$id]);
    $usuario = $sql->fetch();
    
    if(!$usuario) {
        header("Location: logout.php");
        exit();
    }
} catch(PDOException $e) {
    die("Error al cargar datos");
}

if($_POST && isset($_POST['actualizar_perfil'])){

    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);

    if(empty($nombre) || empty($correo)){
        $mensaje = "Todos los campos son obligatorios";
        $tipo = "danger";
    }
    elseif(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $mensaje = "Correo inválido";
        $tipo = "danger";
    }
    else{
        try {
            $verificar = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
            $verificar->execute([$correo, $id]);
            
            if($verificar->rowCount() > 0){
                $mensaje = "El correo ya está registrado por otro usuario";
                $tipo = "danger";
            } else {
                $actualizar = $conexion->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id = ?");
                
                if($actualizar->execute([$nombre, $correo, $id])){
                    $_SESSION['usuario'] = $nombre;
                    $_SESSION['correo'] = $correo;
                    $mensaje = "Datos actualizados correctamente";
                    $tipo = "success";
                    
                    // Actualizar datos mostrados
                    $usuario['nombre'] = $nombre;
                    $usuario['correo'] = $correo;
                } else {
                    $mensaje = "Error al actualizar";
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

<!-- Contenido con menú lateral y formulario -->
<div class="row">
    <!-- Menú lateral -->
    <div class="col-md-3 mb-4">
        <div class="card shadow">
            <div class="card-body text-center">
                <img src="img/avatar.png" width="80" class="rounded-circle mb-3">
                <h5><?php echo htmlspecialchars($_SESSION['usuario']); ?></h5>
                <hr>
                <div class="d-grid gap-2">
                    <a href="perfil.php" class="btn btn-outline-primary btn-sm">
                        👤 Mi Perfil
                    </a>
                    <a href="cambiar_password.php" class="btn btn-outline-warning btn-sm">
                        🔒 Cambiar Contraseña
                    </a>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">
                        🚪 Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contenido principal del perfil -->
    <div class="col-md-9">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="text-center mb-4">
                    👤 Mi Perfil
                </h2>

                <?php if($mensaje != "") { ?>
                    <div class="alert alert-<?php echo $tipo; ?> alert-dismissible fade show" role="alert">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>📄 Cédula</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($usuario['cedula']); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label>👤 Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>📧 Correo</label>
                        <input type="email" name="correo" class="form-control" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>📅 Fecha de Registro</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($usuario['fecha_registro']); ?>" disabled>
                    </div>

                    <button type="submit" name="actualizar_perfil" class="btn btn-primary w-100">
                        💾 Actualizar Datos
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "template/pie.php"; ?>