<?php $stats = $biblioteca->obtenirEstadistiques(); ?>
<h1>Estadístiques del Sistema</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Materials</h3>
        <span class="number"><?= $stats['total'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Disponibles</h3>
        <span class="number"><?= $stats['disponibles'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Prestats</h3>
        <span class="number"><?= $stats['prestats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Reservats</h3>
        <span class="number"><?= $stats['reservats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Multes Pendents</h3>
        <span class="number"><?= number_format($stats['multesPendents'], 2) ?> €</span>
    </div>
</div>

<h3>Materials per Tipus</h3>
<ul class="list-group">
    <li class="list-item"><strong>Llibres:</strong> <?= $stats['perTipus']['Llibre'] ?></li>
    <li class="list-item"><strong>Revistes:</strong> <?= $stats['perTipus']['Revista'] ?></li>
    <li class="list-item"><strong>DVDs:</strong> <?= $stats['perTipus']['DVD'] ?></li>
</ul>
