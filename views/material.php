<?php
$id = $_GET['id'] ?? 0;
$material = $biblioteca->cercarPerId((int)$id);
if (!$material) {
    echo "<h2>Material no trobat</h2>";
    return;
}
?>
<h1>Detall del Material</h1>
<ul class="list-group">
    <li class="list-item"><strong>ID:</strong> <?= $material->getId() ?></li>
    <li class="list-item"><strong>Tipus:</strong> <?= $material->getTipus() ?></li>
    <li class="list-item"><strong>Títol:</strong> <?= htmlspecialchars($material->getTitol()) ?></li>
    <li class="list-item"><strong>Autor:</strong> <?= htmlspecialchars($material->getAutor()) ?></li>
    <li class="list-item"><strong>Any de Publicació:</strong> <?= $material->getAnyPublicacio() ?></li>
    <li class="list-item"><strong>Estat:</strong> <?= $material->isDisponible() ? 'Disponible' : 'Prestat' ?></li>
    <li class="list-item"><strong>Representació (__toString):</strong> <?= htmlspecialchars((string)$material) ?></li>
    <?php if ($material instanceof App\Interfaces\Reservable): ?>
        <li class="list-item"><strong>Reservat:</strong> <?= $material->estaReservat() ? 'Sí (per ' . htmlspecialchars($material->getUsuariReserva()) . ')' : 'No' ?></li>
    <?php endif; ?>
</ul>

<h3>Historial d'Auditoria</h3>
<table>
    <thead>
        <tr><th>Data</th><th>Acció</th><th>Detalls</th></tr>
    </thead>
    <tbody>
        <?php foreach ($material->obtenirHistorial() as $h): ?>
        <tr>
            <td><?= $h['data'] ?></td>
            <td><?= $h['accio'] ?></td>
            <td><?= htmlspecialchars($h['detalls']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p><a href="index.php?page=materials" class="btn">Tornar als Materials</a></p>
