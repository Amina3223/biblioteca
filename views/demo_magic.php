<h1>Demostració de Mètodes Màgics</h1>
<?php
$usuaris = $biblioteca->getUsuaris();
$usuari = reset($usuaris) ?: new App\Models\Usuari(1, "Anna Puig", "anna@mail.com");
$llibre = $biblioteca->cercarPerId(1);
?>
<ul class="list-group">
    <li class="list-item"><strong>__toString (Material):</strong> <?= (string)$llibre ?></li>
    <li class="list-item"><strong>__toString (Usuari):</strong> <?= (string)$usuari ?></li>
    <li class="list-item"><strong>__call ($biblioteca->getLlibres()):</strong> <?= count($biblioteca->getLlibres()) ?> llibres trobats</li>
    <li class="list-item"><strong>__call ($biblioteca->getRevistes()):</strong> <?= count($biblioteca->getRevistes()) ?> revistes trobades</li>
    <li class="list-item"><strong>__call ($biblioteca->getDVDs()):</strong> <?= count($biblioteca->getDVDs()) ?> DVDs trobats</li>
    <li class="list-item"><strong>__get (usuari->nom):</strong> <?= $usuari->__get('nom') ?></li>
    <li class="list-item"><strong>__get (usuari->email):</strong> <?= $usuari->__get('email') ?></li>
</ul>

<h3>Prova de __set no permès (lança excepció)</h3>
<?php
try {
    $usuari->__set('nom', 'Nou Nom');
} catch (LogicException $e) {
    echo '<div class="alert-error">Excepció capturada correctament: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
