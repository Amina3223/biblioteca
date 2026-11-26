<?php
namespace App\Interfaces;

/**
 * Interfície Reservable per als materials que admeten reserves (Llibres i DVDs).
 */
interface Reservable
{
    /**
     * Reserva el material per a un usuari. Retorna false si ja està reservat.
     */
    public function reservar(string $nomUsuari): bool;

    /**
     * Cancel·la la reserva actual. Retorna false si no n'hi havia cap.
     */
    public function cancelarReserva(): bool;

    /**
     * Comprova si el material està actualment reservat.
     */
    public function estaReservat(): bool;

    /**
     * Retorna el nom de l'usuari que ha fet la reserva, o null si no està reservat.
     */
    public function getUsuariReserva(): ?string;
}
