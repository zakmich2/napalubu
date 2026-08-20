<?php

namespace App\Service;
use App\Entity\NaPalubu_User;
use App\Repository\NaPalubuUserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use App\Repository\UserDiscountRepository;

/**
 * Description of UserService
 *
 * @author Dell
 */
class UserService {
    
    private UserPasswordHasherInterface $pwdHasher;
    private NaPalubuUserRepository $uRep;
    private UserDiscountRepository $dRep;
    
    public function __construct(UserPasswordHasherInterface $passwordHasher, NaPalubuUserRepository $rep, UserDiscountRepository $dRep) {
        $this->pwdHasher = $passwordHasher;
        $this->uRep = $rep;
        $this->dRep = $dRep;
    }
    
    public function CompleteNewUserAdd(NaPalubu_User $user): bool{
        $randomPasswd = bin2hex(random_bytes(8));
        $hashedPasw = $this->pwdHasher->hashPassword($user, $randomPasswd);
        $discount = $this->dRep->find(1);
        if ($discount){
            $user->setUserDiscount($discount);
        }
        $user->setPassword($hashedPasw);
        $this->uRep->add($user, true);
        return true;
    }
}
