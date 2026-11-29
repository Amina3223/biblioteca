<h1>Llistat de Materials</h1>
<p>
    Filtrar per tipus: 
    <a href="index.php?page=materials">Tots</a> | 
    <a href="index.php?page=materials&type=llibre">Llibres</a> | 
    <a href="index.php?page=materials&type=revista">Revistes</a> | 
    <a href="index.php?page=materials&type=dvd">DVDs</a>
</p>

<!-- Selector global d'usuari per als préstecs i reserves -->
<div style="background: #fff; padding: 15px; margin-bottom: 20px; border-radius: 5px; border: 1px solid #ddd;">
    <label for="selectUsuari"><strong>Selecciona l'usuari actiu per operar:</strong></label>
    <select id="selectUsuari" class="form-control" style="padding: 5px; margin-left: 10px;">
        <?php foreach ($biblioteca->getUsuaris() as $u): ?>
            <option value="<?= $u->__get('id') ?>"><?= htmlspecialchars($u->__get('nom')) ?> (<?= htmlspecialchars($u->__get('email')) ?>)</option>
        <?php endforeach; ?>
    </select>
</div>

<?php
$typeFilter = $_GET['type'] ?? null;
$materialsList = $typeFilter ? $biblioteca->llistarPerTipus(ucfirst($typeFilter)) : $biblioteca->getMaterials();
?>

<table>
    <thead>
        <tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Autor</th><th>Any</th><th>Estat</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($materialsList as $m): ?>
        <tr>
            <td><?= $m->getId() ?></td>
            <td><?= $m->getTipus() ?></td>
            <td><a href="index.php?page=material&id=<?= $m->getId() ?>"><?= htmlspecialchars($m->getTitol()) ?></a></td>
            <td><?= htmlspecialchars($m->getAutor()) ?></td>
            <td><?= $m->getAnyPublicacio() ?></td>
            <td><?= $m->isDisponible() ? 'Disponible' : 'Prestat' ?></td>
            <td>
                <a href="index.php?page=material&id=<?= $m->getId() ?>" class="btn">Detall</a>
                <?php if ($m->isDisponible()): ?>
                    <a href="#" class="btn btn-prestar" data-id="<?= $m->getId() ?>">Prestar</a>
                <?php else: ?>
                    <a href="index.php?page=retorn&material_id=<?= $m->getId() ?>" class="btn btn-danger">Retornar</a>
                    <!-- Botó per provar l'excepció de préstec duplicat -->
                    <a href="#" class="btn btn-prestar-error" data-id="<?= $m->getId() ?>" style="background: #78281f;" title="Intentar prestar un material ja ocupat">Prestar (Error)</a>
                <?php endif; ?>
                
                <?php if ($m instanceof App\Interfaces\Reservable): ?>
                    <?php if (!$m->estaReservat()): ?>
                        <a href="#" class="btn btn-reservar" data-id="<?= $m->getId() ?>" style="background: #d68910;">Reservar</a>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Botó per a revistes per provocar l'excepció de no reservable al pas 6 -->
                    <a href="#" class="btn btn-reservar" data-id="<?= $m->getId() ?>" style="background: #d68910;">Reservar</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>
// Script simple per connectar el dropdown d'usuaris amb els botons d'acció dinàmica
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('selectUsuari');
    
    document.querySelectorAll('.btn-prestar').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const matId = this.getAttribute('data-id');
            const userId = select.value;
            window.location.href = `index.php?page=prestec&material_id=${matId}&usuari_id=${userId}`;
        });
    });

    document.querySelectorAll('.btn-prestar-error').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const matId = this.getAttribute('data-id');
            const userId = select.value;
            window.location.href = `index.php?page=prestec&material_id=${matId}&usuari_id=${userId}`;
        });
    });

    document.querySelectorAll('.btn-reservar').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const matId = this.getAttribute('data-id');
            const userId = select.value;
            window.location.href = `index.php?page=reserva&material_id=${matId}&usuari_id=${userId}`;
        });
    });
});
</script>
