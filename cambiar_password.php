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

if($_POST){

    $actual = trim($_POST['actual']);
    $nueva = trim($_POST['nueva']);
    $confirmar = trim($_POST['confirmar']);

    if(empty($actual) || empty($nueva) || empty($confirmar)){
        $mensaje = "Todos los campos son obligatorios";
        $tipo = "danger";
    }
    elseif(strlen($nueva) < 6){
        $mensaje = "La nueva contraseña debe tener mínimo 6 caracteres";
        $tipo = "danger";
    }
    elseif($nueva != $confirmar){
        $mensaje = "Las contraseñas nuevas no coinciden";
        $tipo = "danger";
    }
    else{
        try {
            $sql = $conexion->prepare("SELECT password FROM usuarios WHERE id = ?");
            $sql->execute([$id]);
            $usuario = $sql->fetch();
            
            if(password_verify($actual, $usuario['password'])){
                $nuevoHash = password_hash($nueva, PASSWORD_DEFAULT);
                
                $update = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
                
                if($update->execute([$nuevoHash, $id])){
                    $mensaje = "✅ Contraseña actualizada correctamente";
                    $tipo = "success";
                    echo '<script>setTimeout(function(){ window.location.href = "perfil.php"; }, 2000);</script>';
                } else {
                    $mensaje = "❌ Error al actualizar contraseña";
                    $tipo = "danger";
                }
            } else {
                $mensaje = "❌ La contraseña actual es incorrecta";
                $tipo = "danger";
            }
        } catch(PDOException $e) {
            $mensaje = "❌ Error en la base de datos";
            $tipo = "danger";
        }
    }
}

include "template/cabecera.php";
?>

<div class="row">
    <!-- Menú lateral (igual que en perfil.php) -->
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
    
    <!-- Contenido principal para cambiar contraseña -->
    <div class="col-md-9">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="text-center mb-4">
                    🔒 Cambiar Contraseña
                </h2>

                <?php if($mensaje != "") { ?>
                    <div class="alert alert-<?php echo $tipo; ?> alert-dismissible fade show" role="alert">
                        <?php echo $mensaje; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>🔐 Contraseña Actual</label>
                        <input type="password" name="actual" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>✨ Nueva Contraseña</label>
                        <input type="password" name="nueva" class="form-control" required>
                        <small class="text-muted">Mínimo 6 caracteres</small>
                    </div>

                    <div class="mb-3">
                        <label>✅ Confirmar Nueva Contraseña</label>
                        <input type="password" name="confirmar" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">
                        🔄 Actualizar Contraseña
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include "template/pie.php"; ?>