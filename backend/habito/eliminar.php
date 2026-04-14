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

if (!$habito_id || !$usuario_id) {
  echo json_encode([
    "success" => false,
    "message" => "Datos insuficientes"
  ]);
  exit;
}

// 1 borrar registros del hábito
$sql = "DELETE FROM registro WHERE habito_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $habito_id);
$stmt->execute();
$stmt->close();

// 2️ borrar el hábito
$sql = "DELETE FROM habito WHERE id = ? AND usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $habito_id, $usuario_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
  echo json_encode([
    "success" => true,
    "message" => "Hábito eliminado"
  ]);
} else {
  echo json_encode([
    "success" => false,
    "message" => "No se pudo eliminar el hábito"
  ]);
}

$stmt->close();
$conn->close();