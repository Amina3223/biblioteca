<?php
namespace App\Models;

use DateTime;

/**
 * Classe Prestec que gestiona el préstec d'un material a un usuari.
 */
class Prestec
{
    private DateTime $dataPrestec;
    private DateTime $dataRetornMaxim;
    private ?DateTime $dataRetornReal = null;
    private bool $actiu = true;

    /**
     * Constructor de Prestec. Per defecte, el termini és de 14 dies.
     */
    public function __construct(
        private int $id,
        private Usuari $usuari,
        private Material $material,
        int $diesTermini = 14
    ) {
        $this->dataPrestec = new DateTime();
        $this->dataRetornMaxim = (clone $this->dataPrestec)->modify("+{$diesTermini} days");
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsuari(): Usuari
    {
        return $this->usuari;
    }

    public function getMaterial(): Material
    {
        return $this->material;
    }

    public function getDataPrestec(): DateTime
    {
        return $this->dataPrestec;
    }

    public function getDataRetornMaxim(): DateTime
    {
        return $this->dataRetornMaxim;
    }

    public function getDataRetornReal(): ?DateTime
    {
        return $this->dataRetornReal;
    }

    public function isActiu(): bool
    {
        return $this->actiu;
    }

    /**
     * Tanca el préstec registrat, marcant el material com a retornat.
     */
    public function retornar(): void
    {
        if (!$this->actiu) {
            return;
        }

        $this->dataRetornReal = new DateTime();
        $this->actiu = false;
        $this->material->retornar();
    }

    /**
     * Calcula els dies de retard respecte a la data límit.
     */
    public function calcularDiesRetard(): int
    {
        $dataComparacio = $this->dataRetornReal ?? new DateTime();
        
        if ($dataComparacio <= $this->dataRetornMaxim) {
            return 0;
        }

        $interval = $this->dataRetornMaxim->diff($dataComparacio);
        return (int) $interval->format('%a');
    }

    /**
     * Calcula la multa total del préstec utilitzant el mètode del material.
     */
    public function calcularMulta(): float
    {
        $diesRetard = $this->calcularDiesRetard();
        return $this->material->calcularMulta($diesRetard);
    }

    /**
     * Representació en text del préstec.
     */
    public function __toString(): string
    {
        $estat = $this->actiu ? 'Actiu' : 'Finalitzat';
        return "Préstec #{$this->id} [{$estat}] - Usuari: {$this->usuari->getNom()} | Material: {$this->material->getTitol()}";
    }
}
