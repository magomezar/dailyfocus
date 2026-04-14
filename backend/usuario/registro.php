<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$nombre = $_POST['nombre'] ?? null;
$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

if (!$nombre || !$email || !$password) {
  echo json_encode([
    "success" => false, 
    "message" => "Datos incompletos"
  ]);
  exit;
}

// Comprobar si ya existe email
$sql = "SELECT id FROM usuario WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  echo json_encode([
    "success" => false, 
    "message" => "Email ya registrado"
  ]);
  $stmt->close();
  $conn->close();
  exit;
}

$stmt->close();

$sql = "INSERT INTO usuario (nombre, email, password) VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $email, $password);

if ($stmt->execute()) {
  echo json_encode([
    "success" => true, 
    "message" => "Usuario registrado"
  ]);
} else {
  echo json_encode([
    "success" => false, 
    "message" => "Error al registrar"
  ]);
}

$stmt->close();
$conn->close();
