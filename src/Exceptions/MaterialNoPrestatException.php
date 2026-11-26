<?php
namespace App\Exceptions;

use Exception;

/**
 * Excepció llançada quan es intenta retornar un material que no estava prestat.
 */
class MaterialNoPrestatException extends Exception
{
    // Hereta el comportament estàndard d'una excepció de PHP
}
