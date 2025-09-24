<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crud_db";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Recibir datos
$email = $_POST['email'] ?? '';
$pass = $_POST['password'] ?? '';

if ($email && $pass) {
    $sql = "SELECT * FROM usuarios WHERE email='$email' AND password='$pass' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $_SESSION['email'] = $email;
        echo "<script>alert('✅ Bienvenido $email'); window.location.href='../frontend/index.html';</script>";
    } else {
        echo "<script>alert('❌ Email o contraseña incorrectos'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('⚠️ Debes completar todos los campos'); window.history.back();</script>";
}

$conn->close();
?>
