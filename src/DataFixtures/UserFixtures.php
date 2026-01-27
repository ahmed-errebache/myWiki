<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher) {}

    public static function getData(): array
    {
        return [
            [
                'username' => 'ahmed',
                'password' => 'admin123',
                'email' => 'ahmed@wikicoaster.com',
                'roles' => ['ROLE_SUPER_ADMIN'],
            ],
            [
                'username' => 'admin',
                'password' => 'admin',
                'email' => 'admin@demo.com',
                'roles' => ['ROLE_ADMIN'],
            ],
            [
                'username' => 'user',
                'password' => 'user',
                'email' => 'user@demo.com',
                'roles' => [],
            ],
            [
                'username' => 'demo',
                'password' => 'demo',
                'email' => 'demo@wikicoaster.com',
                'roles' => [],
            ],
        ];
    }

    public function load(ObjectManager $manager): void
    {
        foreach (self::getData() as $data) {
            $user = new User();
            $user->setUsername($data['username']);
            $user->setPassword($this->passwordHasher->hashPassword($user, $data['password']));
            $user->setRoles($data['roles']);
            $user->setEmail($data['email']);

            $manager->persist($user);
        }

        $manager->flush();
    }
}
