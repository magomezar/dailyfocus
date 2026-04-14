<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../config/database.php';

$usuario_id = $_GET['usuario_id'] ?? null;
$habito_id = $_GET['habito_id'] ?? null;

if (!$usuario_id) {
    echo json_encode([
        "success" => false, 
        "message" => "Usuario no válido"
    ]);
    $conn->close();
    exit;
}

$fechaHoy = date('Y-m-d');
$fechaSemana = date('Y-m-d', strtotime('-7 days'));
$fechaMes = date('Y-m-d', strtotime('-30 days'));

$whereHabito = "";
$params = [];
$types = "";

if ($habito_id) {
    $whereHabito = "AND r.habito_id = ?";
    $types .= "i";
    $params[] = $habito_id;
}

// Funciones auxiliares
function contarCumplidos($conn, $usuario_id, $fechaInicio, $fechaFin, $whereHabito, $types, $params) {
    $sql = "
        SELECT COUNT(*) AS cumplidos
        FROM registro r
        INNER JOIN habito h ON h.id = r.habito_id
        WHERE h.usuario_id = ?
          AND r.fecha BETWEEN ? AND ?
          AND r.cumplido = 1
        $whereHabito
    ";

    $stmt = $conn->prepare($sql);

    $allTypes = "iss" . $types;
    $allParams = array_merge([$usuario_id, $fechaInicio, $fechaFin], $params);

    $stmt->bind_param($allTypes, ...$allParams);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return (int)$result['cumplidos'];
}

function contarTotales($conn, $usuario_id, $fechaInicio, $fechaFin, $whereHabito, $types, $params) {
    $sql = "
        SELECT COUNT(*) AS total
        FROM registro r
        INNER JOIN habito h ON h.id = r.habito_id
        WHERE h.usuario_id = ?
          AND r.fecha BETWEEN ? AND ?
        $whereHabito
    ";

    $stmt = $conn->prepare($sql);

    $allTypes = "iss" . $types;
    $allParams = array_merge([$usuario_id, $fechaInicio, $fechaFin], $params);

    $stmt->bind_param($allTypes, ...$allParams);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return (int)$result['total'];
}

// Calculos
$diaCumplidos = contarCumplidos($conn, $usuario_id, $fechaHoy, $fechaHoy, $whereHabito, $types, $params);
$diaTotal = contarTotales($conn, $usuario_id, $fechaHoy, $fechaHoy, $whereHabito, $types, $params);

$semanaCumplidos = contarCumplidos($conn, $usuario_id, $fechaSemana, $fechaHoy, $whereHabito, $types, $params);
$semanaTotal = contarTotales($conn, $usuario_id, $fechaSemana, $fechaHoy, $whereHabito, $types, $params);

$mesCumplidos = contarCumplidos($conn, $usuario_id, $fechaMes, $fechaHoy, $whereHabito, $types, $params);
$mesTotal = contarTotales($conn, $usuario_id, $fechaMes, $fechaHoy, $whereHabito, $types, $params);

echo json_encode([
    "success" => true,
    "data" => [
        "dia" => ["cumplidos" => $diaCumplidos, "total" => $diaTotal],
        "semana" => ["cumplidos" => $semanaCumplidos, "total" => $semanaTotal],
        "mes" => ["cumplidos" => $mesCumplidos, "total" => $mesTotal]
    ]
]);

$conn->close();
?>
