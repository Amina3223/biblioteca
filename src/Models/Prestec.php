<?php
namespace App\Models;

use DateTime;

/**
 * Classe Prestec que gestiona el préstec d'un material a un usuari.
 */
class Prestec
{
    private DateTime $dataPrestec;
    private ?DateTime $dataRetorn = null;

    public function __construct(
        private Material $material,
        private Usuari $usuari,
        private int $diesLimitPrestec = 14,
        ?DateTime $dataPrestec = null
    ) {
        $this->dataPrestec = $dataPrestec ?? new DateTime();
    }

    public function retornar(): void
    {
        $this->dataRetorn = new DateTime();
        $this->material->retornar();
        $this->usuari->eliminarPrestec($this->material->getId());
    }

    public function estaActiu(): bool
    {
        return $this->dataRetorn === null;
    }

    public function calcularDiesRetard(): int
    {
        $dataFinal = $this->dataRetorn ?? new DateTime();
        
        // Data límit de préstec
        $dataLimit = clone $this->dataPrestec;
        $dataLimit->modify("+{$this->diesLimitPrestec} days");

        if ($dataFinal > $dataLimit) {
            $diferencia = $dataFinal->diff($dataLimit);
            return (int) $diferencia->days;
        }

        return 0;
    }

    public function calcularMulta(): float
    {
        $diesRetard = $this->calcularDiesRetard();
        return $this->material->calcularMulta($diesRetard);
    }

    public function estaVencut(): bool
    {
        return $this->calcularDiesRetard() > 0;
    }

    public function getDiesPendents(): int
    {
        $dataActual = new DateTime();
        $dataLimit = clone $this->dataPrestec;
        $dataLimit->modify("+{$this->diesLimitPrestec} days");

        if ($this->dataRetorn !== null) {
            return 0; // Ja retornat
        }

        $diferencia = $dataActual->diff($dataLimit);
        $dies = (int) $diferencia->days;

        return $dataActual > $dataLimit ? -$dies : $dies;
    }

    public function getMaterial(): Material
    {
        return $this->material;
    }

    public function getUsuari(): Usuari
    {
        return $this->usuari;
    }

    public function getDataPrestec(): DateTime
    {
        return $this->dataPrestec;
    }

    public function getDataRetorn(): ?DateTime
    {
        return $this->dataRetorn;
    }

    public function getDiesLimitPrestec(): int
    {
        return $this->diesLimitPrestec;
    }
}
