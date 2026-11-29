<?php
// Gestió de cancel·lació de reserva si es passa un action=cancel
if (isset($_GET['action']) && $_GET['action'] === 'cancel' && isset($_GET['material_id'])) {
    $mat = $biblioteca->cercarPerId((int)$_GET['material_id']);
    if ($mat instanceof App\Interfaces\Reservable) {
        $mat->cancelarReserva();
        echo '<div class="alert-success">Reserva cancel·lada correctament! El material torna a estar lliure de reserves.</div>';
    }
}
?>
<h1>Llistat de Reserves Actives</h1>
<table>
    <thead>
        <tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Usuari que reserva</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->llistarReserves() as $m): ?>
        <tr>
            <td><?= $m->getId() ?></td>
            <td><?= $m->getTipus() ?></td>
            <td><?= htmlspecialchars($m->getTitol()) ?></td>
            <td><?= htmlspecialchars($m->getUsuariReserva()) ?></td>
            <td>
                <a href="index.php?page=material&id=<?= $m->getId() ?>" class="btn">Veure</a>
                <a href="index.php?page=reserves&action=cancel&material_id=<?= $m->getId() ?>" class="btn btn-danger">Cancel·lar Reserva</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
