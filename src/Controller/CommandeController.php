<?php

namespace App\Controller;

use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/commande')]
class CommandeController extends AbstractController
{
    #[Route('/verifier', name: 'commande_verifier')]
    public function verifierPanier(Request $request, ProduitRepository $produitRepository): Response
    {
        $panier = $request->getSession()->get('panier', []);
        $produits = $produitRepository->findBy(['id' => array_keys($panier)]);

        return $this->render('commande/verifier.html.twig', [
            'produits' => $produits,
            'panier' => $panier,
        ]);
    }

     #[IsGranted('ROLE_USER')]     
    #[Route('/livraison', name: 'commande_livraison')]
    public function livraison(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $adresse = $request->request->get('adresse');
            $request->getSession()->set('adresse_livraison', $adresse);
            return $this->redirectToRoute('commande_confirmation');
        }

        return $this->render('commande/livraison.html.twig');
    }

    /*  appelée que par un utilisateur connecté ayant le rôle ROLE_USER.*/
      #[IsGranted('ROLE_USER')]     
    #[Route('/confirmation', name: 'commande_confirmation')] /* l’URL correspondante est :/commande/confirmation*/ 
    public function confirmation(
        Request $request,
        ProduitRepository $produitRepository,
        EntityManagerInterface $em,
        MailerInterface $mailer
    ): Response {
        /*Récupèrer le panier et l’adresse de livraison depuis la session*/
        $panier = $request->getSession()->get('panier', []);
        $adresse = $request->getSession()->get('adresse_livraison', '');
        /** @var \App\Entity\User $user */
        /*  Récupèrer l’utilisateur actuellement connecté  */
        $user = $this->getUser();
            if (!$user instanceof \App\Entity\User) {
                  throw $this->createAccessDeniedException('Utilisateur non autorisé.');
            }
            $email = $user->getEmail();


        if (empty($panier) || !$adresse) {
            return $this->redirectToRoute('commande_verifier');
        }

        $commande = new Commande();
        $commande->setUser($user);
        $commande->setDateDeCommande(new \DateTime());
        $commande->setStatut('En attente');

        $total = 0;
        foreach ($panier as $id => $qte) {
            $produit = $produitRepository->find($id);
            if ($produit) {
                $ligne = new LigneCommande();
                $ligne->setProduit($produit);
                $ligne->setQuantite($qte);
                $ligne->setPrixUnitaire($produit->getPrix());
                $commande->addLigneCommande($ligne);
                $em->persist($ligne);
                $total += $produit->getPrix() * $qte;
            }
        }

        $commande->setAdresseLivraison($adresse);
        $commande->setTotal($total);
        $em->persist($commande);
        // Exemple : récupération depuis un formulaire
               $modePaiement = $request->request->get('mode_de_paiement', 'non défini'); 
// ou depuis la session si tu l'as stocké
            $commande->setModeDePaiement($modePaiement);

        $em->flush();

        $request->getSession()->remove('panier');

        $email = (new Email())
            ->from('no-reply@tonsite.com')
            ->to($user->getEmail())
            ->subject('Confirmation de votre commande')
            ->html($this->renderView('emails/confirmation_commande.html.twig', [
                'commande' => $commande,
            ]));

        $mailer->send($email);

        return $this->render('commande/confirmation.html.twig', [
            'commande' => $commande,
        ]);
    }
}



























































































