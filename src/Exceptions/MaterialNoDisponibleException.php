<?php
namespace App\Exceptions;

use Exception;

/**
 * Excepció llançada quan un material no està disponible (prestat, reservat o no reservable).
 */
class MaterialNoDisponibleException extends Exception
{
    private int $materialId;

    /**
     * Constructor que rep l'ID del material i un missatge opcional.
     */
    public function __construct(int $materialId, string $message = "Material no disponible")
    {
        $this->materialId = $materialId;
        parent::__construct($message);
    }

    /**
     * Retorna l'ID del material afectat.
     */
    public function getMaterialId(): int
    {
        return $this->materialId;
    }

    /**
     * Mètode màgic __toString per personalitzar com es mostra l'error.
     */
    public function __toString(): string
    {
        return "Error: el material amb ID {$this->materialId} no està disponible. {$this->getMessage()}";
    }
}
