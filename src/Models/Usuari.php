<?php
namespace App\Models;

use App\Exceptions\EmailInvalidException;

/**
 * Classe Usuari que representa un usuari de la biblioteca.
 */
class Usuari
{
    private string $email;

    /**
     * Constructor de Usuari amb propietats promocionades i validació de correu.
     */
    public function __construct(
        private int $id,
        private string $nom,
        string $email
    ) {
        $this->setEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Estableix i valida el correu electrònic llançant una excepció si no és vàlid.
     */
    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new EmailInvalidException("El correu electrònic '{$email}' no té un format vàlid.");
        }
        $this->email = $email;
    }

    /**
     * Representació en text de l'usuari.
     */
    public function __toString(): string
    {
        return "Usuari #{$this->id} - {$this->nom} ({$this->email})";
    }
}
