<?php

namespace App\DataFixtures;

use App\Entity\PanierProduit;
use App\Entity\User;
use App\Entity\Categorie;
use App\Entity\Produit;
use App\Entity\Panier;
use App\Entity\Commande;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        /**
         * --- ADMIN ---
         */
        $admin = new User();
        $admin->setNom("Admin");
        $admin->setPrenom("Super");
        $admin->setEmail("admin@innovshop.com");
        $admin->setAdresse("1 Rue du Futur, Paris");
        $admin->setTelephone("0600000000");
        $admin->setRôle(["ROLE_ADMIN"]);
        $admin->setMotDePasse($this->hasher->hashPassword($admin, "admin123"));
        $manager->persist($admin);

        /**
         * --- UTILISATEURS ---
         */
        $users = [];
        for ($i = 0; $i < 5; $i++) {
            $user = new User();
            $user->setNom($faker->lastName());
            $user->setPrenom($faker->firstName());
            $user->setEmail($faker->unique()->email());
            $user->setAdresse($faker->address());
            $user->setTelephone($faker->phoneNumber());
            $user->setRôle(["ROLE_USER"]);
            $user->setMotDePasse($this->hasher->hashPassword($user, "password"));
            $manager->persist($user);
            $users[] = $user;
        }

        /**
         * --- CATEGORIES ---
         */
        $categories = [];
        /*On crée un tableau contenant les noms des catégories qu’on veut insérer dans la base.*/
        $catNames = ['Smartphones', 'Accessoires', 'Objets connectés'];
        foreach ($catNames as $name) {
            $cat = new Categorie();
           /* On définit le nom de la catégorie avec le nom actuel de la boucle ($name).*/
            $cat->setNomCategorie($name);
             /*On définit une description personnalisée en utilisant la variable $name*/
            $cat->setDescriptionCategorie("Produits de la catégorie : $name"); 
             /* préparer l’objet $cat pour l’enregistrement dans la base de données.-*/
            $manager->persist($cat); 
            $categories[] = $cat;   /* On ajoute la catégorie créée dans le tableau $categories,*/
        }

        /**
 * --- PRODUITS ---
 */
$produits = [];

$produitsData = [
    [
        'nom' => 'Lunettes de Réalité Augmentée VisionX',
        'description' => 'Lunettes intelligentes affichant des données holographiques et traduisant le monde en temps réel.',
        'prix' => 899.99,
        'image' => 'https://plus.unsplash.com/premium_photo-1682124543094-c2026d01d85e?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=870', // lunettes AR futuristes
    ],
    [
        'nom' => 'Montre Connectée BioTrack',
        'description' => 'Montre connectée IA analysant la santé et l’activité physique avec précision biométrique.',
        'prix' => 349.00,
        'image' => 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=327', // smartwatch moderne
    ],
    [
        'nom' => 'Drone Intelligent SkySense',
        'description' => 'Drone nouvelle génération doté d’un système anti-collision et d’une caméra 8K stabilisée par IA.',
        'prix' => 1199.99,
        'image' => 'https://plus.unsplash.com/premium_photo-1755873888857-f12f3235bfd5?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=725', // drone high-tech
    ],
    [
        'nom' => 'Assistant Domotique NéoVoice',
        'description' => 'Assistant vocal IA gérant la maison intelligente et reconnaissant chaque utilisateur.',
        'prix' => 199.99,
        'image' => 'https://plus.unsplash.com/premium_photo-1728776080545-0f160cfd35c9?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1032', // enceinte connectée moderne
    ],
    [
        'nom' => 'Casque Audio QuantumSound',
        'description' => 'Casque sans fil à réduction de bruit active et spatialisation 3D pour une immersion totale.',
        'prix' => 279.50,
        'image' => 'https://images.unsplash.com/photo-1693841115069-049662159bff?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=387', // casque audio design
    ],
    [
        'nom' => 'Robot de Nettoyage SmartSweep',
        'description' => 'Robot aspirateur connecté cartographiant votre maison pour un nettoyage autonome et intelligent.',
        'prix' => 499.99,
        'image' => 'https://images.unsplash.com/photo-1745570295379-64e870ffa275?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=979', // robot aspirateur moderne
    ],
    [
        'nom' => 'Station de Recharge Solaire SunCharge',
        'description' => 'Batterie solaire portable haute capacité, idéale pour recharger vos appareils éco-responsablement.',
        'prix' => 149.00,
        'image' => 'https://plus.unsplash.com/premium_photo-1678865184075-b635d6eeec78?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=435', // powerbank solaire
    ],
    [
        'nom' => 'Caméra de Sécurité IA Guardian',
        'description' => 'Caméra connectée avec reconnaissance faciale et alertes en temps réel via l’application mobile.',
        'prix' => 229.99,
        'image' => 'https://images.unsplash.com/photo-1722488359737-7a9b8a8436c7?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=870', // caméra de sécurité moderne
    ],
    [
        'nom' => 'Lampe Intelligente Lumo',
        'description' => 'Lampe d’ambiance connectée, contrôlable par smartphone et à luminosité adaptative.',
        'prix' => 89.99,
        'image' => 'https://images.unsplash.com/photo-1587466049853-a8078daf930c?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=435', // lampe design intelligente
    ],
    [
        'nom' => 'Mini Projecteur 4K HoloBeam',
        'description' => 'Projecteur portable 4K avec connexion sans fil et correction automatique de l’image.',
        'prix' => 649.00,
        'image' => 'https://images.unsplash.com/photo-1528395874238-34ebe249b3f2?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=870', // projecteur portable 4K
    ],
];


foreach ($produitsData as $data) {
    $p = new Produit();
    $p->setNomProduit($data['nom']);
    $p->setDescription($data['description']);
    $p->setPrix($data['prix']);
    $p->setImage($data['image']);
    $p->setCategorie($categories[array_rand($categories)]);
    $manager->persist($p);
    $produits[] = $p;
}


        /**
         * --- PANIER ---
         */
        for ($i = 0; $i < 2; $i++) {
    $panier = new Panier();
    $panier->setUser($users[array_rand($users)]);

    for ($j = 0; $j < 2; $j++) {
        $produit = $produits[array_rand($produits)];

        $panierProduit = new PanierProduit();
        $panierProduit->setPanier($panier);
        $panierProduit->setProduit($produit);
        $panierProduit->setQuantite(rand(1, 5));

        $manager->persist($panierProduit);
        $panier->addPanierProduit($panierProduit);
    }

    $manager->persist($panier);
}


        /**
         * --- COMMANDES ---
         */
        for ($i = 0; $i < 3; $i++) {
            $commande = new Commande();
            $commande->setUser($users[array_rand($users)]);
            $commande->setModeDePaiement("CB");
            $commande->setStatut($faker->randomElement(["Payée", "En livraison", "Terminée"]));
            $commande->setDateDeCommande($faker->dateTimeBetween('-1 year', 'now'));

            // total = somme de 2 produits
            $prod1 = $produits[array_rand($produits)];
            $prod2 = $produits[array_rand($produits)];
            $commande->addProduit($prod1);
            $commande->addProduit($prod2);
            $commande->setTotal($prod1->getPrix() + $prod2->getPrix());

            $manager->persist($commande);
        }

        $manager->flush();
    }
}
