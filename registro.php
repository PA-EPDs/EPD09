<?php

session_start();

require_once "conexion.php";

$nombre = "";
$apellidos = "";
$correo = "";
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

// Recoger y limpiar los datos del formulario
    $nombre = trim($_POST["nombre"] ?? "");
    $apellidos = trim($_POST["apellidos"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $contrasenya = $_POST["contrasenya"] ?? "";
    $repetir_contrasenya = $_POST["repetir_contrasenya"] ?? "";

// Validar que los campos estén completos
    if ($nombre == "") {
        $errores["nombre"] = "El nombre es obligatorio.";
    }

    if ($apellidos == "") {
        $errores["apellidos"] = "Los apellidos son obligatorios.";
    }

    if ($correo == "") {
        $errores["correo"] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores["correo"] = "Introduce un correo electrónico válido.";
    }

    if ($contrasenya == "") {
        $errores["contrasenya"] = "La contraseña es obligatoria.";
    }

    if ($repetir_contrasenya == "") {
        $errores["repetir_contrasenya"] = "Repite la contraseña.";
    } elseif ($contrasenya !== $repetir_contrasenya) {
        $errores["repetir_contrasenya"] = "Las contraseñas no coinciden.";
    }

// Comprobar longitudes de los campos
    if (strlen($nombre) > 100) {
        $errores["nombre"] = "El nombre no puede superar los 100 caracteres.";
    }

    if (strlen($apellidos) > 200) {
        $errores["apellidos"] = "Los apellidos no pueden superar los 200 caracteres.";
    }

    if (strlen($correo) > 50) {
        $errores["correo"] = "El correo no puede superar los 50 caracteres.";
    }

// Comprobar si el correo ya está registrado
    if (empty($errores)) {
        $consulta = $conexion->prepare(
                "SELECT id_usuario FROM usuario WHERE correo_e = :correo"
        );
        $consulta->execute(["correo" => $correo]);

        if ($consulta->fetch()) {
            $errores["correo"] = "Este correo electrónico ya está registrado.";
        }
    }

// Insertar el usuario si no hay errores
    if (empty($errores)) {

        $hash = password_hash($contrasenya, PASSWORD_DEFAULT);

        $consulta = $conexion->prepare(
                "INSERT INTO usuario (nombre, apellidos, correo_e, contrasenya)
             VALUES (:nombre, :apellidos, :correo, :contrasenya)"
        );

        $consulta->execute([
            "nombre" => $nombre,
            "apellidos" => $apellidos,
            "correo" => $correo,
            "contrasenya" => $hash
        ]);

        $_SESSION["mensaje_exito"] = "Registro realizado correctamente. Ya puedes iniciar sesión.";
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Registro de usuario</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>

    <body>

        <main>
            <div class="contenedor">

                <h1>Registro de usuario</h1>

                <form method="POST" action="registro.php">

                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre"
                           maxlength="100"
                           value="<?= htmlspecialchars($nombre) ?>"
                           class="<?= isset($errores["nombre"]) ? 'campo-invalido' : '' ?>">
                           <?php if (isset($errores["nombre"])): ?>
                        <p class="mensaje-error"><?= htmlspecialchars($errores["nombre"]) ?></p>
                    <?php endif; ?>

                    <label for="apellidos">Apellidos:</label>
                    <input type="text" id="apellidos" name="apellidos"
                           maxlength="200"
                           value="<?= htmlspecialchars($apellidos) ?>"
                           class="<?= isset($errores["apellidos"]) ? 'campo-invalido' : '' ?>">
                           <?php if (isset($errores["apellidos"])): ?>
                        <p class="mensaje-error"><?= htmlspecialchars($errores["apellidos"]) ?></p>
                    <?php endif; ?>

                    <label for="correo">Correo electrónico:</label>
                    <input type="email" id="correo" name="correo"
                           maxlength="50"
                           value="<?= htmlspecialchars($correo) ?>"
                           class="<?= isset($errores["correo"]) ? 'campo-invalido' : '' ?>">
                           <?php if (isset($errores["correo"])): ?>
                        <p class="mensaje-error"><?= htmlspecialchars($errores["correo"]) ?></p>
                    <?php endif; ?>

                    <label for="contrasenya">Contraseña:</label>
                    <input type="password" id="contrasenya" name="contrasenya"
                           class="<?= isset($errores["contrasenya"]) ? 'campo-invalido' : '' ?>">
                           <?php if (isset($errores["contrasenya"])): ?>
                        <p class="mensaje-error"><?= htmlspecialchars($errores["contrasenya"]) ?></p>
                    <?php endif; ?>

                    <label for="repetir_contrasenya">Repetir contraseña:</label>
                    <input type="password" id="repetir_contrasenya" name="repetir_contrasenya"
                           class="<?= isset($errores["repetir_contrasenya"]) ? 'campo-invalido' : '' ?>">
                           <?php if (isset($errores["repetir_contrasenya"])): ?>
                        <p class="mensaje-error"><?= htmlspecialchars($errores["repetir_contrasenya"]) ?></p>
                    <?php endif; ?>

                    <button type="submit" class="boton">Registrarse</button>

                </form>

                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión</a></p>

            </div>
        </main>

    </body>
</html>
