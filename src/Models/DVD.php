<?php
namespace App\Models;

use App\Interfaces\Reservable;
use InvalidArgumentException;

/**
 * Classe DVD que hereta de Material i implementa Reservable.
 */
class DVD extends Material implements Reservable
{
    private int $duracio;
    private ?string $usuariReserva = null;

    public function __construct(
        int $id,
        string $titol,
        string $autor,
        int $anyPublicacio,
        int $duracio
    ) {
        parent::__construct($id, $titol, $autor, $anyPublicacio);
        $this->setDuracio($duracio);
    }

    public function calcularMulta(int $diesRetard): float
    {
        return $diesRetard * 1.00;
    }

    public function getTipus(): string
    {
        return "DVD";
    }

    public function getDuracio(): int
    {
        return $this->duracio;
    }

    public function setDuracio(int $minuts): void
    {
        if ($minuts <= 0) {
            throw new InvalidArgumentException("La duració ha de ser superior a 0 minuts");
        }
        $this->duracio = $minuts;
    }

    public function getDuracioFormatada(): string
    {
        $hores = intdiv($this->duracio, 60);
        $minutsRestants = $this->duracio % 60;
        return "{$hores}h {$minutsRestants}min";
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
