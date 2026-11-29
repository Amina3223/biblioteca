<h1>Llistat de Préstecs Actius</h1>
<table>
    <thead>
        <tr><th>Material</th><th>Usuari</th><th>Data Préstec</th><th>Dies Pendents / Retard</th><th>Multa Estimada</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->llistarPrestecsActius() as $p): ?>
        <tr <?= $p->estaVencut() ? 'style="background: #fadbd8;"' : '' ?>>
            <td><?= htmlspecialchars($p->getMaterial()->getTitol()) ?> (<?= $p->getMaterial()->getTipus() ?>)</td>
            <td><?= htmlspecialchars($p->getUsuari()->__get('nom')) ?></td>
            <td><?= $p->getDataPrestec()->format('Y-m-d') ?></td>
            <td>
                <?php if ($p->estaVencut()): ?>
                    <span style="color: red; font-weight: bold;">Vençut de <?= $p->calcularDiesRetard() ?> dies</span>
                <?php else: ?>
                    Queden <?= $p->getDiesPendents() ?> dies
                <?php endif; ?>
            </td>
            <td><?= number_format($p->calcularMulta(), 2) ?> €</td>
            <td>
                <a href="index.php?page=retorn&material_id=<?= $p->getMaterial()->getId() ?>" class="btn btn-danger">Retornar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
