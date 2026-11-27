<?php
namespace App\Models;

use InvalidArgumentException;

/**
 * Classe Revista que representa una revista de la biblioteca.
 * Hereta de Material (no implementa Reservable).
 */
class Revista extends Material
{
    private int $numeroEdicio;

    /**
     * Constructor de Revista que crida al constructor pare i valida el número d'edició.
     */
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $numeroEdicio
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroEdicio($numeroEdicio);
    }

    /**
     * Calcula la multa per retard a raó de 0.25 € per dia.
     */
    public function calcularMulta(int $diesRetard): float
    {
        return max(0, $diesRetard) * 0.25;
    }

    /**
     * Retorna el tipus de material exacte.
     */
    public function getTipus(): string
    {
        return 'Revista';
    }

    public function getNumeroEdicio(): int
    {
        return $this->numeroEdicio;
    }

    /**
     * Estableix el número d'edició amb validació (> 0).
     */
    public function setNumeroEdicio(int $numero): void
    {
        if ($numero <= 0) {
            throw new InvalidArgumentException("El número d'edició ha de ser superior a 0.");
        }
        $this->numeroEdicio = $numero;
    }
}
