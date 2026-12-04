<?php

namespace App\Entity;

use App\Repository\JoueurRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JoueurRepository::class)]
class Joueur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomJoueur = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 2)]
    private ?string $salaire = null;

    #[ORM\Column(length: 100)]
    private ?string $poste = null;

    #[ORM\Column(length: 100)]
    private ?string $nationalite = null;

    #[ORM\Column(nullable: true)]
    private ?int $numeroMaillot = null;

    #[ORM\ManyToOne(inversedBy: 'joueurs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Team $team = null;

    public function getId(): ?int { return $this->id; }
    public function getNomJoueur(): ?string { return $this->nomJoueur; }
    public function setNomJoueur(string $nomJoueur): static { $this->nomJoueur = $nomJoueur; return $this; }
    public function getSalaire(): ?string { return $this->salaire; }
    public function setSalaire(string $salaire): static { $this->salaire = $salaire; return $this; }
    public function getPoste(): ?string { return $this->poste; }
    public function setPoste(string $poste): static { $this->poste = $poste; return $this; }
    public function getNationalite(): ?string { return $this->nationalite; }
    public function setNationalite(string $nationalite): static { $this->nationalite = $nationalite; return $this; }
    public function getNumeroMaillot(): ?int { return $this->numeroMaillot; }
    public function setNumeroMaillot(?int $numeroMaillot): static { $this->numeroMaillot = $numeroMaillot; return $this; }
    public function getTeam(): ?Team { return $this->team; }
    public function setTeam(?Team $team): static { $this->team = $team; return $this; }
}
