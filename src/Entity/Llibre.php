<?php

namespace App\Entity;

use App\Repository\LlibreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;





#[ORM\Entity(repositoryClass: LlibreRepository::class)]
class Llibre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'El títol és obligatori')]
    private ?string $titol = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: "L'autor és obligatori")]
    private ?string $autor = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    #[Assert\Positive(message: 'Les pàgines han de ser un número positiu')]
    private ?int $pagines = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $descripcio = null;

    #[ORM\Column]
    private ?bool $llegit = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $dataAcabament = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitol(): ?string
    {
        return $this->titol;
    }

    public function setTitol(string $titol): static
    {
        $this->titol = $titol;

        return $this;
    }

    public function getAutor(): ?string
    {
        return $this->autor;
    }

    public function setAutor(string $autor): static
    {
        $this->autor = $autor;

        return $this;
    }

    public function getPagines(): ?int
    {
        return $this->pagines;
    }

    public function setPagines(int $pagines): static
    {
        $this->pagines = $pagines;

        return $this;
    }

    public function getDescripcio(): ?string
    {
        return $this->descripcio;
    }

    public function setDescripcio(?string $descripcio): static
    {
        $this->descripcio = $descripcio;

        return $this;
    }

    public function isLlegit(): ?bool
    {
        return $this->llegit;
    }

    public function setLlegit(bool $llegit): static
    {
        $this->llegit = $llegit;

        return $this;
    }

    public function getDataAcabament(): ?\DateTime
    {
        return $this->dataAcabament;
    }

    public function setDataAcabament(?\DateTime $dataAcabament): static
    {
        $this->dataAcabament = $dataAcabament;

        return $this;
    }
}
