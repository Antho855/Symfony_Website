<?php

declare(strict_types=1);

namespace App\Tests\Support\Helper;

use Codeception\Module;
use Codeception\Module\Symfony;
use Codeception\TestInterface;
use Doctrine\ORM\EntityManagerInterface;

class EntityManagerReset extends Module
{
    /**
     * Cette fonction s'exécute après chaque test.
     * Elle vérifie si l'EntityManager de Doctrine est fermé (planté) et le relance si besoin.
     */
    public function _after(TestInterface $test): void
    {
        try {
            /** @var EntityManagerInterface $em */
            $em = $this->getModule('Symfony')->grabService('doctrine.orm.entity_manager');

            if (!$em->isOpen()) {
                $this->getModule('Symfony')->_reconfigure();
            }
        } catch (\Exception $e) {
            // Si le module Symfony ou le service n'est pas dispo, on ignore.
        }
    }
}
