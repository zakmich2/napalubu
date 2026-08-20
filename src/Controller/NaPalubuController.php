<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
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
use TijsVerkoyen\CssToInlineStyles\CssToInlineStyles;
use App\Service\OrderFactoryService;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

//use Symfony\Component\Uid

class NaPalubuController extends AbstractController {

    private MailService $mailer;
    private $manReg;
    private NaPalubuUserRepository $userRep;
    private OrderFactoryService $ofs;

    public function __construct(ManagerRegistry $reg, MailService $mail, NaPalubuUserRepository $ur, OrderFactoryService $ofs) {
        $this->mailer = $mail;
        $this->manReg = $reg;
        $this->userRep = $ur;
        $this->ofs = $ofs;
    }

    /**
     * @Route("/", name="homepage")
     */
    public function index(\App\Repository\NaPalubuDynamicHtmlContentRepository $rep, \App\Service\NaPalubuUI $ui, \App\Repository\NaPalubuBoatRepository $br, \App\Repository\NaPalubuOrderTermRepository $otr, \App\Repository\NaPalubuCaptainCourseHTMLRepository $crep): Response {
        $htmlContObj = $rep->findOneByName('main_popup');
        $noVmpBoats = $br->findBy(array('LicenceTypeId' => \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE), array('orderNum' => 'ASC'));
        $vmpBoats = $br->findBy(['LicenceTypeId' => \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_LICENCE_VMP], array('orderNum' => 'ASC'));
        return $this->render('na_palubu/index.html.twig', [
                    'popupObj' => $ui->ShowModalDialog($htmlContObj->getHtmlContent(), $htmlContObj->isShowContent()),
                    'menuItemActivatedIndex' => 0,
                    'noVmpBoats' => $noVmpBoats,
                    'vmpBoats' => $vmpBoats,
                    'otr' => $otr,
                    'courses' => $crep->findAll()
        ]);
    }

    /**
     * @Route("/co-je-potreba-vedet", name="goodToKnow")
     */
    public function goodToKnow(\App\Repository\NaPalubuDobreVedetContentRepository $rep): Response {
        $items[1] = $rep->findAllByType(1);
        $items[2] = $rep->findAllByType(2);
        $items[3] = $rep->findAllByType(3);
        return $this->render('na_palubu/goodToKnow.html.twig', [
                    'menuItemActivatedIndex' => 1,
                    'tab1' => $items[1],
                    'tab2' => $items[2],
                    'tab3' => $items[3]
        ]);
    }

    /**
     * @Route("/pujcovna-sport-obytnych-lodi-cr-lode-cesko-bez-vmp", name="boatRent")
     */
    public function boatRent(\App\Repository\NaPalubuBoatRepository $rep, \App\Repository\NaPalubuCaptainCourseHTMLRepository $crep, \App\Repository\NaPalubuOrderTermRepository $otr, \App\Service\SessionStorage $store): Response {
        $noVmpBoats = $rep->findBy(array('LicenceTypeId' => \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE), array('orderNum' => 'ASC'));
        $vmpBoats = $rep->findBy(['LicenceTypeId' => \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_LICENCE_VMP], array('orderNum' => 'ASC'));
        $cartOrder = $store->getCartOrder();
        $term = null;
        if ($cartOrder && isset($cartOrder['termId'])) {
            $term = $otr->find($cartOrder['termId']);
        }
        $freeDate = $otr->findFirstMonthWithFreeTerm(\App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE);
        if (!$term) {
            $term = $otr->findMostExpensiveFreeTermByMonthAndLicenceType(date('m'), \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE);
        }
        $defaultTerms = $otr->getFirstFreeTermFromNow(\App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE);
        $startDate = new \DateTimeImmutable();
        $endDate = new \DateTimeImmutable();
        if ($defaultTerms) {
            $defaultTerm = $defaultTerms[0];
            $startDate = $defaultTerm->getDateFrom();
            $endDate = $defaultTerm->getDateTo();
        }
        $today = new \DateTime();
        $today->setTime(0, 0);
        return $this->render('na_palubu/boatRent.html.twig', [
                    'menuItemActivatedIndex' => 2,
                    'noVmpBoats' => $noVmpBoats,
                    'vmpBoats' => $vmpBoats,
                    'courses' => $crep->findAll(),
                    'selectedTerm' => $term,
                    'year' => $freeDate->format('Y'),
                    'month' => $freeDate->format('m'),
                    'otr' => $otr,
                    'terms' => $otr->findByBoatStartEndDayAndLicenceType(false, $startDate, $endDate, \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE, true, false),
                    'noTermsTitle' => '<h4 class="h4-blue text-center">V zadaném termínu není žádná loď k dispozici. Zkuste změnit počet dní.</h4>'
        ]);
    }

    /**
     * @Route("/trasa-plavby-slapy-orlik-vltava-lodni-vytah", name="sailingRoute")
     */
    public function sailingRoute(): Response {
        return $this->render('na_palubu/sailingRoute.html.twig', [
                    'menuItemActivatedIndex' => 5
        ]);
    }

    /**
     * @Route("/aktuality", name="news")
     */
    public function news(\App\Repository\NaPalubuNewsRepository $rep): Response {
        $items = $rep->getLastNews();
        $mainItem = $items[0];
        unset($items[0]);
        return $this->render('na_palubu/news.html.twig', [
                    'menuItemActivatedIndex' => 6,
                    'items' => $items,
                    'mainNews' => $mainItem
        ]);
    }

