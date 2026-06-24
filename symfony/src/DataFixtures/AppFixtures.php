<?php

namespace App\DataFixtures;

use App\Entity\User;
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
        $user = new User();

        $user->setLogin('admin');

        $hashedPassword = $this->hasher->hashPassword($user, '123456');

        $user->setPassword($hashedPassword);

        $user->setRole('ROLE_ADMIN');

        $manager->persist($user);

        $manager->flush();
    }
}