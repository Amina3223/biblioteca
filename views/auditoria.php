<h1>Historial d'Auditoria Global</h1>
<table>
    <thead>
        <tr><th>Material ID</th><th>Títol</th><th>Data</th><th>Acció</th><th>Detalls</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->getMaterials() as $m): ?>
            <?php foreach ($m->obtenirHistorial() as $h): ?>
            <tr>
                <td><?= $m->getId() ?></td>
                <td><?= htmlspecialchars($m->getTitol()) ?></td>
                <td><?= $h['data'] ?></td>
                <td><?= $h['accio'] ?></td>
                <td><?= htmlspecialchars($h['detalls']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </tbody>
</table>
