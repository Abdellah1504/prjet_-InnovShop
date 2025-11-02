<?php

namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
class Commande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 40)]
    private ?string $mode_de_paiement = null;

    #[ORM\Column]
    private ?float $total = null;

    #[ORM\Column(length: 20)]
    private ?string $statut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $date_de_commande = null;

    #[ORM\ManyToOne(inversedBy: 'produits')]
    private ?User $user = null;

    /**
     * @var Collection<int, Produit>
     */
    #[ORM\ManyToMany(targetEntity: Produit::class, inversedBy: 'produits')]
    private Collection $produits;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $adresseLivraison = null;

    /**
     * @var Collection<int, LigneCommande>
     */
    #[ORM\OneToMany(targetEntity: LigneCommande::class, mappedBy: 'commande')]
    private Collection $ligneCommandes;

    public function __construct()
    {
        $this->produits = new ArrayCollection();
        $this->ligneCommandes = new ArrayCollection();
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

    public function getModeDePaiement(): ?string
    {
        return $this->mode_de_paiement;
    }

    public function setModeDePaiement(string $mode_de_paiement): static
    {
        $this->mode_de_paiement = $mode_de_paiement;

        return $this;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function setTotal(float $total): static
    {
        $this->total = $total;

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

    public function getDateDeCommande(): ?\DateTime
    {
        return $this->date_de_commande;
    }

    public function setDateDeCommande(\DateTime $date_de_commande): static
    {
        $this->date_de_commande = $date_de_commande;

        return $this;
    }

    public function getUser(): ?User
{
    return $this->user;
}

public function setUser(?User $user): static
{
    $this->user = $user;
    return $this;
}

    /**
 * @return Collection<int, Produit>
 */
public function getProduits(): Collection
{
    return $this->produits;
}

public function addProduit(Produit $produit): static
{
    if (!$this->produits->contains($produit)) {
        $this->produits->add($produit);
    }

    return $this;
}

public function removeProduit(Produit $produit): static
{
    $this->produits->removeElement($produit);

    return $this;
}

public function getAdresseLivraison(): ?string
{
    return $this->adresseLivraison;
}

public function setAdresseLivraison(string $adresseLivraison): static
{
    $this->adresseLivraison = $adresseLivraison;

    return $this;
}

/**
 * @return Collection<int, LigneCommande>
 */
public function getLigneCommandes(): Collection
{
    return $this->ligneCommandes;
}

public function addLigneCommande(LigneCommande $ligneCommande): static
{
    if (!$this->ligneCommandes->contains($ligneCommande)) {
        $this->ligneCommandes->add($ligneCommande);
        $ligneCommande->setCommande($this);
    }

    return $this;
}

public function removeLigneCommande(LigneCommande $ligneCommande): static
{
    if ($this->ligneCommandes->removeElement($ligneCommande)) {
        // set the owning side to null (unless already changed)
        if ($ligneCommande->getCommande() === $this) {
            $ligneCommande->setCommande(null);
        }
    }

    return $this;
}

}
