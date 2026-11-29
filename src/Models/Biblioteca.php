<?php
namespace App\Models;

use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Interfaces\Reservable;
use BadMethodCallException;
use DateTime;

/**
 * Classe principal Biblioteca que gestiona materials, usuaris, préstecs i reserves.
 */
class Biblioteca
{
    private array $materials = [];
    private array $usuaris = [];
    private array $prestecs = [];

    public function __construct(private string $nom) {}

    public function getNom(): string
    {
        return $this->nom;
    }

    public function afegirMaterial(Material $material): void
    {
        $this->materials[$material->getId()] = $material;
    }

    public function eliminarMaterial(int $id): bool
    {
        if (isset($this->materials[$id])) {
            unset($this->materials[$id]);
            return true;
        }
        return false;
    }

    public function cercarPerId(int $id): ?Material
    {
        return $this->materials[$id] ?? null;
    }

    public function cercarPerTitol(string $titol): array
    {
        return array_filter($this->materials, fn($m) => str_contains(strtolower($m->getTitol()), strtolower($titol)));
    }

    public function cercarPerAutor(string $autor): array
    {
        return array_filter($this->materials, fn($m) => str_contains(strtolower($m->getAutor()), strtolower($autor)));
    }

    public function llistarDisponibles(): array
    {
        return array_filter($this->materials, fn($m) => $m->isDisponible());
    }

    public function llistarPrestats(): array
    {
        return array_filter($this->materials, fn($m) => !$m->isDisponible());
    }

    public function llistarPerTipus(string $tipus): array
    {
        return array_filter($this->materials, fn($m) => strtolower($m->getTipus()) === strtolower($tipus));
    }

    public function llistarPrestecsActius(): array
    {
        return array_filter($this->prestecs, fn($p) => $p->estaActiu());
    }

    public function llistarReserves(): array
    {
        return array_filter($this->materials, fn($m) => $m instanceof Reservable && $m->estaReservat());
    }

    public function llistarPrestecsUsuari(int $usuariId): array
    {
        return array_filter($this->prestecs, fn($p) => $p->getUsuari()->__get('id') === $usuariId);
    }

    public function afegirUsuari(Usuari $usuari): void
    {
        $this->usuaris[$usuari->__get('id')] = $usuari;
    }

    public function cercarUsuari(int|string $identificador): ?Usuari
    {
        if (is_int($identificador)) {
            return $this->usuaris[$identificador] ?? null;
        }
        foreach ($this->usuaris as $usuari) {
            if (strcasecmp($usuari->__get('nom'), $identificador) === 0) {
                return $usuari;
            }
        }
        return null;
    }

    public function prestarMaterial(int $materialId, int $usuariId, ?DateTime $dataPrestec = null): Prestec
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID $materialId");
        }

        $usuari = $this->cercarUsuari($usuariId);
        if ($usuari === null) {
            throw new UsuariNoTrobatException("No existeix cap usuari amb ID $usuariId");
        }

        if (!$material->isDisponible()) {
            // Comprovar si està reservat pel mateix usuari
            if ($material instanceof Reservable && $material->estaReservat() && $material->getUsuariReserva() === $usuari->__get('nom')) {
                $material->cancelarReserva();
            } else {
                throw new MaterialNoDisponibleException($materialId, "El material ja està prestat o reservat per un altre usuari");
            }
        }

        $material->prestar();
        $prestec = new Prestec($material, $usuari, 14, $dataPrestec);
        $this->prestecs[] = $prestec;
        $usuari->afegirPrestec($material);

        return $prestec;
    }

    public function retornarMaterial(int $materialId): float
    {
        $prestecActiu = null;
        foreach ($this->prestecs as $prestec) {
            if ($prestec->getMaterial()->getId() === $materialId && $prestec->estaActiu()) {
                $prestecActiu = $prestec;
                break;
            }
        }

        if ($prestecActiu === null) {
            throw new MaterialNoPrestatException("El material amb ID $materialId no estava prestat");
        }

        $multa = $prestecActiu->calcularMulta();
        $prestecActiu->retornar();

        return $multa;
    }

    public function reservarMaterial(int $materialId, int $usuariId): bool
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID $materialId");
        }

        $usuari = $this->cercarUsuari($usuariId);
        if ($usuari === null) {
            throw new UsuariNoTrobatException("No existeix cap usuari amb ID $usuariId");
        }

        if (!$material instanceof Reservable) {
            throw new MaterialNoDisponibleException($materialId, "Les revistes no es poden reservar");
        }

        return $material->reservar($usuari->__get('nom'));
    }

    public function __call(string $method, array $args): mixed
    {
        if (str_starts_with($method, 'get') && strlen($method) > 3) {
            $target = substr($method, 3);
            return match ($target) {
                'Llibres' => $this->llistarPerTipus('Llibre'),
                'Revistes' => $this->llistarPerTipus('Revista'),
                'DVDs' => $this->llistarPerTipus('DVD'),
                'Materials' => $this->materials,
                'Usuaris' => $this->usuaris,
                'Nom' => $this->nom,
                default => throw new BadMethodCallException("Mètode inexistent: $method"),
            };
        }
        throw new BadMethodCallException("Mètode inexistent: $method");
    }

    public function obtenirEstadistiques(): array
    {
        $total = count($this->materials);
        $disponibles = count($this->llistarDisponibles());
        $prestats = count($this->llistarPrestats());
        $reservats = count($this->llistarReserves());

        $perTipus = [
            'Llibre' => count($this->llistarPerTipus('Llibre')),
            'Revista' => count($this->llistarPerTipus('Revista')),
            'DVD' => count($this->llistarPerTipus('DVD')),
        ];

        $multesPendents = 0.0;
        foreach ($this->prestecs as $prestec) {
            if ($prestec->estaActiu()) {
                $multesPendents += $prestec->calcularMulta();
            }
        }

        return [
            'total' => $total,
            'disponibles' => $disponibles,
            'prestats' => $prestats,
            'reservats' => $reservats,
            'perTipus' => $perTipus,
            'multesPendents' => $multesPendents
        ];
    }
}
