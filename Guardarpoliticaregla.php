<?php
header('Content-Type: application/json; charset=utf-8');
require '../../conexion/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$nombre      = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$contexto    = isset($_POST['contexto']) ? trim($_POST['contexto']) : '';
$dias        = isset($_POST['dias']) ? trim($_POST['dias']) : '';
$anterior    = isset($_POST['anterior']) ? trim($_POST['anterior']) : '';
$posterior   = isset($_POST['posterior']) ? trim($_POST['posterior']) : '';
$prorroga    = isset($_POST['prorroga']) ? trim($_POST['prorroga']) : '';
$baseDias    = isset($_POST['baseDias']) ? trim($_POST['baseDias']) : '';
$politicaId  = isset($_POST['tipo']) ? (int) $_POST['tipo'] : 0;
$comprobante = isset($_POST['comprobante']) ? (int) $_POST['comprobante'] : 0;

if ($nombre === '' || $dias === '' || $anterior === '') {
    echo json_encode(['success' => false, 'message' => 'Debe completar todos los campos obligatorios.']);
    exit;
}

if ($politicaId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Debe seleccionar un tipo de política válido (FK).']);
    exit;
}

if ($comprobante <= 0) {
    echo json_encode(['success' => false, 'message' => 'Debe seleccionar un comprobante válido (FK).']);
    exit;
}

if (mb_strlen($nombre) > 65) {
    echo json_encode(['success' => false, 'message' => 'El nombre de la política no puede superar los 65 caracteres.']);
    exit;
}

// Validar FK 1: fac.politicas
$chkPol = $conexion->prepare("SELECT `politica_id` FROM `fac.politicas` WHERE `politica_id` = ? LIMIT 1");
if (!$chkPol) {
    echo json_encode(['success' => false, 'message' => 'Error al validar tipo de política: ' . $conexion->error]);
    exit;
}
$chkPol->bind_param('i', $politicaId);
$chkPol->execute();
$chkPol->store_result();
if ($chkPol->num_rows === 0) {
    $chkPol->close();
    echo json_encode(['success' => false, 'message' => 'El tipo de política seleccionado no existe.']);
    exit;
}
$chkPol->close();

/* Validar FK 2: tabla de comprobantes (ajusta nombre de tabla y columna si aplica)
$chkComp = $conexion->prepare("SELECT `comprob_id` FROM `fac.comprobantes` WHERE `comprob_id` = ? LIMIT 1");
if (!$chkComp) {
    echo json_encode(['success' => false, 'message' => 'Error al validar comprobante: ' . $conexion->error]);
    exit;
}
$chkComp->bind_param('i', $comprobante);
$chkComp->execute();
$chkComp->store_result();
if ($chkComp->num_rows === 0) {
    $chkComp->close();
    echo json_encode(['success' => false, 'message' => 'El comprobante seleccionado no existe.']);
    exit;
}
$chkComp->close();
*/

$sql = "INSERT INTO `fac.politicas_reglas` (
            `politicaregla_nombre`,
            `politicaregla_contexto`,
            `politicaregla_dias`,
            `politicaregla_diasanterior`,
            `politicaregla_diasposterior`,
            `politicaregla_diasprorroga`,
            `politicaregla_basedias`,
            `politica_id`,
            `comprob_id`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Error al preparar la consulta: ' . $conexion->error]);
    exit;
}

$stmt->bind_param('sssssssii', $nombre, $contexto, $dias, $anterior, $posterior, $prorroga, $baseDias, $politicaId, $comprobante);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Política registrada correctamente.',
        'id' => $conexion->insert_id
    ]);
} else {
    $msg = ($stmt->errno === 1452)
        ? 'No se pudo registrar: el tipo de política o comprobante indicado no existe (error de clave foránea).'
        : 'No se pudo registrar la política: ' . $stmt->error;
    echo json_encode(['success' => false, 'message' => $msg]);
}

$stmt->close();





