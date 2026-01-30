<?php

namespace App\Entity;

use App\Repository\StarshipDroidRepository;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation\Timestampable;

#[ORM\Entity(repositoryClass: StarshipDroidRepository::class)]
class StarshipDroid
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'starshipDroids', cascade: ['persist'])]
    private ?Starship $starship = null;

    #[ORM\ManyToOne(inversedBy: 'starshipDroids', cascade: ['persist'])]
    private ?Droid $droid = null;

    #[ORM\Column]
    #[Timestampable(on: 'create')]
    private ?\DateTimeImmutable $assignedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStarship(): ?Starship
    {
        return $this->starship;
    }

    public function setStarship(?Starship $starship): static
    {
        $this->starship = $starship;

        return $this;
    }

    public function getDroid(): ?Droid
    {
        return $this->droid;
    }

    public function setDroid(?Droid $droid): static
    {
        $this->droid = $droid;

        return $this;
    }

    public function getAssignedAt(): ?\DateTimeImmutable
    {
        return $this->assignedAt;
    }

    public function setAssignedAt(\DateTimeImmutable $assignedAt): static
    {
        $this->assignedAt = $assignedAt;

        return $this;
    }
}
