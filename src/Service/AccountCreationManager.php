<?php
namespace App\Service;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class AccountCreationManager
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
        private ValidatorInterface $validatorService
    ) {}

    public function processAccountCreation(User $userAccount, string $rawPassword): bool
    {
        $validationErrors = $this->validatorService->validate($userAccount);
        
        if (count($validationErrors) > 0) {
            return false;
        }

        $securedPassword = $this->hasher->hashPassword($userAccount, $rawPassword);
        
        $userAccount->setPassword($securedPassword);
        $userAccount->setRoles(['ROLE_USER']);

        $this->em->persist($userAccount);
        $this->em->flush();

        return true;
    }
}
