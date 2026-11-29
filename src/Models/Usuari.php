<?php
namespace App\Models;

use App\Exceptions\EmailInvalidException;
use DateTime;
use LogicException;

/**
 * Classe Usuari que gestiona les dades dels usuaris, préstecs i notificacions.
 */
class Usuari
{
    private DateTime $dataRegistre;
    private array $materialsPrestats = [];
    private array $notificacions = [];

    public function __construct(
        private int $id,
        private string $nom,
        private string $email
    ) {
        $this->validarEmail($email);
        $this->dataRegistre = new DateTime();
    }

    private function validarEmail(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new EmailInvalidException("L'email '$email' no té un format vàlid");
        }
        return true;
    }

    public function __get(string $propietat): mixed
    {
        return match ($propietat) {
            'id' => $this->id,
            'nom' => $this->nom,
            'email' => $this->email,
            'dataRegistre' => $this->dataRegistre,
            default => null,
        };
    }

    public function __set(string $propietat, mixed $valor): void
    {
        if ($propietat === 'email') {
            $this->validarEmail($valor);
            $this->email = $valor;
        } else {
            throw new LogicException("No està permès modificar la propietat '$propietat'");
        }
    }

    public function __sleep(): array
    {
        // Serialitza totes les propietats excepte $notificacions
        return ['id', 'nom', 'email', 'dataRegistre', 'materialsPrestats'];
    }

    public function __wakeup(): void
    {
        // Reinicialitza $notificacions com a array buit
        $this->notificacions = [];
    }

    public function __toString(): string
    {
        $numPrestecs = count($this->materialsPrestats);
        return "{$this->nom} <{$this->email}> - {$numPrestecs} préstecs";
    }

    public function afegirPrestec(Material $material): void
    {
        $this->materialsPrestats[$material->getId()] = $material;
    }

    public function eliminarPrestec(int $materialId): void
    {
        unset($this->materialsPrestats[$materialId]);
    }

    public function getMaterialsPrestats(): array
    {
        return $this->materialsPrestats;
    }

    public function getNumeroMaterialsPrestats(): int
    {
        return count($this->materialsPrestats);
    }

    public function afegirNotificacio(string $missatge): void
    {
        $this->notificacions[] = $missatge;
    }

    public function obtenirNotificacions(): array
    {
        $notifs = $this->notificacions;
        $this->notificacions = [];
        return $notifs;
    }
}
