<h1>Llistat d'Usuaris</h1>
<table>
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Data Registre</th><th>Préstecs Actius</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->getUsuaris() as $u): ?>
        <tr>
            <td><?= $u->__get('id') ?></td>
            <td><?= htmlspecialchars($u->__get('nom')) ?></td>
            <td><?= htmlspecialchars($u->__get('email')) ?></td>
            <td><?= $u->__get('dataRegistre')->format('Y-m-d H:i') ?></td>
            <td><?= $u->getNumeroMaterialsPrestats() ?></td>
            <td>
                <a href="index.php?page=usuari&id=<?= $u->__get('id') ?>" class="btn">Perfil</a>
                <a href="index.php?page=usuari&id=<?= $u->__get('id') ?>&action=prestecs" class="btn" style="background: #8e44ad;">Historial</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