    /**
     * @Route("/aktualita/{id}", name="news_detail")
     */
    public function newsDetail($id, \App\Repository\NaPalubuNewsRepository $rep): Response {
        $item = $rep->find($id);
        $items = $rep->getNextNews($id);
        return $this->render('na_palubu/newsDetail.html.twig', [
                    'menuItemActivatedIndex' => 6,
                    'news' => $item,
                    'items' => $items
        ]);
    }

    /**
     * @Route("/o-nas", name="aboutUs")
     */
    public function aboutUs(): Response {
        return $this->render('na_palubu/aboutUs.html.twig', [
                    'menuItemActivatedIndex' => 7
        ]);
    }

    /**
     * @Route("/kontakt-pujcovna-lodi-vltava-slapy-orlik-lode", name="contact")
     */
    public function contact(Request $request, UrlGeneratorInterface $router, \App\Repository\EmailNewsReceiverRepository $rep, \App\Service\NaPalubuUI $UI): Response {
        $contactForm = $this->GetContactUsForm();
        $contactForm->handleRequest($request);
        $showDialog = '';
        if ($contactForm->has('submitContact') && $contactForm->isSubmitted() && $contactForm->getData()['Message']) {
            if ($contactForm->isValid()) {
                $data = $contactForm->getData();
                $text = 'Jméno: ' . $data['Name'] . '<br/>';
                $text .= 'Email: ' . $data['Email'] . '<br/>';
                $text .= 'Telefon: ' . $data['Phone'] . '<br/>';
                $text .= 'Posílá zprávu: ' . nl2br($data['Message']);
                $email = (new Email())
                        ->replyTo($data['Name'] . ' <' . $data['Email'] . '>')
                        ->to('info@napalubu.eu')
                        ->bcc('zakmich2@gmail.com')
                        ->subject('Nová zpráva z napalubu.eu')
                        ->text($text)
                        ->html($text);

                $this->mailer->sendEmail($email);
                //$this->addFlash('info', 'Váš dotaz byl úspěšně odeslán a bude co nejdříve vyřízen, děkujeme.');
                $showDialog = $UI->ShowModalDialog('<h4 class="h4-blue">Váš dotaz byl úspěšně odeslán a bude co nejdříve vyřízen, děkujeme.</h4><div>&nbsp;</div>');
                //return $this->redirectToRoute('contact');
                $contactForm = $this->GetContactUsForm();
            } else {
                //$this->addFlash('error', 'Při zpracování a odesílání kontaktního formuláře došlo k chybě. Zkontrolujte prosím, zda byly údaje vyplněny správně.');
                $showDialog = $UI->ShowModalDialog('<h4 class="h4-blue">Při zpracování a odesílání kontaktního formuláře došlo k chybě. Zkontrolujte prosím, zda byly údaje vyplněny správně.</h4><div>&nbsp;</div>');
            }
        }
        $emailNewsRegisterForm = $this->GetEmailNewsRegisterForm();
        $emailNewsRegisterForm->handleRequest($request);
        if ($emailNewsRegisterForm->has('submitEmailNews') && $emailNewsRegisterForm->isSubmitted() && $emailNewsRegisterForm->isValid()) {
            $email = $emailNewsRegisterForm->getData()->getEmail();
            $dbEmail = $rep->findBy(array('email' => $email));
            if (!$dbEmail) {
                $rec = new \App\Entity\EmailNewsReceiver();
                $rec->setEmail($email);
                $rec->setHash(hash('sha256', $rec->getEmail()));
                $mgr = $this->manReg->getManager();
                $mgr->persist($rec);
                $mgr->flush();
            } else {
                $rec = $dbEmail[0];
            }
            $path = $router->generate('removeEmailNews', array('hash' => $rec->getHash()), UrlGeneratorInterface::ABSOLUTE_URL);
            $html = '<div>Děkujeme, že jste se rozhodl odebírat naše novinky.</div>'
                    . '<div><a href="' . $path . '">Zrušit odběr</a></div>';
            $email = (new Email())
                    ->to($rec->getEmail())
                    ->bcc('zakmich2@gmail.com')
                    ->subject('Přihlášení k novinkám napalubu.eu')
                    ->html($html)
            ;
            $this->mailer->sendEmail($email);
            $showDialog = $UI->ShowModalDialog('<h4 class="h4-blue">Děkujeme, že jste se rozhodl odebírat naše novinky.</h4><div>&nbsp;</div>');
            //return $this->redirectToRoute('contact');
            $emailNewsRegisterForm = $this->GetEmailNewsRegisterForm();
        }
        return $this->render('na_palubu/contact.html.twig', [
                    'contactForm' => $contactForm->createView(),
                    'emailNewsForm' => $emailNewsRegisterForm->createView(),
                    'menuItemActivatedIndex' => 8,
                    'showDialog' => $showDialog
        ]);
    }

    private function GetContactUsForm(): \Symfony\Component\Form\Form {
        $form = $this->createFormBuilder()
                ->setAction($this->generateUrl('contact', array('_fragment' => 'contactForm')))
                ->add('Name', TextType::class, [
                    'constraints' => [
                        new NotBlank()
                    ]
                ])
                ->add('Phone', TelType::class, [
                    'constraints' => [
                        new NotBlank(),
                        new Length(['min' => 9])],
                ])
                ->add('Email', EmailType::class, [
                    'constraints' => [
                        new NotBlank(),
                        new EmailConstrain()
                    ]
                ])
                ->add('submitContact', SubmitType::class)
                ->add('Message', TextareaType::class, [
                    'constraints' => [
                        new NotBlank()
                    ]
                ])
                ->add('recaptcha', ReCaptchaType::class, ["type" => "invisible", 'attr' => ['id' => 'contact_form']])
                ->getForm();
        return $form;
    }

