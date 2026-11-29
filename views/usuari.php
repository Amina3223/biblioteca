<?php
$id = $_GET['id'] ?? 0;
$usuari = $biblioteca->cercarUsuari((int)$id);
if (!$usuari) {
    echo "<h2>Usuari no trobat</h2>";
    return;
}
$action = $_GET['action'] ?? 'perfil';
?>
<h1>Perfil de Usuari: <?= htmlspecialchars($usuari->__get('nom')) ?></h1>
<ul class="list-group">
    <li class="list-item"><strong>ID:</strong> <?= $usuari->__get('id') ?></li>
    <li class="list-item"><strong>Nom:</strong> <?= htmlspecialchars($usuari->__get('nom')) ?></li>
    <li class="list-item"><strong>Email:</strong> <?= htmlspecialchars($usuari->__get('email')) ?></li>
    <li class="list-item"><strong>Data Registre:</strong> <?= $usuari->__get('dataRegistre')->format('Y-m-d H:i') ?></li>
    <li class="list-item"><strong>Materials Prestats Actualment:</strong> <?= $usuari->getNumeroMaterialsPrestats() ?></li>
    <li class="list-item"><strong>Representació (__toString):</strong> <?= htmlspecialchars((string)$usuari) ?></li>
</ul>

<h3>Materials Prestats Actualment</h3>
<table>
    <thead>
        <tr><th>ID</th><th>Títol</th><th>Tipus</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($usuari->getMaterialsPrestats() as $mat): ?>
        <tr>
            <td><?= $mat->getId() ?></td>
            <td><?= htmlspecialchars($mat->getTitol()) ?></td>
            <td><?= $mat->getTipus() ?></td>
            <td><a href="index.php?page=retorn&material_id=<?= $mat->getId() ?>" class="btn btn-danger">Retornar</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p><a href="index.php?page=usuaris" class="btn">Tornar als Usuaris</a></p>
