<?php
namespace App\Interfaces;

/**
 * Interfície per als materials que es poden reservar.
 */
interface Reservable
{
    public function reservar(string $nomUsuari): bool;
    public function cancelarReserva(): bool;
    public function estaReservat(): bool;
    public function getUsuariReserva(): ?string;
}
