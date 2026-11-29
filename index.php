<?php
/**
 * Punt d'entrada únic (Router) de la Biblioteca Digital.
 */
require_once __DIR__ . '/vendor/autoload.php';

use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;

session_start();

if (!isset($_SESSION['biblioteca']) || (isset($_GET['page']) && $_GET['page'] === 'reset')) {
    if (isset($_GET['page']) && $_GET['page'] === 'reset') {
        session_destroy();
        session_start();
    }
    $_SESSION['biblioteca'] = DataGenerator::crear();
}

$biblioteca = $_SESSION['biblioteca'];
$page = $_GET['page'] ?? 'inici';
$error = null;
$missatge = null;

try {
    $vista = match ($page) {
        'inici' => 'views/inici.php',
        'materials' => 'views/materials.php',
        'material' => 'views/material.php',
        'usuaris' => 'views/usuaris.php',
        'usuari' => 'views/usuari.php',
        'prestecs' => 'views/prestecs.php',
        'prestec' => 'views/prestec.php',
        'retorn' => 'views/retorn.php',
        'reserves' => 'views/reserves.php',
        'reserva' => 'views/reserva.php',
        'estadistiques' => 'views/estadistiques.php',
        'auditoria' => 'views/auditoria.php',
        'demo_magic' => 'views/demo_magic.php',
        'demo_serialization' => 'views/demo_serialization.php',
        'demo_exceptions' => 'views/demo_exceptions.php',
        'demo_autoload' => 'views/demo_autoload.php',
        'reset' => 'views/reset.php',
        default => 'views/404.php',
    };
} catch (MaterialNoDisponibleException $e) {
    $error = (string) $e;
    $vista = 'views/error.php';
} catch (Exception $e) {
    $error = $e->getMessage();
    $vista = 'views/error.php';
}

// Navbar compartida per a totes les vistes
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Gestió de Biblioteca Digital</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f9f9f9; color: #333; }
        .navbar { background: #2c3e50; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .navbar a { color: white; text-decoration: none; margin-right: 15px; font-weight: bold; }
        .navbar a:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: white; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #34495e; color: white; }
        .stats-grid { display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap; }
        .stat-card { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex: 1; min-width: 150px; text-align: center; }
        .stat-card .number { font-size: 24px; font-weight: bold; color: #2980b9; }
        .btn { background: #2980b9; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn-danger { background: #c0392b; }
        .alert-error { background: #fadbd8; color: #78281f; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .alert-success { background: #d4efdf; color: #145a32; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        ul.list-group { background: white; padding: 0; list-style: none; border-radius: 5px; border: 1px solid #ddd; }
        li.list-item { padding: 10px 15px; border-bottom: 1px solid #eee; }
        li.list-item:last-child { border-bottom: none; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">🏠 Inici</a>
        <a href="index.php?page=materials">📚 Materials</a>
        <a href="index.php?page=usuaris">👥 Usuaris</a>
        <a href="index.php?page=prestecs">🔄 Préstecs</a>
        <a href="index.php?page=reserves">📝 Reserves</a>
        <a href="index.php?page=estadistiques">📊 Estadístiques</a>
        <a href="index.php?page=auditoria">🗂️ Auditoria</a>
        <a href="index.php?page=demo_magic">🔧 Màgia</a>
        <a href="index.php?page=demo_serialization">📦 Serialització</a>
        <a href="index.php?page=demo_exceptions">⚠️ Excepcions</a>
        <a href="index.php?page=demo_autoload">🔍 Autoload</a>
        <a href="index.php?page=reset" style="color: #e74c3c;">🔄 Reset</a>
    </nav>

    <?php if ($error): ?>
        <div class="alert-error"><strong>Error:</strong> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php 
    if (file_exists($vista)) {
        require $vista;
    } else {
        echo "<h2>Vista no trobada</h2>";
    }
    ?>
</body>
</html>