<?php
header('Content-Type: application/json; charset=utf-8');
require '../../conexion/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

$id          = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$nombre      = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$contexto    = isset($_POST['contexto']) ? trim($_POST['contexto']) : '';
$dias        = isset($_POST['dias']) ? trim($_POST['dias']) : '';
$anterior    = isset($_POST['anterior']) ? trim($_POST['anterior']) : '';
$posterior   = isset($_POST['posterior']) ? trim($_POST['posterior']) : '';
$prorroga    = isset($_POST['prorroga']) ? trim($_POST['prorroga']) : '';
$baseDias    = isset($_POST['baseDias']) ? trim($_POST['baseDias']) : '';
$politicaId  = isset($_POST['tipo']) ? (int) $_POST['tipo'] : 0;
$comprobante = isset($_POST['comprobante']) ? (int) $_POST['comprobante'] : 0;

if ($id <= 0 || $nombre === '' || $dias === '' || $anterior === '' || $posterior === '' || $prorroga === '' || $baseDias === '') {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos para actualizar la política.']);
    exit;
}

if ($politicaId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Debe seleccionar un tipo de política válido (FK).']);
    exit;
}

if ($comprobante <= 0) {
    echo json_encode(['success' => false, 'message' => 'Debe seleccionar un comprobante válido (FK).']);
    exit;
}

if (mb_strlen($nombre) > 65) {
    echo json_encode(['success' => false, 'message' => 'El nombre de la política no puede superar los 65 caracteres.']);
    exit;
}

// Validar FK 1: fac.politicas
$chkPol = $conexion->prepare("SELECT `politica_id` FROM `fac.politicas` WHERE `politica_id` = ? LIMIT 1");
if (!$chkPol) {
    echo json_encode(['success' => false, 'message' => 'Error al validar tipo de política: ' . $conexion->error]);
    exit;
}
$chkPol->bind_param('i', $politicaId);
$chkPol->execute();
$chkPol->store_result();
if ($chkPol->num_rows === 0) {
    $chkPol->close();
    echo json_encode(['success' => false, 'message' => 'El tipo de política seleccionado no existe.']);
    exit;
}
$chkPol->close();

/* Validar FK 2: tabla de comprobantes (ajusta nombre de tabla y columna si aplica)
$chkComp = $conexion->prepare("SELECT `comprob_id` FROM `fac.comprobantes` WHERE `comprob_id` = ? LIMIT 1");
if (!$chkComp) {
    echo json_encode(['success' => false, 'message' => 'Error al validar comprobante: ' . $conexion->error]);
    exit;
}
$chkComp->bind_param('i', $comprobante);
$chkComp->execute();
$chkComp->store_result();
if ($chkComp->num_rows === 0) {
    $chkComp->close();
    echo json_encode(['success' => false, 'message' => 'El comprobante seleccionado no existe.']);
    exit;
}
$chkComp->close();
*/

$sql = "UPDATE `fac.politicas_reglas`
        SET `politicaregla_nombre` = ?,
            `politicaregla_contexto` = ?,
            `politicaregla_dias` = ?,
            `politicaregla_diasanterior` = ?,
            `politicaregla_diasposterior` = ?,
            `politicaregla_diasprorroga` = ?,
            `politicaregla_basedias` = ?,
            `politica_id` = ?,
            `comprob_id` = ?
        WHERE `politicaregla_id` = ?";

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => $conexion->error]);
    exit;
}

$stmt->bind_param('sssssssiii', $nombre, $contexto, $dias, $anterior, $posterior, $prorroga, $baseDias, $politicaId, $comprobante, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Política Regla actualizada correctamente.']);
} else {
    $msg = ($stmt->errno === 1452)
        ? 'No se pudo actualizar: el tipo de política o comprobante indicado no existe (error de clave foránea).'
        : 'No se pudo actualizar: ' . $stmt->error;
    echo json_encode(['success' => false, 'message' => $msg]);
}

$stmt->close();
