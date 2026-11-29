<?php
namespace App\Models;

use App\Interfaces\Reservable;
use InvalidArgumentException;

/**
 * Classe Llibre que hereta de Material i implementa Reservable.
 */
class Llibre extends Material implements Reservable
{
    private int $numeroPagines;
    private ?string $usuariReserva = null;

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

    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 0.50;
    }

    public function getTipus(): string
    {
        return "Llibre";
    }

    public function getNumeroPagines(): int
    {
        return $this->numeroPagines;
    }

    public function setNumeroPagines(int $pagines): void
    {
        if ($pagines <= 0) {
            throw new InvalidArgumentException("El nombre de pàgines ha de ser superior a 0");
        }
        $this->numeroPagines = $pagines;
    }

    public function reservar(string $nomUsuari): bool
    {
        if ($this->estaReservat()) {
            return false;
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio("reservat", "Reservat per $nomUsuari");
        return true;
    }

    public function cancelarReserva(): bool
    {
        if (!$this->estaReservat()) {
            return false;
        }
        $this->usuariReserva = null;
        $this->registrarAccio("reserva_cancel·lada");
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
