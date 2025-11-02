<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
/*class User*/
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40)]
    private ?string $nom = null;

    #[ORM\Column(length: 40)]
    private ?string $prenom = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 20)]
    private array $rôle = []; // tableau de rôles

    #[ORM\Column(length: 250)]
    private ?string $mot_de_passe = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    /**
     * @var Collection<int, Panier>
     */
    #[ORM\OneToMany(targetEntity: Panier::class, mappedBy: 'panier')]
    private Collection $paniers;

    /**
     * @var Collection<int, Commande>
     */
    #[ORM\OneToMany(targetEntity: Commande::class, mappedBy: 'commande')]
    private Collection $commandes;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Adresse = null;

    public function __construct()
    {
        $this->paniers = new ArrayCollection();
        $this->commandes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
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

    public function getUserIdentifier(): string
{
    return (string) $this->email;
}

public function getRoles(): array
{
    $roles = $this->rôle;
    // garantit qu'au moins ROLE_USER est présent
    $roles[] = 'ROLE_USER';
    return array_unique($roles);
}

public function setRôle(array $rôle): static
{
    $this->rôle = $rôle;
    return $this;
    }

    /*public function getMotDePasse(): ?string*/
    public function getPassword(): ?string
    {
        return $this->mot_de_passe;
    }

    public function setMotDePasse(string $mot_de_passe): static
    {
        $this->mot_de_passe = $mot_de_passe;

        return $this;
    }
    public function eraseCredentials(): void
    {
        // $this->plainPassword = null;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    /**
 * @return Collection<int, Panier>
 */
public function getPaniers(): Collection
{
    return $this->paniers;
}

public function addPanier(Panier $panier): static
{
    if (!$this->paniers->contains($panier)) {
        $this->paniers->add($panier);
        $panier->setUser($this); // ✅ correction
    }

    return $this;
}

public function removePanier(Panier $panier): static
{
    if ($this->paniers->removeElement($panier)) {
        if ($panier->getUser() === $this) { // ✅ correction
            $panier->setUser(null); // ✅ correction
        }
    }

    return $this;
}


    /**
 * @return Collection<int, Commande>
 */
public function getCommandes(): Collection
{
    return $this->commandes;
}

public function addCommande(Commande $commande): static
{
    if (!$this->commandes->contains($commande)) {
        $this->commandes->add($commande);
        $commande->setUser($this); // ✅ correction
    }

    return $this;
}

public function removeCommande(Commande $commande): static
{
    if ($this->commandes->removeElement($commande)) {
        if ($commande->getUser() === $this) { // ✅ correction
            $commande->setUser(null); // ✅ correction
        }
    }

    return $this;
}

    public function getAdresse(): ?string
    {
        return $this->Adresse;
    }

    public function setAdresse(string $Adresse): static
    {
        $this->Adresse = $Adresse;

        return $this;
    }
}
