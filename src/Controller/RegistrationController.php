<?php

namespace App\Controller;

use App\Entity\NaPalubu_User;
use App\Form\RegistrationFormType;
use App\Repository\UserRepository;
use App\Security\EmailVerifier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\VerifyEmail\Exception\VerifyEmailExceptionInterface;
use \App\Repository\NaPalubuUserRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use SymfonyCasts\Bundle\VerifyEmail\VerifyEmailHelperInterface;
use App\Security\LoginAuthenticator; // tvoje autentifikace
use Symfony\Component\Security\Http\Authentication\UserAuthenticatorInterface;
use App\Entity\UserDiscount;

class RegistrationController extends AbstractController {

    private EmailVerifier $emailVerifier;
    private NaPalubuUserRepository $userRep;
    private VerifyEmailHelperInterface $verifyEmailHelper;

    public function __construct(EmailVerifier $emailVerifier, NaPalubuUserRepository $rep, VerifyEmailHelperInterface $eh) {
        $this->emailVerifier = $emailVerifier;
        $this->userRep = $rep;
        $this->verifyEmailHelper = $eh;
    }

    /**
     * @Route("/register", name="app_register")
     */
    public function register(Request $request, UserPasswordHasherInterface $userPasswordHasher, EntityManagerInterface $entityManager,
            UserAuthenticatorInterface $userAuthenticator): Response {
        $user = new NaPalubu_User();
        // najdi slevu s ID 1
        $discount = $entityManager->getRepository(UserDiscount::class)->find(1);

        // přiřaď slevu novému uživateli
        $user->setUserDiscount($discount);
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // encode the plain password
            $user->setPassword(
                    $userPasswordHasher->hashPassword(
                            $user,
                            $form->get('plainPassword')->getData()
                    )
            );

            $entityManager->persist($user);
            $entityManager->flush();

            // generate a signed url and email it to the user
            /*$this->emailVerifier->sendEmailConfirmation('app_verify_email', $user,
                    (new TemplatedEmail())
                            ->from(new Address('automat@napalubu.eu', 'Registrace NaPalubu'))
                            ->to($user->getEmail())
                            ->subject('Prosíme ověřte svůj email')
                            ->htmlTemplate('registration/confirmation_email.html.twig')
            );*/

            //$this->addFlash('success', 'Registrace byla úspěšně dokončena. Nyní zkontrolujte emailovou schránku a ověřte email.');
            $this->addFlash('success', 'Registrace byla úspěšně dokončena. Nyní se přihlaste.');

            if ($request->isXmlHttpRequest()) {
                return new JsonResponse([
                    'success' => true,
                    'redirect_url' => $this->generateUrl('homepage'),
                ]);
            }

            return $this->redirectToRoute('homepage');
        }

        // Pokud je požadavek AJAXový, vrať HTML formuláře zpět (i s chybami)
        if ($request->isXmlHttpRequest()) {
            $formHtml = $this->renderView('registration/register.html.twig', [
                'registrationForm' => $form->createView(),
            ]);

            return new JsonResponse([
                'success' => false,
                'form_html' => $formHtml,
            ]);
        }

        return $this->render('registration/register.html.twig', [
                    'registrationForm' => $form->createView(),
        ]);
    }

    /**
     * @Route("/verify/email", name="app_verify_email")
     */
    public function verifyUserEmail(Request $request, TranslatorInterface $translator, UserRepository $userRepository): Response {
        $id = $request->query->get('id'); // retrieve the user id from the url
        // Verify the user id exists and is not null
        if (null === $id) {
            return $this->redirectToRoute('homepage');
        }

        $user = $userRepository->find($id);

        // Ensure the user exists in persistence
        if (null === $user) {
            return $this->redirectToRoute('homepage');
        }
        // validate email confirmation link, sets User::isVerified=true and persists
        try {
            $this->emailVerifier->handleEmailConfirmation($request, $user);
        } catch (VerifyEmailExceptionInterface $exception) {
            $this->addFlash('verify_email_error', $translator->trans($exception->getReason(), [], 'VerifyEmailBundle'));

            return $this->redirectToRoute('homepage');
        }

        // @TODO Change the redirect on success and handle or remove the flash message in your templates
        $this->addFlash('success', 'Vaše emailová adresa byla úspěšně ověřena.');

        return $this->redirectToRoute('homepage');
    }
    
    /**
     * @Route("/verify/test", name="app_verify_test")
     */
    public function testSignedUrl(): Response{
        return new Response($this->emailVerifier->getSignedUrl('app_verify_email', 'johanzak@seznam.cz', 31));
    }

}
