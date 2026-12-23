<?php

namespace App\Entity;

use App\Repository\ApplesRepository;
use DateTime;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ApplesRepository::class)]
class Apples
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 10)]
    private ?string $color = null;

    #[ORM\Column]
    private ?\DateTime $grow_up = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $fall = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 2, scale: 2, nullable: true)]
    private ?string $eat_percent = null;
   

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getColor(): ?string
    {
        return $this->color;
    }

    public function setColor(string $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getGrowUp(): ?\DateTime
    {
        return $this->grow_up;
    }

    public function setGrowUp(\DateTime $grow_up): static
    {
        $this->grow_up = $grow_up;

        return $this;
    }

    public function getFall(): ?\DateTime
    {
        return $this->fall;
    }

    public function setFall(?\DateTime $fall): static
    {
        $this->fall = $fall;

        return $this;
    }

    public function getEatPercent(): ?string
    {
        return $this->eat_percent;
    }

    public function setEatPercent(?string $eat_percent): static
    {
        $this->eat_percent = $eat_percent;

        return $this;
    }
}
