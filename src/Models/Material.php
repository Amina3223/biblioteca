<?php
namespace App\Models;

use App\Traits\Auditoria;

/**
 * Classe abstracta base per a tots els materials de la biblioteca.
 */
abstract class Material
{
    use Auditoria;

    protected bool $disponible = true;

    /**
     * Constructor amb propietats promocionades de PHP 8.
     */
    public function __construct(
        protected int $id,
        protected string $titol,
        protected string $autor,
        protected int $anyPublicacio
    ) {}

    /**
     * Calcula la multa acumulada segons els dies de retard.
     */
    abstract public function calcularMulta(int $diesRetard): float;

    /**
     * Retorna el tipus concret de material ("Llibre", "Revista" o "DVD").
     */
    abstract public function getTipus(): string;

    /**
     * Marca el material com a prestat si està disponible i registra l'acció.
     */
    public function prestar(): bool
    {
        if (!$this->disponible) {
            return false;
        }

        $this->disponible = false;
        $this->registrarAccio('prestat', "Material #{$this->id} prestat");
        return true;
    }

    /**
     * Marca el material com a disponible novament i registra l'acció.
     */
    public function retornar(): void
    {
        $this->disponible = true;
        $this->registrarAccio('retornat', "Material #{$this->id} retornat");
    }

    /**
     * Representació en text de l'objecte Material.
     */
    public function __toString(): string
    {
        $estat = $this->disponible ? 'Disponible' : 'No disponible';
        return "[{$this->getTipus()}] #{$this->id} - {$this->titol} ({$this->autor}, {$this->anyPublicacio}) - {$estat}";
    }

    // Getters obligatoris
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitol(): string
    {
        return $this->titol;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function getAnyPublicacio(): int
    {
        return $this->anyPublicacio;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }
}
