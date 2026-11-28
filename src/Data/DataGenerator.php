<?php
namespace App\Data;

use App\Models\Biblioteca;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\DVD;
use App\Models\Usuari;

/**
 * Classe DataGenerator per inicialitzar dades de prova a la biblioteca.
 */
class DataGenerator
{
    public static function popular(Biblioteca $biblioteca): void
    {
        // Afegir materials de prova
        $biblioteca->afegirMaterial(new Llibre(1, "El Quixot", "Miguel de Cervantes", 1605, 863));
        $biblioteca->afegirMaterial(new Llibre(2, "La Sombra del Viento", "Carlos Ruiz Zafón", 2001, 576));
        $biblioteca->afegirMaterial(new Revista(3, "National Geographic", "Diversos", 2026, 150));
        $biblioteca->afegirMaterial(new Revista(4, "Investigación y Ciencia", "Editions Belin", 2026, 45));
        $biblioteca->afegirMaterial(new DVD(5, "Interstellar", "Christopher Nolan", 2014, 169));
        $biblioteca->afegirMaterial(new DVD(6, "Inception", "Christopher Nolan", 2010, 148));

        // Afegir usuaris de prova
        $biblioteca->afegirUsuari(new Usuari(1, "Anna Garcia", "anna.garcia@biblioteca.cat"));
        $biblioteca->afegirUsuari(new Usuari(2, "Marc Pujol", "marc.pujol@biblioteca.cat"));
        $biblioteca->afegirUsuari(new Usuari(3, "Laura Martí", "laura.marti@biblioteca.cat"));
    }
}
