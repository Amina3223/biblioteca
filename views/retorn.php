<?php
$materialId = (int)($_GET['material_id'] ?? 0);

try {
    $multa = $biblioteca->retornarMaterial($materialId);
    echo '<div class="alert-success"><strong>Material retornat correctament!</strong>';
    if ($multa > 0) {
        echo ' S\'ha aplicat una multa de <strong>' . number_format($multa, 2) . ' €</strong> per retard.';
    } else {
        echo ' No hi ha cap multa pendent.';
    }
    echo '</div>';
} catch (Exception $e) {
    echo '<div class="alert-error"><strong>Error al retornar:</strong> ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
<p><a href="index.php?page=materials" class="btn">Tornar als Materials</a> <a href="index.php?page=prestecs" class="btn">Veure Préstecs</a></p>
