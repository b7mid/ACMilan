<?php

namespace App\Entity;

use App\Repository\TeamRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TeamRepository::class)]
class Team
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nomEquipe = null;

    #[ORM\Column(length: 500)]
    private ?string $logo = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(length: 120)]
    private ?string $pays = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $stade = null;

    /**
     * @var Collection<int, Joueur>
     */
    #[ORM\OneToMany(targetEntity: Joueur::class, mappedBy: 'team', orphanRemoval: true)]
    private Collection $joueurs;

    public function __construct()
    {
        $this->joueurs = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getNomEquipe(): ?string { return $this->nomEquipe; }
    public function setNomEquipe(string $nomEquipe): static { $this->nomEquipe = $nomEquipe; return $this; }
    public function getLogo(): ?string { return $this->logo; }
    public function setLogo(string $logo): static { $this->logo = $logo; return $this; }
    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }
    public function getPays(): ?string { return $this->pays; }
    public function setPays(string $pays): static { $this->pays = $pays; return $this; }
    public function getStade(): ?string { return $this->stade; }
    public function setStade(?string $stade): static { $this->stade = $stade; return $this; }

    /** @return Collection<int, Joueur> */
    public function getJoueurs(): Collection { return $this->joueurs; }

    public function addJoueur(Joueur $joueur): static
    {
        if (!$this->joueurs->contains($joueur)) {
            $this->joueurs->add($joueur);
            $joueur->setTeam($this);
        }
        return $this;
    }

    public function removeJoueur(Joueur $joueur): static
    {
        if ($this->joueurs->removeElement($joueur) && $joueur->getTeam() === $this) {
            $joueur->setTeam(null);
        }
        return $this;
    }
}
