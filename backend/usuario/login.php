<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

if (!$email || !$password) {
  echo json_encode([
    "success" => false, 
    "message" => "Email y password obligatorios"
  ]);
  $conn->close();
  exit;
}

$sql = "SELECT id, nombre, email FROM usuario WHERE email=? AND password=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  echo json_encode([
    "success" => true,
    "id" => $row['id'],
    "nombre" => $row['nombre'],
    "email" => $row['email']
  ]);
} else {
  echo json_encode([
    "success" => false, 
    "message" => "Credenciales incorrectas"
  ]);
  exit;
}

$stmt->close();
$conn->close();