    private function GetEmailNewsRegisterForm(): \Symfony\Component\Form\Form {
        $newsletter = new \App\Entity\EmailNewsReceiver();
        $form = $this->createFormBuilder($newsletter)
                ->add('email', EmailType::class,
                        [
                            'constraints' => [
                                new NotBlank(),
                                new EmailConstrain()
                            ]
                        ])
                ->add('recaptchaNews', ReCaptchaType::class, ["type" => "invisible", 'attr' => ['id' => 'newsletter_form']])
                ->add('submitEmailNews', SubmitType::class)
                ->getForm();
        return $form;
    }

    /**
     * @Route("/odebrat_email/{hash}", name="removeEmailNews")
     */
    public function RemoveEmailFromNews($hash, \App\Repository\EmailNewsReceiverRepository $rep) {
        $email = $rep->findBy(array('hash' => $hash));
        if ($email) {
            $email = $email[0];
            $em = $this->manReg->getManager();
            $mail = $email->getEmail();
            $em->remove($email);
            $em->flush();
            return new Response('Email ' . $mail . ' byl odebrán z databáze. Od teď již nebudete dostávat novinky.');
        }
        return new Response('Email nebyl nalezen.');
    }

    /**
     * @Route("/cenik-a-platebni-podminky", name="prizes")
     */
    public function prizes(\App\Repository\NaPalubuBoatRepository $rep, \App\Repository\NaPalubuOrderTermRepository $otr): Response {
        $NoLicenceBoats = $rep->findBy(['LicenceTypeId' => \App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE]);
        $count = 0;
        if ($NoLicenceBoats) {
            $count = count($NoLicenceBoats);
        }
        return $this->render('na_palubu/prizes.html.twig', [
                    'menuItemActivatedIndex' => 4,
                    'boats' => $rep->findBy(array(), array('LicenceTypeId' => 'ASC', 'orderNum' => 'ASC')),
                    'otr' => $otr,
                    'noVMPCount' => $count
        ]);
    }

    /**
     * @Route("/detail-lode/{id}/{year}/{month}", name="boatDetail", defaults={"month"=null, "month"=null}, requirements={"year"="\d{4}", "month"="\d{1,2}"})
     */
    public function boatDetail($id, \App\Repository\NaPalubuBoatRepository $rep, \App\Service\NaPalubuBoatService $bs, \App\Repository\NaPalubuOrderTermRepository $otr, $year = null, $month = null): Response {
        /* var NaPalubuBoat $boat */
        $boat = $rep->find($id);
        $images = $bs->getBoatImages($boat);
        $eqps = $boat->getBoatEquipments();

        $eqps1 = $eqps;

        $eqps = $boat->getKitchenEquipments();

        $kiteqps = $eqps;

        $eqps = $boat->getBoatTechnicalEquipments();

        $techeqps = $eqps;
        $freeDate = $otr->findFirstMonthWithFreeTerm(\App\Entity\NaPalubuBoat::LICENCE_TYPE_ID_NO_LICENCE);
        if (!$year) {
            $year = $freeDate->format('Y');
        }
        if (!$month) {
            $month = $freeDate->format('m');
        }

        //$terms = $otr->findByBoatMonthAndLicenceType($id, $year, $month, $boat->getLicenceTypeId(), true);
        $terms = $otr->getFirstFreeTermFromNow($boat->getLicenceTypeId());
        return $this->render('na_palubu/boatDetail.html.twig', [
                    'boatName' => $boat->getName(),
                    'boat' => $boat,
                    'images' => $images,
                    'menuItemActivatedIndex' => 0,
                    'licenceName' => $bs->getLicenceTypeName($boat->getLicenceTypeId()),
                    'boatEquipments' => $eqps1,
                    'kitchenEquipments' => $kiteqps,
                    'boatDescriptions' => $boat->getBoatDescriptionEquipments(),
                    'techEquipments' => $techeqps,
                    'freeTerms' => $terms,
                    'similarBoats' => $rep->find3SimilarBoats($boat),
                    'year' => $year,
                    'month' => $month,
                    'otr' => $otr
        ]);
    }

