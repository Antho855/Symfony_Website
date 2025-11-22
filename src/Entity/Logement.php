<?php

namespace App\Entity;

use App\Repository\LogementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LogementRepository::class)]
class Logement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateCreation = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(length: 255)]
    private ?string $description = null;

    #[ORM\Column]
    private ?float $prix = null;

    #[ORM\Column(length: 255)]
    private ?string $statut = null;

    #[ORM\Column(length: 255)]
    private ?string $type = null;

    #[ORM\Column]
    private ?float $surface = null;

    #[ORM\Column]
    private ?int $nbChambres = null;

    #[ORM\Column]
    private ?int $nbSalles = null;

    #[ORM\Column(length: 255)]
    private ?string $adresse = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column(length: 255)]
    private ?string $CP = null;

    /**
     * @var Collection<int, PhotoLogement>
     */
    #[ORM\OneToMany(targetEntity: PhotoLogement::class, mappedBy: 'logement')]
    private Collection $photoLogement;

    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'logement')]
    private Collection $reservations;

    /**
     * @var Collection<int, Utilisateur>
     */
    #[ORM\OneToMany(targetEntity: Utilisateur::class, mappedBy: 'habitation')]
    private Collection $habitation;

    #[ORM\OneToOne(inversedBy: 'propriete', cascade: ['persist', 'remove'])]
    private ?Utilisateur $proprietaire = null;

    public function __construct()
    {
        $this->photoLogement = new ArrayCollection();
        $this->reservations = new ArrayCollection();
        $this->habitation = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateCreation(): ?\DateTime
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTime $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPrix(): ?float
    {
        return $this->prix;
    }

    public function setPrix(float $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getSurface(): ?float
    {
        return $this->surface;
    }

    public function setSurface(float $surface): static
    {
        $this->surface = $surface;

        return $this;
    }

    public function getNbChambres(): ?int
    {
        return $this->nbChambres;
    }

    public function setNbChambres(int $nbChambres): static
    {
        $this->nbChambres = $nbChambres;

        return $this;
    }

    public function getNbSalles(): ?int
    {
        return $this->nbSalles;
    }

    public function setNbSalles(int $nbSalles): static
    {
        $this->nbSalles = $nbSalles;

        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getCP(): ?string
    {
        return $this->CP;
    }

    public function setCP(string $CP): static
    {
        $this->CP = $CP;

        return $this;
    }

    /**
     * @return Collection<int, PhotoLogement>
     */
    public function getPhotoLogement(): Collection
    {
        return $this->photoLogement;
    }

    public function addPhotoLogement(PhotoLogement $photoLogement): static
    {
        if (!$this->photoLogement->contains($photoLogement)) {
            $this->photoLogement->add($photoLogement);
            $photoLogement->setLogement($this);
        }

        return $this;
    }

    public function removePhotoLogement(PhotoLogement $photoLogement): static
    {
        if ($this->photoLogement->removeElement($photoLogement)) {
            // set the owning side to null (unless already changed)
            if ($photoLogement->getLogement() === $this) {
                $photoLogement->setLogement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservations(): Collection
    {
        return $this->reservations;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservations->contains($reservation)) {
            $this->reservations->add($reservation);
            $reservation->setLogement($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservations->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getLogement() === $this) {
                $reservation->setLogement(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Utilisateur>
     */
    public function getHabitation(): Collection
    {
        return $this->habitation;
    }

    public function addHabitation(Utilisateur $habitation): static
    {
        if (!$this->habitation->contains($habitation)) {
            $this->habitation->add($habitation);
            $habitation->setHabitation($this);
        }

        return $this;
    }

    public function removeHabitation(Utilisateur $habitation): static
    {
        if ($this->habitation->removeElement($habitation)) {
            // set the owning side to null (unless already changed)
            if ($habitation->getHabitation() === $this) {
                $habitation->setHabitation(null);
            }
        }

        return $this;
    }

    public function getProprietaire(): ?Utilisateur
    {
        return $this->proprietaire;
    }

    public function setProprietaire(?Utilisateur $proprietaire): static
    {
        $this->proprietaire = $proprietaire;

        return $this;
    }
}
