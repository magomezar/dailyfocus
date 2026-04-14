<?php
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit;
}

require_once __DIR__ . "/../config/database.php";

$habito_id = $_POST['habito_id'] ?? null;
$usuario_id = $_POST['usuario_id'] ?? null;
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$categoria_id = $_POST['categoria_id'] ?? null;

if (!$habito_id || !$usuario_id || !$nombre || !$descripcion || !$categoria_id) {
  echo json_encode([
    "success" => false,
    "message" => "Datos insuficientes"
  ]);
  $conn->close();
  exit;
}

$sql = "UPDATE habito 
        SET nombre = ?, descripcion = ?, categoria_id = ?
        WHERE id = ? AND usuario_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssiii", $nombre, $descripcion, $categoria_id, $habito_id, $usuario_id);


if ($stmt->execute()) {
  echo json_encode([
    "success" => true,
    "message" => "Hábito actualizado"
  ]);
} else {
  echo json_encode([
    "success" => false,
    "message" => "Error al actualizar"
  ]);
}

$stmt->close();
$conn->close();
