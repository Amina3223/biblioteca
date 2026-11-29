<?php
namespace App\Data;

use App\Models\Biblioteca;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\DVD;
use App\Models\Usuari;
use DateTime;

/**
 * Classe DataGenerator per inicialitzar la biblioteca amb dades de prova.
 */
class DataGenerator
{
    public static function crear(): Biblioteca
    {
        $biblioteca = new Biblioteca("Biblioteca Municipal Digital");

        // 4 Llibres
        $biblioteca->afegirMaterial(new Llibre(1, "El nom de la rosa", "Umberto Eco", 1980, 512));
        $biblioteca->afegirMaterial(new Llibre(2, "La sombra del viento", "Carlos Ruiz Zafón", 2001, 576));
        $biblioteca->afegirMaterial(new Llibre(3, "Crim i càstig", "Fiódor Dostoievski", 1866, 672));
        $biblioteca->afegirMaterial(new Llibre(4, "1984", "George Orwell", 1949, 328));

        // 3 Revistes
        $biblioteca->afegirMaterial(new Revista(5, "National Geographic", "RBA", 2023, 145));
        $biblioteca->afegirMaterial(new Revista(6, "Sàpiens", "Sàpiens Publicacions", 2023, 230));
        $biblioteca->afegirMaterial(new Revista(7, "Computer Hoy", "Axel Springer", 2023, 580));

        // 3 DVDs
        $biblioteca->afegirMaterial(new DVD(8, "Interstellar", "Christopher Nolan", 2014, 169));
        $biblioteca->afegirMaterial(new DVD(9, "Inception", "Christopher Nolan", 2010, 148));
        $biblioteca->afegirMaterial(new DVD(10, "Matrix", "Wachowski Sisters", 1999, 136));

        // 4 Usuaris
        $biblioteca->afegirUsuari(new Usuari(1, "Anna Puig", "anna@mail.com"));
        $biblioteca->afegirUsuari(new Usuari(2, "Marc Martí", "marc@mail.com"));
        $biblioteca->afegirUsuari(new Usuari(3, "Laura Ferrer", "laura@mail.com"));
        $biblioteca->afegirUsuari(new Usuari(4, "Jordi Bosch", "jordi@mail.com"));

        // Préstecs inicials
        // 1. Préstec antic i vençut (per provar multes) fa 25 dies
        $dataAntiga = new DateTime();
        $dataAntiga->modify("-25 days");
        $biblioteca->prestarMaterial(2, 1, $dataAntiga); // La sombra del viento a Anna Puig (vençut)

        // 2. Préstec actiu recent (fa 3 dies)
        $dataRecent = new DateTime();
        $dataRecent->modify("-3 days");
        $biblioteca->prestarMaterial(8, 2, $dataRecent); // Interstellar a Marc Martí

        // 1 Reserva (Inception reservat per Laura Ferrer)
        $biblioteca->reservarMaterial(9, 3);

        return $biblioteca;
    }
}
