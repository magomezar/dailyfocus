<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

$usuario_id = $_POST['usuario_id'] ?? null;

if (!$usuario_id) {
  echo json_encode([
    "success" => false, 
    "message" => "Usuario no identificado"
  ]);
  $conn->close();
  exit;
}

$sql = "
  SELECT 
    h.id,
    h.nombre,
    h.descripcion,
    h.usuario_id,
    h.categoria_id,
    c.nombre AS categoria
  FROM habito h
  JOIN categoria c ON c.id = h.categoria_id
  WHERE h.usuario_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$habitos = [];
while ($row = $result->fetch_assoc()) {
  $habitos[] = $row;
}

echo json_encode([
  "success" => true, 
  "data" => $habitos
]);

$stmt->close();
$conn->close();

