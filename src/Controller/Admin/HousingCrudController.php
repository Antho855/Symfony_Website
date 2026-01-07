<?php

namespace App\Controller\Admin;

use App\Entity\Housing;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\MoneyField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class HousingCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Housing::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Logements')
            ->setEntityLabelInPlural('Logement')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('title')
                ->setLabel('Titre'),
            TextEditorField::new('description')
                ->setLabel('Description'),
            MoneyField::new('price')
                ->setLabel('Prix')
                ->setCurrency('EUR')
                ->setStoredAsCents(true),
            ChoiceField::new('status')
                ->setLabel('Statut')
                ->setChoices([
                    'Disponible' => 'Disponible',
                    'Occupé' => 'Occupe',
                ]),
            TextField::new('type')
                ->setLabel('Type'),
            NumberField::new('surface_area')
                ->setLabel('Surface'),
            NumberField::new('nb_rooms')
                ->setLabel('Nb Pièces'),
            NumberField::new('nb_bedrooms')
                ->setLabel('Nb Chambres'),
            TextField::new('address')
                ->setLabel('Adresse'),
            TextField::new('city')
                ->setLabel('Ville'),
            TextField::new('postal_code')
                ->setLabel('Code postal'),
        ];
    }
}
