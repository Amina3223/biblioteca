<?php
namespace App\Models;

use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Interfaces\Reservable;

/**
 * Classe Biblioteca que centralitza la gestió de materials, usuaris i préstecs.
 */
class Biblioteca
{
    private array $materials = [];
    private array $usuaris = [];
    private array $prestecs = [];

    /**
     * Afegeix un material al catàleg de la biblioteca.
     */
    public function afegirMaterial(Material $material): void
    {
        $this->materials[$material->getId()] = $material;
    }

    /**
     * Afegeix un usuari al sistema de la biblioteca.
     */
    public function afegirUsuari(Usuari $usuari): void
    {
        $this->usuaris[$usuari->getId()] = $usuari;
    }

    /**
     * Retorna tots els materials registrats.
     */
    public function getMaterials(): array
    {
        return $this->materials;
    }

    /**
     * Retorna tots els usuaris registrats.
     */
    public function getUsuaris(): array
    {
        return $this->usuaris;
    }

    /**
     * Retorna tots els préstecs registrats.
     */
    public function getPrestecs(): array
    {
        return $this->prestecs;
    }

    /**
     * Cerca un material pel seu ID. Llança excepció si no existeix.
     */
    public function cercarMaterialPerId(int $id): Material
    {
        if (!isset($this->materials[$id])) {
            throw new MaterialNoTrobatException("El material amb ID {$id} no s'ha trobat.");
        }
        return $this->materials[$id];
    }

    /**
     * Cerca un usuari pel seu ID. Llança excepció si no existeix.
     */
    public function cercarUsuariPerId(int $id): Usuari
    {
        if (!isset($this->usuaris[$id])) {
            throw new UsuariNoTrobatException("L'usuari amb ID {$id} no s'ha trobat.");
        }
        return $this->usuaris[$id];
    }

    /**
     * Realitza un préstec d'un material a un usuari.
     */
    public function prestarMaterial(int $usuariId, int $materialId, int $diesTermini = 14): Prestec
    {
        $usuari = $this->cercarUsuariPerId($usuariId);
        $material = $this->cercarMaterialPerId($materialId);

        if (!$material->isDisponible()) {
            throw new MaterialNoDisponibleException($materialId, "El material ja està prestat.");
        }

        // Si està reservat, comprovar que el reserva el mateix usuari
        if ($material instanceof Reservable && $material->estaReservat()) {
            if ($material->getUsuariReserva() !== $usuari->getNom()) {
                throw new MaterialNoDisponibleException($materialId, "El material està reservat per a un altre usuari.");
            }
            $material->cancelarReserva();
        }

        if (!$material->prestar()) {
            throw new MaterialNoDisponibleException($materialId, "No s'ha pogut prestar el material.");
        }

        $prestecId = count($this->prestecs) + 1;
        $prestec = new Prestec($prestecId, $usuari, $material, $diesTermini);
        $this->prestecs[$prestecId] = $prestec;

        return $prestec;
    }

    /**
     * Retorna un material a partir de l'ID del préstec.
     */
    public function retornarMaterial(int $prestecId): void
    {
        if (!isset($this->prestecs[$prestecId])) {
            throw new MaterialNoPrestatException("El préstec amb ID {$prestecId} no existeix.");
        }

        $prestec = $this->prestecs[$prestecId];
        if (!$prestec->isActiu()) {
            throw new MaterialNoPrestatException("Aquest préstec ja havia estat retornat.");
        }

        $prestec->retornar();
    }

    /**
     * Reserva un material per a un usuari.
     */
    public function reservarMaterial(int $usuariId, int $materialId): void
    {
        $usuari = $this->cercarUsuariPerId($usuariId);
        $material = $this->cercarMaterialPerId($materialId);

        if (!$material instanceof Reservable) {
            throw new \Exception("Aquest tipus de material no admet reserves.");
        }

        if (!$material->reservar($usuari->getNom())) {
            throw new MaterialNoDisponibleException($materialId, "El material ja té una reserva activa.");
        }
    }

    /**
     * Cerca materials que coincideixin parcialment amb el títol.
     */
    public function cercarMaterialsPerTitol(string $titol): array
    {
        return array_filter($this->materials, function (Material $m) use ($titol) {
            return stripos($m->getTitol(), $titol) !== false;
        });
    }

    /**
     * Cerca materials per autor.
     */
    public function cercarMaterialsPerAutor(string $autor): array
    {
        return array_filter($this->materials, function (Material $m) use ($autor) {
            return stripos($m->getAutor(), $autor) !== false;
        });
    }

    /**
     * Retorna només els materials que estan disponibles.
     */
    public function obtenirMaterialsDisponibles(): array
    {
        return array_filter($this->materials, function (Material $m) {
            return $m->isDisponible();
        });
    }
}
