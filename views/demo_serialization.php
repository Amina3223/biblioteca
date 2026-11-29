<h1>Demostració de Serialització (__sleep i __wakeup)</h1>
<p>Comprovació que les notificacions temporals no es guarden en serialitzar l'usuari:</p>
<?php
$usuariDemo = new App\Models\Usuari(99, "Test Usuari", "test@mail.com");
$usuariDemo->afegirNotificacio("Aquesta notificació s'esborrarà al serialitzar");
echo "<p>Notificacions abans de serialitzar: 1</p>";

$serialized = serialize($usuariDemo);
$unserialized = unserialize($serialized);

echo "<p>Notificacions després de deserialitzar (gràcies a __wakeup): " . count($unserialized->obtenirNotificacions()) . "</p>";
?>
