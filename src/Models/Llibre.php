<?php
namespace App\Models;

use App\Interfaces\Reservable;
use InvalidArgumentException;

/**
 * Classe Llibre que representa un llibre de la biblioteca.
 * Hereta de Material i implementa la interfície Reservable.
 */
class Llibre extends Material implements Reservable
{
    private int $numeroPagines;
    private ?string $usuariReserva = null;

    /**
     * Constructor de Llibre que crida al constructor pare i valida el nombre de pàgines.
     */
    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $numeroPagines
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setNumeroPagines($numeroPagines);
    }

    /**
     * Calcula la multa per retard a raó de 0.50 € per dia.
     */
    public function calcularMulta(int $diesRetard): float
    {
        return max(0, $diesRetard) * 0.50;
    }

    /**
     * Retorna el tipus de material exacte.
     */
    public function getTipus(): string
    {
        return 'Llibre';
    }

    public function getNumeroPagines(): int
    {
        return $this->numeroPagines;
    }

    /**
     * Estableix el nombre de pàgines amb validació (> 0).
     */
    public function setNumeroPagines(int $pagines): void
    {
        if ($pagines <= 0) {
            throw new InvalidArgumentException("El nombre de pàgines ha de ser superior a 0.");
        }
        $this->numeroPagines = $pagines;
    }

    // --- Implementació de la interfície Reservable ---

    public function reservar(string $nomUsuari): bool
    {
        if ($this->estaReservat()) {
            return false;
        }

        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio('reservat', "Reservat per {$nomUsuari}");
        return true;
    }

    public function cancelarReserva(): bool
    {
        if (!$this->estaReservat()) {
            return false;
        }

        $usuariAnterior = $this->usuariReserva;
        $this->usuariReserva = null;
        $this->registrarAccio('reserva_cancel·lada', "Reserva de {$usuariAnterior} cancel·lada");
        return true;
    }

    public function estaReservat(): bool
    {
        return $this->usuariReserva !== null;
    }

    public function getUsuariReserva(): ?string
    {
        return $this->usuariReserva;
    }
}
