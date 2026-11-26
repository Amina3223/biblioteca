<?php
namespace App\Traits;

/**
 * Trait Auditoria per registrar l'historial d'accions dels materials.
 */
trait Auditoria
{
    private array $historial = [];

    /**
     * Afegeix una entrada a l'historial amb la data actual, l'acció i els detalls.
     */
    public function registrarAccio(string $accio, string $detalls = ''): void
    {
        $this->historial[] = [
            'data' => date('Y-m-d H:i:s'),
            'accio' => $accio,
            'detalls' => $detalls
        ];
    }

    /**
     * Retorna tot l'historial d'accions.
     */
    public function obtenirHistorial(): array
    {
        return $this->historial;
    }

    /**
     * Retorna l'última acció registrada, o null si no n'hi ha cap.
     */
    public function obtenirUltimaAccio(): ?array
    {
        if (empty($this->historial)) {
            return null;
        }
        return end($this->historial);
    }

    /**
     * Buida completament l'historial d'accions.
     */
    public function netejarHistorial(): void
    {
        $this->historial = [];
    }
}
