<?php

namespace App\CommandHandler\Auth;

use App\Command\Auth\RegisterSellerCommand;
use App\Entity\Seller;
use App\Repository\SellerRepository;
use App\Exception\Seller\SellerExceptionFactory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class RegisterSellerHandler
{
    public function __construct(
        private SellerRepository $sellerRepository,
        private UserPasswordHasherInterface $hasher
    ) {}

    public function __invoke(RegisterSellerCommand $command): array
    {
        $existing = $this->sellerRepository
            ->findOneBy(['email' => $command->email]);

        if ($existing) {
            throw SellerExceptionFactory::emailAlreadyExists();
        }

        $seller = new Seller();
        $seller->setName($command->name);
        $seller->setEmail($command->email);
        $seller->setRoles(['ROLE_SELLER']);
        $seller->setPassword(
            $this->hasher->hashPassword($seller, $command->password)
        );

        $this->sellerRepository->save($seller);

        return ['id'=>$seller->getId()];
    }
}