<?php

session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$usuario = trim($_POST["usuario"] ?? "");
$contrasena = $_POST["contrasena"] ?? "";

if ($usuario === "" || $contrasena === "") {
    header(
        "Location: login.php?" .
        http_build_query([
            "mensaje" => "Debe completar el usuario y la contraseña.",
            "tipo" => "error"
        ])
    );

    exit;
}

$usuarioCorrecto = "admin";
$contrasenaCorrecta = "12345";

if (
    $usuario === $usuarioCorrecto &&
    $contrasena === $contrasenaCorrecta
) {
    session_regenerate_id(true);

    $_SESSION["usuario_autenticado"] = true;
    $_SESSION["nombre_usuario"] = $usuario;
    $_SESSION["hora_acceso"] = date("d/m/Y H:i:s");

    header("Location: dashboard.php");
    exit;
}

header(
    "Location: login.php?" .
    http_build_query([
        "mensaje" => "Usuario o contraseña incorrectos.",
        "tipo" => "error"
    ])
);

exit;