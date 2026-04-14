<?php
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit;
}

require_once __DIR__ . '/../config/database.php';

$usuario_id = $_GET['usuario_id'] ?? null;

if (!$usuario_id) {
  echo json_encode([
    'success' => false, 
    'message' => 'Usuario no válido'
  ]);
  $conn->close();
  exit;
}

$sql = "
SELECT 
  r.fecha,
  h.nombre,
  r.cumplido
FROM registro r
JOIN habito h ON r.habito_id = h.id
WHERE h.usuario_id = ?
ORDER BY r.fecha DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$result = $stmt->get_result();
$data = [];

while ($row = $result->fetch_assoc()) {
  $data[] = $row;
}

echo json_encode([
  'success' => true,
  'data' => $data
]);

$stmt->close();
$conn->close();
