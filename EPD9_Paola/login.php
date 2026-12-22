<?php
session_start();

require_once "conexion.php";

$correo = "";
$error = "";

// Recuperar el correo de la cookie si existe
if (isset($_COOKIE["recordar_usuario"])) {
    $correo = $_COOKIE["recordar_usuario"];
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"] ?? "");
    $contrasenya = $_POST["contrasenya"] ?? "";

    // Validar campos
    if ($correo == "" || $contrasenya == "") {
        $error = "Debes completar todos los campos.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "El correo electrónico no es válido.";
    } else {

        // Buscar el usuario en la base de datos
        $consulta = $conexion->prepare(
                "SELECT id_usuario, nombre, apellidos, correo_e, contrasenya, id_rol
             FROM usuario
             WHERE correo_e = :correo"
        );

        $consulta->execute(["correo" => $correo]);
        $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

        // Comprobar contraseña
        if ($usuario && password_verify($contrasenya, $usuario["contrasenya"])) {

            // Obtener el nombre del rol
            $consultaRol = $conexion->prepare(
                    "SELECT nombre FROM rol WHERE id_rol = :id_rol"
            );

            $consultaRol->execute(["id_rol" => $usuario["id_rol"]]);
            $rol = $consultaRol->fetch(PDO::FETCH_ASSOC);

            if ($rol) {

                // Crear sesión
                session_regenerate_id(true);

                $_SESSION["id_usuario"] = $usuario["id_usuario"];
                $_SESSION["nombre"] = $usuario["nombre"];
                $_SESSION["rol"] = $rol["nombre"];

                // Crear cookie de un día con el correo
                setcookie(
                        "recordar_usuario",
                        $correo,
                        [
                            "expires" => time() + 86400,
                            "path" => "/",
                            "httponly" => true,
                            "samesite" => "Lax"
                        ]
                );

                // Acceder al menú principal
                header("Location: index.php");
                exit;
            } else {
                $error = "El usuario no tiene un rol asignado.";
            }
        } else {
            $error = "Correo electrónico o contraseña incorrectos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Iniciar sesión</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>

    <body>

        <main>
            <div class="contenedor">

                <h1>Iniciar sesión</h1>

<?php if (isset($_SESSION["mensaje_exito"])): ?>
                    <p class="mensaje-exito">
                    <?= htmlspecialchars($_SESSION["mensaje_exito"]) ?>
                    </p>
                        <?php unset($_SESSION["mensaje_exito"]); ?>
                <?php endif; ?>

                <?php if ($error != ""): ?>
                    <p class="mensaje-error">
                    <?= htmlspecialchars($error) ?>
                    </p>
                    <?php endif; ?>

                <form method="POST" action="login.php">

                    <label for="correo">Correo electrónico:</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="<?= htmlspecialchars($correo) ?>"
                        required
                        >

                    <label for="contrasenya">Contraseña:</label>
                    <input
                        type="password"
                        id="contrasenya"
                        name="contrasenya"
                        required
                        >

                    <button type="submit" class="boton">
                        Entrar
                    </button>

                </form>

                <p>¿Todavía no tienes cuenta?
                    <a href="registro.php">Regístrate</a>
                </p>

            </div>
        </main>

    </body>
</html>
