<?php
declare(strict_types=1);

namespace App\Entity;

class Etudiant
{
    private $identifier;
    private $cneValue;
    private $lastName;
    private $firstName;
    private $emailAddress;
    private $filiereRef;

    public function __construct(
        ?int $identifier,
        string $cneValue,
        string $lastName,
        string $firstName,
        string $emailAddress,
        int $filiereRef
    ) {
        $this->identifier = $identifier;

        $this->setCne($cneValue);
        $this->setNom($lastName);
        $this->setPrenom($firstName);
        $this->setEmail($emailAddress);
        $this->setFiliereId($filiereRef);
    }

    public function getId(): ?int
    {
        return $this->identifier;
    }

    public function setId(?int $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getCne(): string
    {
        return $this->cneValue;
    }

    public function setCne(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new \InvalidArgumentException('cne requis');
        }

        $this->cneValue = $value;
    }

    public function getNom(): string
    {
        return $this->lastName;
    }

    public function setNom(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new \InvalidArgumentException('nom requis');
        }

        $this->lastName = $value;
    }

    public function getPrenom(): string
    {
        return $this->firstName;
    }

    public function setPrenom(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new \InvalidArgumentException('prenom requis');
        }

        $this->firstName = $value;
    }

    public function getEmail(): string
    {
        return $this->emailAddress;
    }

    public function setEmail(string $value): void
    {
        $value = trim($value);

        if ($value === '' || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            throw new \InvalidArgumentException('email invalide');
        }

        $this->emailAddress = $value;
    }

    public function getFiliereId(): int
    {
        return $this->filiereRef;
    }

    public function setFiliereId(int $value): void
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException('filiere_id > 0 requis');
        }

        $this->filiereRef = $value;
    }
}