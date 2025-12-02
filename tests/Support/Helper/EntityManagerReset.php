<?php

declare(strict_types=1);

namespace App\Tests\Support\Helper;

use Codeception\Module;
use Codeception\Module\Symfony;
use Codeception\TestInterface;
use Doctrine\ORM\EntityManagerInterface;

class EntityManagerReset extends Module
{
    public function _after(TestInterface $test): void
    {
        try {
            /** @var Symfony $symfony */
            $symfony = $this->getModule('Symfony');

            /** @var EntityManagerInterface $em */
            $em = $symfony->grabService('doctrine.orm.entity_manager');

            if (!$em->isOpen()) {
                $symfony->_reconfigure([]);
            }
        } catch (\Exception $e) {
        }
    }
}
