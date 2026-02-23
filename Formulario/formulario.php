<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$nombre = $_POST["nombre"];
$correo = $_POST["email"];
$contraseña = $_POST["password"];
$confirmarContraseña = $_POST["confirmarContraseña"];
$fechaNacimiento = $_POST["fechaNacimiento"];
$género = $_POST["género"];

//contraseñas:
if($contraseña !== $confirmarContraseña){
    echo "Las contraseñas no coinciden.";
    exit;
}

//si las contraseñas coinciden:
echo "<h1><strong>¡Registro completado!</strong></h1>";
echo "Bienvenid@, ". htmlspecialchars($nombre) . "<br>";

    } else {
        echo "Acceso denegado.";
}

?>