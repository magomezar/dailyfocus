<?php
header("Access-Control-Allow-Origin: http://localhost:4200");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  exit;
}

require_once __DIR__ . '/../config/database.php';

$usuario_id = $_POST['usuario_id'] ?? null;
$fecha = date('Y-m-d');

if (!$usuario_id) {
  echo json_encode(['success' => false, 'message' => 'Usuario no válido']);
  $conn->close();
  exit;
}

// 1) Obtener hábitos del usuario
$sqlHabitos = "SELECT id, nombre, categoria_id FROM habito WHERE usuario_id = ?";
$stmtHabitos = $conn->prepare($sqlHabitos);
$stmtHabitos->bind_param("i", $usuario_id);
$stmtHabitos->execute();
$resultHabitos = $stmtHabitos->get_result();
$stmtHabitos->close();

$data = [];

while ($habito = $resultHabitos->fetch_assoc()) {

  $habito_id = $habito['id'];

  // 2) Comprobar si existe registro de hoy
  $sqlRegistro = "SELECT id, cumplido FROM registro WHERE habito_id = ? AND fecha = ?";
  $stmtRegistro = $conn->prepare($sqlRegistro);
  $stmtRegistro->bind_param("is", $habito_id, $fecha);
  $stmtRegistro->execute();
  $resultRegistro = $stmtRegistro->get_result();
  $registro = $resultRegistro->fetch_assoc();
  $stmtRegistro->close();

  if (!$registro) {
    // 3) Si no existe, crear registro con cumplido = 0
    $sqlInsert = "INSERT INTO registro (habito_id, fecha, cumplido) VALUES (?, ?, 0)";
    $stmtInsert = $conn->prepare($sqlInsert);
    $stmtInsert->bind_param("is", $habito_id, $fecha);
    $stmtInsert->execute();
    $registro_id = $stmtInsert->insert_id;
    $cumplido = 0;
    $stmtInsert->close();
  } else {
    $registro_id = $registro['id'];
    $cumplido = $registro['cumplido'];
  }

  $data[] = [
    "habito_id" => $habito_id,
    "nombre" => $habito['nombre'],
    "registro_id" => $registro_id,
    "cumplido" => (int)$cumplido,
    "categoria_id" => $habito['categoria_id']
  ];
}

echo json_encode([
  'success' => true, 
  'data' => $data
]);

$conn->close();
