<?php
namespace App\Models;

use App\Interfaces\Reservable;
use InvalidArgumentException;

/**
 * Classe DVD que representa un DVD de la biblioteca.
 * Hereta de Material i implementa la interfície Reservable.
 */
class DVD extends Material implements Reservable
{
    private int $duracio; // en minuts
    private ?string $usuariReserva = null;

    /**
     * Constructor de DVD que crida al constructor pare i valida la duració.
     */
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

    /**
     * Calcula la multa per retard a raó de 1.00 € per dia.
     */
    public function calcularMulta(int $diesRetard): float
    {
        return max(0, $diesRetard) * 1.00;
    }

    /**
     * Retorna el tipus de material exacte.
     */
    public function getTipus(): string
    {
        return 'DVD';
    }

    public function getDuracio(): int
    {
        return $this->duracio;
    }

    /**
     * Estableix la duració amb validació (> 0).
     */
    public function setDuracio(int $minuts): void
    {
        if ($minuts <= 0) {
            throw new InvalidArgumentException("La duració ha de ser superior a 0 minuts.");
        }
        $this->duracio = $minuts;
    }

    /**
     * Retorna la duració formatejada (ex: 150 minuts -> "2h 30min").
     */
    public function getDuracioFormatada(): string
    {
        $hores = intdiv($this->duracio, 60);
        $minuts = $this->duracio % 60;
        return "{$hores}h {$minuts}min";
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
