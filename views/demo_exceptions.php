<h1>Demostració de les 5 Excepcions Personalitzades</h1>
<ul>
    <?php
    // 1. MaterialNoTrobatException
    try {
        $biblioteca->cercarPerId(9999);
        throw new App\Exceptions\MaterialNoTrobatException("Material 9999 no existeix");
    } catch (App\Exceptions\MaterialNoTrobatException $e) {
        echo "<li>✅ Capturada <strong>MaterialNoTrobatException</strong>: " . htmlspecialchars($e->getMessage()) . "</li>";
    }

    // 2. MaterialNoDisponibleException
    try {
        throw new App\Exceptions\MaterialNoDisponibleException(2, "Està prestat");
    } catch (App\Exceptions\MaterialNoDisponibleException $e) {
        echo "<li>✅ Capturada <strong>MaterialNoDisponibleException</strong> (__toString): " . htmlspecialchars((string)$e) . "</li>";
    }

    // 3. MaterialNoPrestatException
    try {
        throw new App\Exceptions\MaterialNoPrestatException("El material no estava prestat");
    } catch (App\Exceptions\MaterialNoPrestatException $e) {
        echo "<li>✅ Capturada <strong>MaterialNoPrestatException</strong>: " . htmlspecialchars($e->getMessage()) . "</li>";
    }

    // 4. UsuariNoTrobatException
    try {
        throw new App\Exceptions\UsuariNoTrobatException("L'usuari no existeix");
    } catch (App\Exceptions\UsuariNoTrobatException $e) {
        echo "<li>✅ Capturada <strong>UsuariNoTrobatException</strong>: " . htmlspecialchars($e->getMessage()) . "</li>";
    }

    // 5. EmailInvalidException
    try {
        new App\Models\Usuari(5, "Error", "correu-invali");
    } catch (App\Exceptions\EmailInvalidException $e) {
        echo "<li>✅ Capturada <strong>EmailInvalidException</strong>: " . htmlspecialchars($e->getMessage()) . "</li>";
    }
    ?>
</ul>
