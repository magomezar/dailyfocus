<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$usuario_id = $_POST['usuario_id'] ?? null;
$categoria_id = $_POST['categoria_id'] ?? null;

if (!$usuario_id || !$nombre || !$descripcion || !$categoria_id) {
  echo json_encode([
    "success" => false,
    "message" => "Datos insuficientes"
  ]);
  $conn->close();
  exit;
}

$sql = "INSERT INTO habito (nombre, descripcion, usuario_id, categoria_id)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $nombre, $descripcion, $usuario_id, $categoria_id);


if ($stmt->execute()) {
  echo json_encode([
    "success" => true,
    "message" => "Hábito creado correctamente"
  ]);
} else {
  echo json_encode([
    "success" => false,
    "message" => "Error al crear hábito"
  ]);
}

$stmt->close();
$conn->close();
