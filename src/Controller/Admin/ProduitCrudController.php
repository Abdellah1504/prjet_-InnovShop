<?php

namespace App\Controller\Admin;

use App\Entity\Produit;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class ProduitCrudController extends AbstractCrudController
{
    // Indique à EasyAdmin quelle entité gérer
    public static function getEntityFqcn(): string
    {
        return Produit::class;
    }

    // Configure les champs affichés dans le CRUD
    public function configureFields(string $pageName): iterable
    {
        return [
            // ID produit (visible seulement dans liste et détail)
            IdField::new('id')->hideOnForm(),

            // Nom du produit
            TextField::new('nom_produit', 'Nom du produit'),

            // Description longue
            TextEditorField::new('description'),

            // Prix en euros
            MoneyField::new('prix')->setCurrency('EUR'),

            // Image du produit
            ImageField::new('image')
                ->setBasePath('uploads/images')          // Chemin pour afficher l'image dans la liste
                ->setUploadDir('public/uploads/images') // Dossier où l'image sera stockée
                ->setUploadedFileNamePattern('[randomhash].[extension]')
                ->setRequired(true),                     // Champ obligatoire

            // Catégorie du produit
            AssociationField::new('categorie'),
        ];
    }
}
