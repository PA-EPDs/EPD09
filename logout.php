<?php

session_start();

// Destruir la sesión actual.
session_destroy();

// Eliminar la cookie que recuerda el nombre de usuario.
setcookie("recordar_usuario", "", time() - 3600, "/");

// Volver a la página de inicio de sesión.
header("Location: login.php");
exit;
?>