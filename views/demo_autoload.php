<h1>Demostració d'Autoloading PSR-4</h1>
<p>Classes carregades al namespace <code>App\</code>:</p>
<ul>
    <?php
    $classes = get_declared_classes();
    $appClasses = array_filter($classes, fn($c) => str_starts_with($c, 'App\\'));
    foreach ($appClasses as $class) {
        echo "<li>" . htmlspecialchars($class) . "</li>";
    }
    ?>
</ul>
