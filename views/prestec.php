<?php
$materialId = (int)($_GET['material_id'] ?? 0);
$usuariId = (int)($_GET['usuari_id'] ?? 1);

try {
    $prestec = $biblioteca->prestarMaterial($materialId, $usuariId);
    echo '<div class="alert-success"><strong>Préstec realitzat amb èxit!</strong> El material "' . htmlspecialchars($prestec->getMaterial()->getTitol()) . '" ha estat prestat a ' . htmlspecialchars($prestec->getUsuari()->__get('nom')) . '.</div>';
} catch (Exception $e) {
    echo '<div class="alert-error"><strong>Error al prestar:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
<p><a href="index.php?page=materials" class="btn">Tornar als Materials</a> <a href="index.php?page=prestecs" class="btn">Veure Préstecs</a></p>
