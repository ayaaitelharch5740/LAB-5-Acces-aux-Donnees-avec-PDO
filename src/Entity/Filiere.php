<?php
declare(strict_types=1);

namespace App\Entity;

class Filiere
{
    private $identifier; 
    private $codeValue;  
    private $label;      

    public function __construct(?int $identifier, string $codeValue, string $label)
    {
        $this->identifier = $identifier;
        $this->setCode($codeValue);
        $this->setLibelle($label);
    }

    public function getId(): ?int
    {
        return $this->identifier;
    }

    public function setId(?int $identifier): void
    {
        $this->identifier = $identifier;
    }

    public function getCode(): string
    {
        return $this->codeValue;
    }

    public function setCode(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new \InvalidArgumentException('code requis');
        }

        $this->codeValue = $value;
    }

    public function getLibelle(): string
    {
        return $this->label;
    }

    public function setLibelle(string $value): void
    {
        $value = trim($value);

        if ($value === '') {
            throw new \InvalidArgumentException('libellé requis');
        }

        $this->label = $value;
    }
}