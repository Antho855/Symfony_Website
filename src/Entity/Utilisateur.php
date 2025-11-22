<?php

namespace App\Entity;

use App\Repository\UtilisateurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UtilisateurRepository::class)]
class Utilisateur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $mdp = null;

    #[ORM\Column(length: 255)]
    private ?string $role = null;

    #[ORM\Column(type: Types::BLOB)]
    private $photo;

    #[ORM\Column(length: 255)]
    private ?string $bio = null;

    #[ORM\Column(length: 255)]
    private ?string $tel = null;

    #[ORM\Column(length: 255)]
    private ?string $universite = null;

    #[ORM\Column(length: 255)]
    private ?string $niveauEtude = null;

    #[ORM\Column]
    private ?bool $statutVerif = null;

    /**
     * @var Collection<int, Message>
     */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'expediteur')]
    private Collection $messageEnvoi;

    /**
     * @var Collection<int, Message>
     */
    #[ORM\OneToMany(targetEntity: Message::class, mappedBy: 'receveur')]
    private Collection $messageRecu;

    /**
     * @var Collection<int, Reservation>
     */
    #[ORM\OneToMany(targetEntity: Reservation::class, mappedBy: 'utilisateur')]
    private Collection $reservation;

    /**
     * @var Collection<int, Avis>
     */
    #[ORM\OneToMany(targetEntity: Avis::class, mappedBy: 'utilisateur')]
    private Collection $avis;

    #[ORM\ManyToOne(inversedBy: 'habitation')]
    private ?Logement $habitation = null;

    #[ORM\OneToOne(mappedBy: 'proprietaire', cascade: ['persist', 'remove'])]
    private ?Logement $propriete = null;


    public function __construct()
    {
        $this->messageEnvoi = new ArrayCollection();
        $this->messageRecu = new ArrayCollection();
        $this->reservation = new ArrayCollection();
        $this->avis = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getMdp(): ?string
    {
        return $this->mdp;
    }

    public function setMdp(string $mdp): static
    {
        $this->mdp = $mdp;

        return $this;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): static
    {
        $this->role = $role;

        return $this;
    }

    public function getPhoto()
    {
        return $this->photo;
    }

    public function setPhoto($photo): static
    {
        $this->photo = $photo;

        return $this;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(string $bio): static
    {
        $this->bio = $bio;

        return $this;
    }

    public function getTel(): ?string
    {
        return $this->tel;
    }

    public function setTel(string $tel): static
    {
        $this->tel = $tel;

        return $this;
    }

    public function getUniversite(): ?string
    {
        return $this->universite;
    }

    public function setUniversite(string $universite): static
    {
        $this->universite = $universite;

        return $this;
    }

    public function getNiveauEtude(): ?string
    {
        return $this->niveauEtude;
    }

    public function setNiveauEtude(string $niveauEtude): static
    {
        $this->niveauEtude = $niveauEtude;

        return $this;
    }

    public function isStatutVerif(): ?bool
    {
        return $this->statutVerif;
    }

    public function setStatutVerif(bool $statutVerif): static
    {
        $this->statutVerif = $statutVerif;

        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessageEnvoi(): Collection
    {
        return $this->messageEnvoi;
    }

    public function addMessageEnvoi(Message $messageEnvoi): static
    {
        if (!$this->messageEnvoi->contains($messageEnvoi)) {
            $this->messageEnvoi->add($messageEnvoi);
            $messageEnvoi->setExpediteur($this);
        }

        return $this;
    }

    public function removeMessageEnvoi(Message $messageEnvoi): static
    {
        if ($this->messageEnvoi->removeElement($messageEnvoi)) {
            // set the owning side to null (unless already changed)
            if ($messageEnvoi->getExpediteur() === $this) {
                $messageEnvoi->setExpediteur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Message>
     */
    public function getMessageRecu(): Collection
    {
        return $this->messageRecu;
    }

    public function addMessageRecu(Message $messageRecu): static
    {
        if (!$this->messageRecu->contains($messageRecu)) {
            $this->messageRecu->add($messageRecu);
            $messageRecu->setReceveur($this);
        }

        return $this;
    }

    public function removeMessageRecu(Message $messageRecu): static
    {
        if ($this->messageRecu->removeElement($messageRecu)) {
            // set the owning side to null (unless already changed)
            if ($messageRecu->getReceveur() === $this) {
                $messageRecu->setReceveur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Reservation>
     */
    public function getReservation(): Collection
    {
        return $this->reservation;
    }

    public function addReservation(Reservation $reservation): static
    {
        if (!$this->reservation->contains($reservation)) {
            $this->reservation->add($reservation);
            $reservation->setUtilisateur($this);
        }

        return $this;
    }

    public function removeReservation(Reservation $reservation): static
    {
        if ($this->reservation->removeElement($reservation)) {
            // set the owning side to null (unless already changed)
            if ($reservation->getUtilisateur() === $this) {
                $reservation->setUtilisateur(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Avis>
     */
    public function getAvis(): Collection
    {
        return $this->avis;
    }

    public function addAvi(Avis $avi): static
    {
        if (!$this->avis->contains($avi)) {
            $this->avis->add($avi);
            $avi->setUtilisateur($this);
        }

        return $this;
    }

    public function removeAvi(Avis $avi): static
    {
        if ($this->avis->removeElement($avi)) {
            // set the owning side to null (unless already changed)
            if ($avi->getUtilisateur() === $this) {
                $avi->setUtilisateur(null);
            }
        }

        return $this;
    }

    public function getHabitation(): ?Logement
    {
        return $this->habitation;
    }

    public function setHabitation(?Logement $habitation): static
    {
        $this->habitation = $habitation;

        return $this;
    }

    public function getPropriete(): ?Logement
    {
        return $this->propriete;
    }

    public function setPropriete(?Logement $propriete): static
    {
        // unset the owning side of the relation if necessary
        if ($propriete === null && $this->propriete !== null) {
            $this->propriete->setProprietaire(null);
        }

        // set the owning side of the relation if necessary
        if ($propriete !== null && $propriete->getProprietaire() !== $this) {
            $propriete->setProprietaire($this);
        }

        $this->propriete = $propriete;

        return $this;
    }
}