    /**
     * @Route("/ucet/info", name="accountinfo")
     */
    public function account(Request $request, ManagerRegistry $reg, \App\Repository\UserDiscountRepository $udr): Response {
        $form = $this->GetUserForm();
        $form->handleRequest($request);
        $mgr = $reg->getManager();
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $mgr->persist($data);
            $mgr->flush();
        }
        $orders = $this->getUser()->getNaPalubuOrders();
        if ($orders) {
            $ud = $this->getUser()->getUserDiscount();
            $validUd = $udr->getByOrderCount(count($orders));

            if ($ud->getId() != $validUd->getId()) {
                $this->getUser()->setUserDiscount($validUd);
            }

            $mgr->persist($this->getUser());
            $mgr->flush();
        }
        return $this->render('na_palubu/account.html.twig', [
                    'form' => $form->createView(),
                    'email' => $this->getUser()->getUsername(),
                    'menuItemActivatedIndex' => 0,
                    'accountMenuItemActivatedIndex' => 1,
                    'user' => $this->getUser()
        ]);
    }

    /**
     * @Route("/ucet/heslo", name="accountpassword")
     */
    public function password(Request $request, ManagerRegistry $reg, UserPasswordHasherInterface $passwordHasher): Response {
        $pswForm = $this->GetChangePasswordForm();
        $pswForm->handleRequest($request);
        if ($pswForm->isSubmitted() && $pswForm->isValid()) {
            $data = $pswForm->getData();
            $user = $this->getUser();
            if ($passwordHasher->hashPassword($user, $data['actualpassword']) == $user->getPassword()) {
                if ($data['newpassword'] == $data['newpasswordagain']) {
                    $hashedPass = $passwordHasher->hashPassword($user, $data['newpassword']);
                    $user->setPassword($hashedPass);
                    $mgr->persist($user);
                    $mgr->flush();
                } else {
                    $pswForm->addError(new FormError("Hesla se neshodují."));
                    $this->addFlash('success', 'Hesla se neshodují');
                }
            } else {
                $pswForm->addError(new FormError("Neplatné aktuální heslo."));
            }
        }
        return $this->render('na_palubu/account.password.html.twig', [
                    'pswForm' => $pswForm->createView(),
                    'email' => $this->getUser()->getUsername(),
                    'menuItemActivatedIndex' => 0,
                    'accountMenuItemActivatedIndex' => 2
        ]);
    }

    /**
     * @Route("/ucet/objednavky", name="accountorders")
     */
    public function orders(Request $request, ManagerRegistry $reg, \App\Repository\NaPalubuOrderRepository $orep): Response {
        // Zjistí, zda je uživatel přihlášen
        if (!$this->isGranted('IS_AUTHENTICATED_FULLY')) {
            // Přesměruje na domovskou stránku, pokud není přihlášen
            return $this->redirectToRoute('homepage');
        }
        $orders = $orep->GetOnCustomer($this->getUser()->getId());
        return $this->render('na_palubu/account.orders.html.twig', [
                    'menuItemActivatedIndex' => 0,
                    'accountMenuItemActivatedIndex' => 3,
                    'email' => $this->getUser()->getUsername(),
                    'orders' => $orders
        ]);
    }

    /**
     * @Route("/ucet/objednavky/detail/{orderId}", name="orderdetail")
     * @param type $orderId
     * @return Response
     */
    public function orderDetail($orderId, \App\Repository\NaPalubuOrderRepository $orep): Response {
        $order = $orep->find($orderId);
        $orderFact = $this->getOrderFactory($order);
        return $this->render('na_palubu/orderDetail.html.twig', [
                    'menuItemActivatedIndex' => 0,
                    'accountMenuItemActivatedIndex' => 3,
                    'email' => $this->getUser()->getUsername(),
                    'order' => $order,
                    'totalPrize' => $order->getPrize()
        ]);
    }

    private function GetUserForm(): \Symfony\Component\Form\Form {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $this->getUser();

        $form = $this->createFormBuilder($user)
                ->add('Name', TextType::class)
                ->add('address', TextType::class)
                ->add('surname', TextType::class)
                ->add('birthdate', DateType::class, ['widget' => 'single_text'])
                ->add('submit', SubmitType::class)
                ->add('address', TextType::class)
                ->add('phone', TextType::class)
                ->add('city', TextType::class)
                ->add('postalcode', TextType::class)
                ->add('country', TextType::class)
                ->getForm();
        return $form;
    }

    private function GetChangePasswordForm(): \Symfony\Component\Form\Form {
        $form = $this->createFormBuilder()
                ->add('password', \Symfony\Component\Form\Extension\Core\Type\RepeatedType::class, [
                    'type' => PasswordType::class,
                    'invalid_message' => 'Nová hesla se musí shodovat.',
                    'options' => ['attr' => ['class' => 'password-field']],
                    'required' => true,
                    'first_options' => ['label' => 'Heslo'],
                    'second_options' => ['label' => 'Heslo znovu'],
                ])
                ->add('actualpassword', PasswordType::class)
                ->add('submit', SubmitType::class)
                ->getForm();
        return $form;
    }

    /**
     * @Route("/dokumenty/smlouva", name="contract")
     */
    public function contract(\App\Repository\NaPalubuOrderRepository $rep): Response {
        $order = $rep->find(1);
        $html = $this->renderView('documents/contract.html.twig', [
            'order' => $order
        ]);
        return $this->render('documents/contract.html.twig', [
                    'order' => $order
        ]);
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => [210, 297],
            'setAutoTopMargin' => 'stretch',
            'autoMarginPadding' => 0,
            'bleedMargin' => 0,
            'crossMarkMargin' => 0,
            'cropMarkMargin' => 0,
            'nonPrintMargin' => 0,
            'margBuffer' => 0,
            'collapseBlockMargins' => false,
        ]);
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->dpi = 600;
        $mpdf->WriteHTML($html);
        return new BinaryFileResponse($mpdf->Output('smlouva.pdf', \Mpdf\Output\Destination::INLINE));
    }

    /**
     * @Route("/plavba-s-kapitanem", name="captainSail")
     */
    public function captainSail(\App\Repository\NaPalubuCaptainCourseHTMLRepository $crep): Response {
        return $this->render('na_palubu/captainSail.html.twig', [
                    'menuItemActivatedIndex' => 3,
                    'courses' => $crep->findAll()
        ]);
    }

    /**
     * @Route("/podminky-uziti", name="conditionUses")
     */
    public function conditionUses(): Response {
        return $this->render('documents/conditionuses.html.twig', []);
    }

    /**
     * @Route("/vop", name="vop")
     */
    public function vop() {
        return $this->render('documents/vop.html.twig', []);
    }

    /**
     * @Route("/reklamacni-rady", name="reclamation")
     */
    public function reclamation() {
        return $this->render('documents/reclamation.html.twig', []);
    }

    /**
     * @Route("/vop-provozovatele", name="vop_pmp")
     */
    public function voppmp() {
        return $this->render('documents/voppmp.html.twig', []);
    }

    /**
     * @Route("/reklamacni-rad-provozovatele-pujcovny-malych-plavidel", name="reclamation_pmp")
     */
    public function reclamationpmp() {
        return $this->render('documents/reclamationpmp.html.twig', []);
    }

    /**
     *  @Route("/zasady-ochrany-osobnich-udaju", name="personal_data_protection")
     */
    public function personalDataProtection() {
        return $this->render('documents/personaldataguard.html.twig', []);
    }

    /**
     * @Route("/provozni-rady", name="operating_rules")
     */
    public function operatingRulesNaPalubu() {
        return $this->render('documents/operatingrulespmp.html.twig', []);
    }

    /**
     * @Route("/provozni-rad-pujcovny-malych-plavidel", name="operating_rules_pmp")
     */
    public function operatingRulesPMP() {
        return $this->render('documents/operatingrulespmp.html.twig', []);
    }

    /**
     * @Route("/zakladni-pravidla-plavebniho-provozu", name="sail_traffic_rules")
     */
    public function sailTrafficRules() {
        return $this->render('documents/sailtrafficrules.html.twig', ['menuItemActivatedIndex' => 0]);
    }

    /**
     * @Route("/calendar/{year}/{month}/{licenceTypeId}/{forceDate}")
     * @param type $year
     * @param type $month
     * @param type $licenceTypeId
     */
    public function calendar($year, $month, $licenceTypeId, $forceDate = false) {
        return $this->render('na_palubu/calendar.html.twig', ['year' => $year, 'month' => $month, 'licenceTypeId' => $licenceTypeId, 'forceDate' => $forceDate]);
    }

    /**
     * @Route("/boat/calendar/{boatId}/{year}/{month}/{forceDate}", name="boat_calendar", methods={"GET", "POST"})
     * @param type $boatId
     * @param type $year
     * @param type $month
     */
    public function boatCalendar($boatId, $year, $month, $forceDate = false) {
        return $this->render('na_palubu/calendar_boat.html.twig', ['year' => $year, 'month' => $month, 'boatId' => $boatId, 'forceDate' => $forceDate]);
    }

    /**
     * @Route("/kosik", name="basket")
     */
    public function basket(\App\Repository\NaPalubuAdditionalServiceRepository $rep, \App\Service\SessionStorage $store, \App\Repository\NaPalubuOrderTermRepository $tr): Response {
        $items = $rep->findAll();
        $order = $store->getCartOrder();
        $term = NULL;
        if (isset($order['termId'])) {
            $term = $tr->find($order['termId']);
            $items = $term->getBoat()->getAditionallServices();
        }
        if (isset($order['additionals'])) {
            $services = $order['additionals'];
        } else {
            $services = null;
        }
        return $this->render('na_palubu/cart.html.twig', [
                    'menuItemActivatedIndex' => 0,
                    'itemsServices' => $items,
                    'term' => $term,
                    'totalPrize' => $store->GetCartTotalPrize(),
                    'services' => $services
        ]);
    }

    /**
     * @Route("/pokladna", name="basket_cash")
     */
    public function basket_cash(Request $request, \App\Service\SessionStorage $store, \App\Repository\NaPalubuOrderTermRepository $tr, \App\Repository\NaPalubuOrderRepository $or, OrderService $orderServ, UserService $userSrv, \Defr\QRPlatba\QRPlatba $qr, \Twig\Environment $twig): Response {
        $order = $store->getCartOrder();
        $term = NULL;
        if (isset($order['termId'])) {
            $term = $tr->find($order['termId']);
        }
        if (isset($order['additionals'])) {
            $services = $order['additionals'];
        } else {
            $services = null;
        }

        $servicesObjects = $store->GetAdditionalServices();

        // Získání přihlášeného uživatele (nebo null, pokud není přihlášen)
        /** @var UserInterface|null $user */
        $user = $this->getUser();

        // Pokud je uživatel přihlášen, naplníme formulář jeho údaji
        $formOptions = \App\Form\OrderType::getFormOptionsData($user);

        $form = $this->createForm(\App\Form\OrderType::class, null, $formOptions);
        try {
            $form->handleRequest($request);
        } catch (Exception $exc) {
            echo $exc->getTraceAsString();
        }



        if ($form->isSubmitted() && $form->isValid()) {
            // Data jsou validní, objednávka může být zpracována
            $orderData = $form->getData();

            if (!$user) {
                $existedUser = $this->userRep->findOneBy(['email' => $orderData['email']]);
                if ($existedUser) {
                    $user = $existedUser;
                } else {
                    $user = new NaPalubu_User();
                }
                $user->setName($orderData['firstName']);
                $user->setSurname($orderData['lastName']);
                $user->setEmail($orderData['email']);
                $user->setBirthDate($orderData['birthDate']);
                $user->setPhone($orderData['phone']);
                $user->setAddress($orderData['street']);
                $user->setCity($orderData['city']);
                $user->setCountry($orderData['country']);
                $user->setPostalCode($orderData['postalCode']);
                if (!$existedUser) {
                    $userSrv->CompleteNewUserAdd($user);
                }
            }

            $order = new \App\Entity\NaPalubuOrder();
            $order->setDateCreated(new \DateTime());
            $order->setRelation($user);
            $order->setTerm($term);
            $order->setBoat($term->getBoat());
            $order->setState('Aktivní');
            $order->setMessage($orderData['notes']);
            if ($servicesObjects) {
                foreach ($servicesObjects as $srvc) {
                    $order->addAdditionalService($srvc);
                }
            }
            $of = $this->getOrderFactory($order);
            $order->setPrize($of->getTotalPrizeIncludeDiscount());

            $orderServ->completeOrder($order);

            $session = $request->getSession();
            $session->set('order_id', $order->getId());
            return $this->redirectToRoute('basket_complete');
        }
        return $this->render('na_palubu/cart_cash.html.twig', [
                    'menuItemActivatedIndex' => 0,
                    'term' => $term,
                    'totalPrize' => $store->GetCartTotalPrize(),
                    'services' => $store->GetAdditionalServices(),
                    'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/hotovo", name="basket_complete")
     */
    public function basket_complete(Request $request, \Defr\QRPlatba\QRPlatba $qr, \Twig\Environment $twig, \App\Repository\NaPalubuOrderRepository $oRep): Response {
        $session = $request->getSession();
        $orderId = $session->get('order_id');

        $orderFact = null;
        $qrImg = false;
        $order = new \App\Entity\NaPalubuOrder();
        if ($orderId) {
            $order = $oRep->find($orderId);
            if ($order) {
                $orderFact = $this->getOrderFactory($order);
                $depositValue = $orderFact->getTotalPrizeIncludeDiscount() / 2;
                if ($order->isOrdered28DaysBefore()) {
                    $depositValue = $orderFact->getTotalPrizeIncludeDiscount();
                }
                $qrImg = $orderFact->getQRImageAsHTMLImg($depositValue);
            }
        }
        return $this->render('na_palubu/cart_complete.html.twig', [
                    'menuItemActivatedIndex' => 0,
                    'qr' => $qrImg,
                    'order' => $order,
                    'orderFact' => $orderFact
        ]);
    }

    private function getOrderFactory(\App\Entity\NaPalubuOrder $order): \App\Service\OrderFactory {
        return $this->ofs->getOrderFactory($order);
    }

    /**
     * @Route("/test/email", name="test_email")
     * @param \App\Repository\NaPalubuOrderRepository $rep
     * @return Response
     */
    public function testEmail(\App\Repository\NaPalubuOrderRepository $rep, \Defr\QRPlatba\QRPlatba $qrPlatba, \Twig\Environment $twig, Request $request, OrderService $os, \App\Service\OrderHasher $oh): Response {
        $order = $rep->find(55);
        if (!$order) {
            $order = $rep->find(1);
        }
        $orderFact = $this->getOrderFactory($order);
        //return new Response("cena terminu vcetne slevy: " . $order->getTerm()->getPrize(true));
        $emailHtml = $this->renderView('emails/test_email.html.twig', ['order' => $order, 'orderFact' => $orderFact, 'gender' => $os->GetGenderByOrder($order), 'orderHasher' => $oh]);
        $inliner = new CssToInlineStyles();
        $cssFiles = ['/public/style/bootstrap/css/bootstrap.min.css',
            '/public/style/font-awesome/css/all.min.css',
            '/public/style/slick/slick/slick.css',
            '/public/style/slick/slick/slick-theme.css',
            '/public/css/potvrzeni-rezervace.css',
            '/public/css/mask.css'];
        $rawCss = $orderFact->getCSS($request->getSchemeAndHttpHost(), $cssFiles);
        $inlinedHtml = $inliner->convert($emailHtml, $rawCss);
        //return new Response($emailHtml);
        return new Response($inlinedHtml);
    }

    /**
     * @Route("/test/email/zaloha/zaplacena", name="test_email_depositPaid")
     * @return Response
     */
    public function testEmailDepositPaid(\App\Repository\NaPalubuOrderRepository $or, Request $request): Response {
        $order = $or->find(74);
        $orderFact = $this->getOrderFactory($order);
        //return new Response("cena terminu vcetne slevy: " . $order->getTerm()->getPrize(true));
        $emailHtml = $this->renderView('emails/deposit_confirmation.html.twig', ['order' => $order, 'orderFact' => $orderFact]);
        $inliner = new CssToInlineStyles();
        $cssFiles = ['/public/style/bootstrap/css/bootstrap.min.css',
            '/public/style/font-awesome/css/all.min.css',
            '/public/style/slick/slick/slick.css',
            '/public/style/slick/slick/slick-theme.css',
            '/public/css/potvrzeni-rezervace.css',
            '/public/css/mask.css'];
        $rawCss = $orderFact->getCSS($request->getSchemeAndHttpHost(), $cssFiles);
        $inlinedHtml = $inliner->convert($emailHtml, $rawCss);
        //return new Response($emailHtml);
        return new Response($inlinedHtml);
    }

    /**
     * @Route("/objednavka/faktura/zaloha/{id}", name="invoice_deposit_pdf")
     * @param type $id
     * @param \App\Repository\NaPalubuOrderRepository $rep
     * @return Response
     */
    public function getDepositInvoicePdf($id, \App\Repository\NaPalubuOrderRepository $rep): Response {
        $order = $rep->find($id);
        $of = $this->getOrderFactory($order);
        $pdfContent = $of->getDepositInvoice();
        // Nastavení odpovědi
        $response = new Response($pdfContent);

        // Nastavení záhlaví pro PDF
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="invoice_deposit_' . $id . '.pdf"');
        $response->headers->set('Content-Length', strlen($pdfContent));

        return $response;
    }

    /**
     * @Route("/objednavka/smlouva/{id}", name="contract_pdf")
     * @param type $id
     * @param \App\Repository\NaPalubuOrderRepository $rep
     * @return Response
     */
    public function getContractPdf($id, \App\Repository\NaPalubuOrderRepository $rep): Response {
        $order = $rep->find($id);
        $of = $this->getOrderFactory($order);
        $pdfContent = $of->getContract();

        $response = new Response($pdfContent);

        // Nastavení záhlaví pro PDF
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $of->getContractName() . '"');
        $response->headers->set('Content-Length', strlen($pdfContent));

        return $response;
    }

    /**
     * @Route("/vop/pdf", name="vop_pdf")
     * @return Response
     */
    public function getVopPdf(\App\Repository\NaPalubuOrderRepository $rep): Response {
        $order = $rep->find(55);
        $this->getOrderFactory($order);

        $of = $this->getOrderFactory($order);
        $pdfContent = $of->getVOPPdf();

        $response = new Response($pdfContent);

        // Nastavení záhlaví pro PDF
        $response->headers->set('Content-Type', 'application/pdf');
        $response->headers->set('Content-Disposition', 'attachment; filename="vop.pdf"');
        $response->headers->set('Content-Length', strlen($pdfContent));

        return $response;
    }

    /**
     * @Route("/objednavka/smlouva/html/{id}", name="contract_html")
     * @param type $id
     * @param \App\Repository\NaPalubuOrderRepository $rep
     * @return Response
     */
    public function getContractHtml($id, \App\Repository\NaPalubuOrderRepository $rep, Request $request): Response {
        $order = $rep->find($id);
        $of = $this->getOrderFactory($order);

        return $this->render('documents/contract.html.twig', ['order' => $order, 'orderFact' => $of]);
    }

    /**
     * @Route("/objednavka/faktura/html/{id}/{type}", name="invoice_html")
     * @param $id - id objednavky
     * @param $type - typ faktury (1 - zalohova, 2 - hlavni, 3 - doplatkova)
     * @return Response
     */
    public function getInvoiceHtml($id, $type, \App\Repository\NaPalubuOrderRepository $rep): Response {
        $order = $rep->find($id);
        $of = $this->getOrderFactory($order);

        return $this->render('documents/invoice.html.twig', ['order' => $order, 'invoiceType' => $type, 'orderFact' => $of]);
    }

    /**
     * @Route("/phpinfo")
     * @return Response
     */
    public function phpInfo(): Response {
        phpinfo();
        return new Response('');
    }

    /**
     * @Route("/terminy", name="terms_available")
     * 
     * @return Response
     */
    public function availableTerms(Request $request, \App\Repository\NaPalubuOrderTermRepository $rep, \App\Service\NaPalubuUI $ui): Response {
        $licId = $request->request->get('licId'); // Získá hodnotu 'licId'
        $startDate = $request->request->get('startDate'); // Získá hodnotu 'startDate'
        $endDate = $request->request->get('endDate'); // Získá hodnotu 'endDate'
        $licID = intval($licId);
        $startDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);
        $terms = $rep->findByBoatStartEndDayAndLicenceType(false, $startDate, $endDate, $licID, true, false);
        usort($terms, function ($a, $b) use ($startDate) {
            // Detekuj, zda se jedná o jeden den
            $isSingleDay = $startDate->format('Y-m-d');

            // Zjisti, jestli termín A končí v daný den, ale nezačíná v daný den
            $aPenalty = ($a->getDateTo()->format('Y-m-d') === $isSingleDay && $a->getDateFrom()->format('Y-m-d') !== $isSingleDay) ? 1 : 0;

            // Stejně pro B
            $bPenalty = ($b->getDateTo()->format('Y-m-d') === $isSingleDay && $b->getDateFrom()->format('Y-m-d') !== $isSingleDay) ? 1 : 0;

            // Penalizované termíny jdou dolů
            if ($aPenalty !== $bPenalty) {
                return $aPenalty <=> $bPenalty;
            }

            // Jinak standardní řazení – nejbližší a nejkratší
            $dateCompare = $a->getDateFrom() <=> $b->getDateFrom();
            if ($dateCompare !== 0) {
                return $dateCompare;
            }

            $lengthA = $a->getDateFrom()->diff($a->getDateTo())->days;
            $lengthB = $b->getDateFrom()->diff($b->getDateTo())->days;

            return $lengthA <=> $lengthB;
        });

        return $this->render('na_palubu/sub/availTerms.html.twig', ['terms' => $terms, 'noTermsTitle' => '<h4 class="h4-blue text-center">V zadaném termínu není žádná loď k dispozici. Zkuste změnit počet dní.</h4>']);
    }

    /**
     * @Route("/lod/terminy", name="boat_terms_available")
     * @param Request $request
     * @param \App\Repository\NaPalubuOrderTermRepository $rep
     * @return Response
     */
    public function availableBoatTerms(Request $request, \App\Repository\NaPalubuOrderTermRepository $rep): Response {
        $boatId = $request->request->get('boatId'); // Získá hodnotu 'licId'
        if (!$boatId) {
            $boatId = 2;
        }
        $startDate = $request->request->get('startDate'); // Získá hodnotu 'startDate'
        if (!$startDate) {
            $startDate = '2025-05-05';
        }
        $endDate = $request->request->get('endDate'); // Získá hodnotu 'endDate'
        if (!$endDate) {
            $endDate = '2025-05-15';
        }
        $boatId = intval($boatId);
        $startDate = new \DateTime($startDate);
        $endDate = new \DateTime($endDate);
        $terms = $rep->findByBoatStartEndDayAndLicenceType($boatId, $startDate, $endDate, false, true, false);
        return $this->render('na_palubu/sub/availBoatTerms.html.twig', ['terms' => $terms, 'noTermsTitle' => '<h4 class="h4-blue text-center">V zadaném termínu není žádná loď k dispozici. Zkuste změnit počet dní.</h4>']);
    }

    /**
     * @Route("/test/image", name="image_mask")
     */
    public function convertImage(\App\Repository\NaPalubuOrderRepository $or): Response {
        $order = $or->find(1);

        $orderFact = $this->getOrderFactory($order);
        echo($orderFact->getBoatTitulkaW100MaskName());
        return new Response('Hotovo – obrázek byl zmenšen a maska aplikována.');
    }

    /**
     * @Route("/test/protesty", name="protesty")
     * @return Response
     */
    public function testPage(\App\Repository\NaPalubuOrderTermRepository $otr, \App\Repository\NaPalubuOrderRepository $or, OrderService $os, \App\Service\NebrichSPZ_API $spzApi): Response {
        /* $term = $otr->find(2379);
          $order = $or->find(349);
          $of = $this->getOrderFactory($order);
          $os->informBeforeStartCruise($order);
          return new Response('cena se slevou ' . $term->getPrize(true) .
          '<br/>' . $of->getTotalPrizeIncludeDiscount()
          . '<br/>sleva: ' . $term->getPercentDiscount()
          . '<br/> sleva kapitana: ' . $order->getRelation()->getUserDiscount()->getValue()
          . '<br/>je to lastminute: ' . $term->isLastOrFirstMinute());
         */
        $order = $or->find(322);
        $response = $spzApi->AddVehicleByDates('SPZ1234', 'nazev lodi', new \DateTime(), new \DateTime('+1 day'));
        var_dump($response);
        echo $order->getTerm()->getDateFrom()->format('d.m.Y');
        if ($order->getTerm()->startInCurrentWeek()){
            echo ' Je to tento tyden</br>';
        } else {
            echo ' Neni to tento tyden</br>';
        }
        $konecTydne = new \DateTime('sunday this week 23:59:59');
        $weekStart = new \DateTime('monday this week 00:00:00');
        echo $weekStart->format('d.m.Y');
        
        $orders = $or->findOrdersStartsNextWeek();
        if ($orders) {
            $orderFact = $this->getOrderFactory($orders[0]);
        } else {
            $orderFact = null;
        }

        $weekDates = $or->findOrdersStartsNextWeek(true);
        $orders = $or->GetOrdersStartsBetweenDates($weekStart, $konecTydne);
        //$os->sendUpcomingCruisesInfo($orders, $weekDates[0], $weekDates[1]);
        return $this->render('emails/operator_summary_terms.html.twig', ['orders' => $orders, 'orderFact' => $orderFact]);
    }

    /**
     * @Route("/vop/render", name="vop_render")
     * @return Response
     */
    public function generateVOPHtml(): Response {
        //$this->SnapyPdf->generate($this->UrlGenerator->generate('contract_html', ['id' => $this->order->getId()], UrlGeneratorInterface::ABSOLUTE_URL), $this->getContractFullName());
        return $this->render('documents/voppmp.html.twig', ['useNavbar' => false]);
    }

    /**
     * @Route("/deposit/confirm", name="deposit_confirm_render")
     * @return Response
     */
    public function depositConfirmationEmailHtml(\App\Repository\NaPalubuOrderRepository $or): Response {
        $order = $or->find(309);
        $orderFact = $this->getOrderFactory($order);
        return $this->render('emails/deposit_confirmation.html.twig', ['order' => $order, 'orderFact' => $orderFact, 'paymentPercentage' => 50]);
    }
    
    /**
     * @Route("/crew-list/{hash}", name="crew_list", defaults={"hash"=null})
     * @param \App\Repository\NaPalubuOrderRepository $rep
     * @return Response
     */
    public function crewList($hash, \App\Repository\NaPalubuOrderRepository $rep, \App\Service\OrderHasher $oh, OrderService $os): Response {
        if (!$hash){
            $hash = $oh->encode(349);
        }
        $id = $oh->decode($hash);
        $order = $rep->find($id);
        if (!$order) {
            $order = $rep->find(1);
        }
        $orderFact = $this->getOrderFactory($order);
        //return new Response("cena terminu vcetne slevy: " . $order->getTerm()->getPrize(true));
        $emailHtml = $this->renderView('crew-list/crew-list.html.twig', ['order' => $order, 'orderFact' => $orderFact, 'gender' => $os->GetGenderByOrder($order)]);
        $inliner = new CssToInlineStyles();
        $inlinedHtml = $inliner->convert($emailHtml, '');
        //return new Response($emailHtml);
        return new Response($inlinedHtml);
    }
}
