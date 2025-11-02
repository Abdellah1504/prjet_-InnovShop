<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Repository\ProduitRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

class PanierController extends AbstractController
{
       #[Route('/panier', name: 'panier')]
    public function index(Request $request, ProduitRepository $produitRepository)
{
    // Récupère le panier depuis la session
    $panier = $request->getSession()->get('panier', []);

    // Tableau associatif : id_produit => entité Produit
    $produitsMap = [];
    foreach (array_keys($panier) as $idProduit) {
        $produit = $produitRepository->find($idProduit);
        if ($produit) {
            $produitsMap[$idProduit] = $produit;
        }
    }


        return $this->render('panier/index.html.twig', [
            'panier' => $panier,
        'produitsMap' => $produitsMap,
        ]);
    }

    /**
     * @Route("/panier/ajouter/{id}", name="ajouter_panier", methods={"POST"})
     * Ajoute un produit au panier via son ID
     */
    public function ajouter(Request $request, Produit $produit, CsrfTokenManagerInterface $csrfTokenManager): RedirectResponse
    {
        // Récupère le token CSRF envoyé depuis le formulaire
        $token = $request->request->get('_token');

        // Vérifie que le token est valide pour ce produit
        if (!$csrfTokenManager->isTokenValid(new CsrfToken('panier' . $produit->getId(), $token))) {
            throw $this->createAccessDeniedException('Invalid CSRF token');
        }

        // Récupère le panier depuis la session (ou crée un tableau vide si pas encore présent)
        $panier = $request->getSession()->get('panier', []);

        // Ajoute le produit au panier ou incrémente la quantité si déjà présent
        $idProduit = $produit->getId();
        if (!isset($panier[$idProduit])) {
            $panier[$idProduit] = 1;
        } else {
            $panier[$idProduit]++;
        }

        // Sauvegarde le panier mis à jour en session
        $request->getSession()->set('panier', $panier);

        // Message flash pour informer l'utilisateur
        $this->addFlash('success', $produit->getNomProduit() . ' a été ajouté au panier !');

        // Redirige vers la page catalogue ou panier
        return $this->redirectToRoute('catalogue');
    }


    // Route pour supprimer un produit du panier
    #[Route('/panier/supprimer/{id}', name: 'supprimer_produit_panier')]
     public function supprimer(Request $request, int $id): RedirectResponse
    {
        $panier = $request->getSession()->get('panier', []);

        // Supprime le produit si présent
        if (isset($panier[$id])) {
            unset($panier[$id]);
        }

        // Sauvegarde le panier modifié
        $request->getSession()->set('panier', $panier);

         $this->addFlash('success', 'Produit supprimé du panier.');

        // Redirige vers la page panier
        return $this->redirectToRoute('panier');
    }

    // Route pour vider complètement le panier
    #[Route('/panier/vider', name: 'vider_panier')]
    public function vider(Request $request): RedirectResponse
    {
        // Supprime le panier de la session
        $request->getSession()->remove('panier');

         $this->addFlash('success', 'Le panier a été vidé.');

        // Redirige vers la page panier
        return $this->redirectToRoute('panier');
    }
}
