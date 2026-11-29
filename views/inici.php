<h1>Benvingut a la <?= htmlspecialchars($biblioteca->getNom()) ?></h1>
<p>Sistema de gestió de biblioteca digital orientat a objectes en PHP.</p>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Materials</h3>
        <span class="number"><?= count($biblioteca->getMaterials()) ?></span>
    </div>
    <div class="stat-card">
        <h3>Total Usuaris</h3>
        <span class="number"><?= count($biblioteca->getUsuaris()) ?></span>
    </div>
    <div class="stat-card">
        <h3>Préstecs Actius</h3>
        <span class="number"><?= count($biblioteca->llistarPrestecsActius()) ?></span>
    </div>
    <div class="stat-card">
        <h3>Reserves Actives</h3>
        <span class="number"><?= count($biblioteca->llistarReserves()) ?></span>
    </div>
</div>

<p><a href="index.php?page=materials" class="btn">Veure Materials</a> <a href="index.php?page=usuaris" class="btn">Veure Usuaris</a></p>
