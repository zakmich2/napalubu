<?php

namespace App\Controller;

use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class LoginController extends AbstractController
{
    /**
     * @Route("/login", name="app_login")
     */
    public function index(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();
        return $this->render('login/index.html.twig', [
            'last_username' => $lastUsername,
            'error'         => $error,
        ]);
    }
    
    /**
     * @Route("/logout", name="app_logout", methods={"GET"})
     */
    public function logout(): void
    {
        // controller can be blank: it will never be called!
        throw new \Exception('Don\'t forget to activate logout in security.yaml');
    }
    
    /**
     * @Route("/create", name="app_create")
     */
    public function addUser(UserPasswordHasherInterface $passwordHasher, ManagerRegistry $manreg): Response
    {
        $user = \App\Entity\NaPalubu_User::CreateSuperAdminUser();
        $user->setEmail('roman@napalubu.eu');
        $hashedPass = $passwordHasher->hashPassword($user, 'Rmn.Nplb.u');
        $user->setPassword($hashedPass);
        
        $entMgr = $manreg->getManager();
        $entMgr->persist($user);
        $entMgr->flush();
        
        return new Response('ok');
    }
}
