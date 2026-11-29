<?php
$materialId = (int)($_GET['material_id'] ?? 0);
$usuariId = (int)($_GET['usuari_id'] ?? 3);

try {
    $result = $biblioteca->reservarMaterial($materialId, $usuariId);
    echo '<div class="alert-success"><strong>Reserva realitzada amb èxit!</strong></div>';
} catch (Exception $e) {
    echo '<div class="alert-error"><strong>Error al reservar:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
<p><a href="index.php?page=materials" class="btn">Tornar als Materials</a> <a href="index.php?page=reserves" class="btn">Veure Reserves</a></p>
