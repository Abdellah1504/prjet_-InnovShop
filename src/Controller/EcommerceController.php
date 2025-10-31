<?php

namespace App\Controller;
use App\Entity\Produit;
use App\Entity\Panier;
use App\Entity\PanierProduit;
use App\Repository\ProduitRepository;
use App\Repository\PanierRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class EcommerceController extends AbstractController
{
     // --- PAGE CATALOGUE ---
    #[Route('/catalogue', name: 'catalogue')]
    public function index(ProduitRepository $produitRepository): Response
    {
        // NOTE : la variable commence par une minuscule (convention + injection)
        $produits = $produitRepository->findAll();

        return $this->render('ecommerce/catalogue.html.twig', [
            'produits' => $produits,
        ]);
    }
    // --- AJOUTER UN PRODUIT AU PANIER ---
    #[Route('/panier/ajouter/{id}', name: 'ajouter_panier')]
public function ajouterAuPanier(Produit $produit, Request $request): Response
{
    $session = $request->getSession();

    // On récupère le panier existant ou on le crée
    $panier = $session->get('panier', []);

    $id = $produit->getId();

    // Si le produit existe déjà dans le panier, on augmente la quantité
    if (isset($panier[$id])) {
        $panier[$id]++;
    } else {
        $panier[$id] = 1;
    }

    // On sauvegarde le panier dans la session
    $session->set('panier', $panier);

    // Message de confirmation
    $this->addFlash('success', $produit->getNomProduit() . ' a été ajouté au panier !');

    return $this->redirectToRoute('catalogue');
}
#[Route('/panier', name: 'panier')]
public function afficherPanier(Request $request, ProduitRepository $produitRepository): Response
{
    $session = $request->getSession();
    $panier = $session->get('panier', []);

    $produits = [];
    $total = 0;

    foreach ($panier as $id => $quantite) {
        $produit = $produitRepository->find($id);
        if ($produit) {
            $produits[] = [
                'produit' => $produit,
                'quantite' => $quantite,
                'total' => $produit->getPrix() * $quantite,
            ];
            $total += $produit->getPrix() * $quantite;
        }
    }

    return $this->render('ecommerce/panier.html.twig', [
        'produits' => $produits,
        'total' => $total,
    ]);
}
 // --- SUPPRIMER  UN PRODUIT AU PANIER ---
#[Route('/panier/supprimer/{id}', name: 'supprimer_produit_panier')]
public function supprimerProduitPanier(int $id, Request $request): Response
{
    $session = $request->getSession();
    $panier = $session->get('panier', []);

    if (isset($panier[$id])) {
        unset($panier[$id]);
        $session->set('panier', $panier);
        $this->addFlash('info', 'Le produit a été retiré du panier.');
    }

    return $this->redirectToRoute('panier');
}


#[Route('/panier/vider', name: 'vider_panier')]
public function viderPanier(SessionInterface $session): Response
{
    $session->remove('panier');
    $this->addFlash('warning', 'Votre panier a été vidé.');

    return $this->redirectToRoute('panier');
}


    // --- PAGE PANIER ---
    #[Route('/panier', name: 'panier')]
    public function panier(PanierRepository $panierRepository): Response
    {
        $user = $this->getUser();

        if (!$user) {
            $this->addFlash('warning', 'Veuillez vous connecter pour voir votre panier.');
            return $this->redirectToRoute('app_login');
        }

        $panier = $panierRepository->findOneBy(['user' => $user]);

        if (!$panier || count($panier->getPanierProduits()) === 0) {
            return $this->render('ecommerce/panier.html.twig', [
                'produits' => [],
                'total' => 0,
            ]);
        }

        // Calcul du total
        $total = 0;
        foreach ($panier->getPanierProduits() as $item) {
            $total += $item->getProduit()->getPrix() * $item->getQuantite();
        }

        return $this->render('ecommerce/panier.html.twig', [
            'produits' => $panier->getPanierProduits(),
            'total' => $total,
        ]);
    }
}

