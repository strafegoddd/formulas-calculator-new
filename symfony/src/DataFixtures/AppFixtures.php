<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Organization;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $org = new Organization();
        $org->setName('Test Company');
        $manager->persist($org);

        $user = new User();
        $user->setLogin('admin');

        $hashedPassword = $this->hasher->hashPassword($user, '123456');
        $user->setPassword($hashedPassword);

        $user->setOrganization($org);

        $manager->persist($user);

        $manager->flush();
    }
}