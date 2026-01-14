<?php

declare(strict_types=1);

namespace App\Tests\Controller\Housing;

use App\Entity\Housing;
use App\Entity\User;
use App\Tests\Support\ControllerTester;

final class HousingFormCest
{
    private function login(ControllerTester $I): User
    {
        $ownerId = $I->haveInRepository(User::class, [
            'email' => 'matheo.seurat@gmail.com',
            'password' => password_hash('123456', PASSWORD_BCRYPT),
            'firstName' => 'Mathéo',
            'lastName' => 'Seurat',
            'university' => 'IUT Reims',
            'educationLevel' => 'BUT Info 2',
            'phone' => '0615236710',
            'bio' => 'Bio',
            'photo' => null,
        ]);
        $user = $I->grabEntityFromRepository(User::class, ['id' => $ownerId]);
        $I->amLoggedInAs($user);

        return $user;
    }

    public function createHousingSuccessfully(ControllerTester $I): void
    {
        $this->login($I);
        $I->amOnPage('/housing/create');
        $I->see('Ajout de votre logement', 'h1');
        $I->fillField("Titre de l'annonce", 'Appartement 2 piece');
        $I->fillField('Type de logement', 'Appartement');
        $I->fillField('Loyer mensuel (€)', '950');
        $I->fillField('Surface (m²)', '45');
        $I->fillField('Nb. Pièces', '2');
        $I->fillField('Nb. Chambres', '1');
        $I->fillField('Adresse complète', '10 Rue de la République');
        $I->fillField('Code Postal', '75001');
        $I->fillField('Ville', 'Paris');
        $I->fillField('Description détaillée', 'Description');
        $I->click('Ajouter votre logement');

        $I->seeResponseCodeIsSuccessful();
        $I->seeInRepository(Housing::class, [
            'title' => 'Appartement 2 piece',
            'price' => 950,
            'city' => 'Paris',
        ]);
    }

    public function updateHousingSuccessfully(ControllerTester $I): void
    {
        $user = $this->login($I);

        $housingId = $I->haveInRepository(Housing::class, [
            'creationDate' => new \DateTime('1993-02-05'),
            'title' => 'Habitat 4 Piece',
            'owner' => $user,
            'price' => 700,
            'city' => 'Paris',
            'description' => 'description',
            'nbRooms' => 1,
            'nbBedrooms' => 1,
            'surfaceArea' => 20,
            'type' => 'Maison',
            'status' => 'Disponible',
            'address' => 'Rue de Gaule',
            'postalCode' => '75000',
        ]);

        $I->amOnPage('/housing/'.$housingId.'/update');
        $I->see('Modification de votre logement Habitat 4 Piece', 'h1');

        $I->fillField("Titre de l'annonce", 'Maison 4 Piece');
        $I->fillField('Loyer mensuel (€)', '500');

        $I->click('Modifier votre logement');

        $I->seeInRepository(Housing::class, [
            'id' => $housingId,
            'title' => 'Maison 4 Piece',
            'price' => 500,
        ]);
    }

    public function deleteHousingSuccessfully(ControllerTester $I): void
    {
        $user = $this->login($I);

        $housingId = $I->haveInRepository(Housing::class, [
            'creationDate' => new \DateTime('2002-05-06'),
            'title' => 'Studio',
            'owner' => $user,
            'price' => 300,
            'city' => 'Reims',
            'description' => 'description',
            'nbRooms' => 2,
            'nbBedrooms' => 1,
            'surfaceArea' => 15,
            'type' => 'Studio',
            'status' => 'Disponible',
            'address' => '20 Boulevard Gambetta',
            'postalCode' => '51000',
        ]);

        $I->amOnPage('/housing/'.$housingId.'/delete');
        $I->see('Suppression de votre logement', 'h1');

        $I->click('Confirmer la suppression');

        $I->dontSeeInRepository(Housing::class, ['id' => $housingId]);
    }
}
