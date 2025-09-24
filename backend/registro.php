<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_db";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Recibir datos del formulario
$username = $_POST['username'] ?? '';
$email    = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if ($username && $email && $password) {
    // 🔎 Verificar si el usuario ya existe
    $checkUser = "SELECT id FROM usuarios WHERE username='$username' LIMIT 1";
    $resultUser = $conn->query($checkUser);

    // 🔎 Verificar si el correo ya existe
    $checkEmail = "SELECT id FROM usuarios WHERE email='$email' LIMIT 1";
    $resultEmail = $conn->query($checkEmail);

    if ($resultUser && $resultUser->num_rows > 0) {
        echo "<script>alert('❌ El usuario ya existe.'); window.history.back();</script>";
    } elseif ($resultEmail && $resultEmail->num_rows > 0) {
        echo "<script>alert('❌ El correo ya está registrado.'); window.history.back();</script>";
    } else {
        // Insertar nuevo usuario
        $sql = "INSERT INTO usuarios (username, password, email) 
                VALUES ('$username', '$password', '$email')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('✅ Registro exitoso'); window.location.href='../frontend/login.html';</script>";
        } else {
            echo "<script>alert('⚠️ Error en la base de datos: " . $conn->error . "'); window.history.back();</script>";
        }
    }
} else {
    echo "<script>alert('⚠️ Faltan datos en el formulario'); window.history.back();</script>";
}

$conn->close();
?>
