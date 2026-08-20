<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Mime\Email;
use VictorPrdh\RecaptchaBundle\Form\ReCaptchaType;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Email as EmailConstrain;
use App\Service\MailService;
use App\Service\OrderService;
use App\Repository\NaPalubuUserRepository;
use App\Entity\NaPalubu_User;
use App\Service\UserService;


class PavelController extends AbstractController {

    public function __construct() {
        
    }
    
    /**
     * @Route("/pavel/test", name="Pavel test homepage")
     */
    public function TestPage(): Response{
        return $this->render('test/test.html.twig', ['menuItemActivatedIndex' => 0]);
    }
}
