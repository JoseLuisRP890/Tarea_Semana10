<?php

session_start();

$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        [
            "expires" => time() - 42000,
            "path" => $parametros["path"],
            "domain" => $parametros["domain"],
            "secure" => $parametros["secure"],
            "httponly" => $parametros["httponly"],
            "samesite" => "Lax"
        ]
    );
}

session_destroy();

header(
    "Location: index.php?" .
    http_build_query([
        "mensaje" => "La sesión se cerró correctamente y los datos temporales fueron eliminados.",
        "tipo" => "exito"
    ])
);

exit;