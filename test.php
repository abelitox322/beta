<?php
// Conexión a la base de datos (ajusta estos datos)
$pdo = new PDO("mysql:host=localhost;dbname=busc_db", "root", "");

// ID de la cita médica
$id = 1;

$sql = "SELECT a.*, d.name AS doctor_name 
        FROM appointment a
        JOIN doctor d ON a.doctor_id = d.id
        WHERE a.id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result) {
    echo "Nombre del doctor: " . $result['doctor_name'];
} else {
    echo "No se encontró la cita médica o no tiene doctor asignado.";
}
?>