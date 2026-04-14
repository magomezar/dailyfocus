<?php
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit;
}

require_once __DIR__ . '/../config/database.php';

$habito_id = $_POST['habito_id'] ?? null;
$cumplido = $_POST['cumplido'] ?? null;
$fecha = date('Y-m-d');

if (!$habito_id || !isset($cumplido)) {
  echo json_encode([
    'success' => false, 
    'message' => 'Datos insuficientes'
  ]);
  $conn->close();
  exit;
}

// convertir a 0/1
$cumplido = $cumplido ? 1 : 0;

// 1) comprobar si existe registro hoy
$sql = "SELECT id FROM registro WHERE habito_id = ? AND fecha = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $habito_id, $fecha);
$stmt->execute();
$result = $stmt->get_result();
$registro = $result->fetch_assoc();

$stmt->close();

if ($registro) {
  // actualizar
  $sqlUpd = "UPDATE registro SET cumplido = ? WHERE id = ?";
  $stmtUpd = $conn->prepare($sqlUpd);
  $stmtUpd->bind_param("ii", $cumplido, $registro['id']);
  $stmtUpd->execute();
  $stmtUpd->close();
} else {
  // crear
  $sqlIns = "INSERT INTO registro (habito_id, fecha, cumplido) VALUES (?, ?, ?)";
  $stmtIns = $conn->prepare($sqlIns);
  $stmtIns->bind_param("isi", $habito_id, $fecha, $cumplido);
  $stmtIns->execute();
  $stmtIns->close();
}

echo json_encode([
  'success' => true
]);

$conn->close();
