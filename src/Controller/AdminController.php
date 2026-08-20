<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\RouterInterface;
use App\Entity\NaPalubuUploadedFile;
use App\Entity\NaPalubuOrderPayment;
use App\Service\OrderFactoryService;
use App\Service\OrderService;

class AdminController extends AbstractController {

    private $session;
    private $router;
    private \App\Repository\NaPalubuBoatRepository $br;
    private \App\Service\OrderFactoryService $ofs;

    public function __construct(SessionInterface $session, RouterInterface $router, \App\Repository\NaPalubuBoatRepository $rep, OrderFactoryService $ofs) {
        $this->session = $session;
        $this->router = $router;
        $this->br = $rep;
        $this->ofs = $ofs;
    }

    public function onKernelRequest(RequestEvent $event) {
        $request = $event->getRequest();
        if ($request->isMethod('GET')) {
            $route = $request->attributes->get('_route');
            if ($route) {
                $this->session->set('previous_route', $route);
            }
        }
    }

    /**
     * @Route("/admin/", name="app_admin")
     */
    public function index(): Response {
        return $this->render('admin/admin_layout.html.twig', [
                    'controller_name' => 'AdminController',
        ]);
    }

    /**
     * @Route("/admin/users", name="app_users")
     */
    public function users(\App\Repository\UserRepository $ur): Response {
        $users = $ur->createQueryBuilder('u')->where('u.roles LIKE :role')
                ->setParameter('role', '%ROLE_ADMIN%')
                ->getQuery()
                ->getResult();
        return $this->render('admin/admin_users.html.twig', [
                    'users' => $users
        ]);
    }

    /**
     * @Route("/admin/customers", name="app_customers")
     */
    public function customers(\App\Repository\UserRepository $ur): Response {
        $users = $ur->createQueryBuilder('u')->where('u.roles NOT LIKE :role OR u.roles NOT LIKE :role2')
                ->setParameter('role', '%ROLE_ADMIN%')
                ->setParameter('role2', '%ROLE_SUPER_ADMIN%')
                ->getQuery()
                ->getResult();
        return $this->render('admin/admin_customers.html.twig', [
                    'users' => $users
        ]);
    }

    /**
     * @Route("/admin/dialog_preview", name="popup_testing")
     */
    public function GetDialogPreview(Request $request, \App\Service\NaPalubuUI $ui): Response {
        $htmlContObj = $request->get('data');
        return new Response('<style type="text/css">   @import url("/css/style.css"); </style>' . $ui->ShowModalDialog($htmlContObj, true));
    }

    /**
     * @Route("/admin/popup", name="popup_settings")
     */
    public function homepagePopUp(Request $request, \App\Repository\NaPalubuDynamicHtmlContentRepository $rep, ManagerRegistry $reg): Response {
        $htmlContObj = $rep->findOneByName('main_popup');
        $content = '';
        $form = $this->createForm(\App\Entity\NaPalubuDynamicHtmlContent::class, $htmlContObj);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values
            // but, the original `$task` variable has also been updated
            $mgr = $reg->getManager();
            $data = $form->getData();
            /*            if ($form->get('showContent')->getData() === true) {
              $data->setShowContent(true);
              } else {
              $data->setShowContent(false);
              } */
            $mgr->persist($data);
            $mgr->flush();
            //$htmlContObj->setHtmlContent($data['htmlContent']);
            //$htmlContObj->setShowContent($data['showContent']);
            // ... perform some action, such as saving the task to the database

            $htmlContObj = $data;
            //return $this->redirectToRoute('popup_settings');
        }
        if ($htmlContObj) {
            $content = $htmlContObj->getHtmlContent();
        }
        return $this->render('admin/admin_popup.html.twig', [
                    'content' => $content,
                    'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/admin/need_to_know/edit/{id}", name="admin_needToKnow_edit")
     */
    public function goodToKnowEdit(string $id, \App\Repository\NaPalubuDobreVedetContentRepository $rep, Request $request, ManagerRegistry $reg): Response {
        $cont = $rep->find($id);
        $form = $this->createForm(\App\Entity\NaPalubuDobreVedetContent::class, $cont);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $mgr = $reg->getManager();
            $data = $form->getData();
            $mgr->persist($data);
            $mgr->flush();
            return $this->redirectToRoute('admin_needToKnow');
        }
        return $this->render('admin/admin_good_to_know_new.html.twig', [
                    'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/admin/need_to_know/delete/{id}", name="admin_needToKnow_delete")
     * @param type $id
     * @return Response
     */
    public function goodToKnowDelete($id, \App\Repository\NaPalubuDobreVedetContentRepository $rep): Response {
        $item = $rep->find($id);
        if ($item) {
            $rep->remove($item, true);
            $this->addFlash('info', 'Smazán příspěvek č.' . $id . '.');
        }
        return $this->redirectToRoute('admin_needToKnow');
    }

    /**
     * @Route("/admin/need_to_know/new", name="admin_needToKnow_new")
     */
    public function goodToKnowNew(Request $request, \App\Repository\NaPalubuDobreVedetContentRepository $rep, ManagerRegistry $reg) {
        $cont = new \App\Entity\NaPalubuDobreVedetContent();
        $form = $this->createForm(\App\Entity\NaPalubuDobreVedetContent::class, $cont);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $mgr = $reg->getManager();
            $data = $form->getData();
            $mgr->persist($data);
            $mgr->flush();
            return $this->redirectToRoute('admin_needToKnow');
        }
        return $this->render('admin/admin_good_to_know_new.html.twig', [
                    'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/admin/need_to_know", name="admin_needToKnow")
     * @param \App\Repository\NaPalubuDobreVedetContentRepository $nk
     * @return type
     */
    public function goodToKnow(Request $request, \App\Repository\NaPalubuDobreVedetContentRepository $nk) {
        $form = $this->createFormBuilder()
                ->add('type', ChoiceType::class, \App\Entity\NaPalubuDobreVedetContent::getTypeChoiceItems())
                ->add('submit', SubmitType::class)
                ->getForm();
        $form->handleRequest($request);
        $typeNum = 1;
        if ($form->isSubmitted() && $form->isValid()) {
            $typeNum = $form->getData()['type'];
        }
        $items = $nk->findAllByType($typeNum);
        return $this->render('admin/admin_good_to_know.html.twig', [
                    'form' => $form->createView(),
                    'items' => $items
        ]);
    }

    /**
     * @Route("/admin/harbours", name="admin_harbours")
     */
    public function harbours(\App\Repository\NaPalubuHarbourRepository $hr): Response {
        $harbours = $hr->findAll();
        return $this->render('admin/admin_harbours.html.twig', [
                    'harbours' => $harbours
        ]);
    }

    /**
     * @Route("/admin/boats", name="admin_boats")
     */
    public function boats(\App\Repository\NaPalubuBoatRepository $br): Response {
        $boats = $br->findAll();
        return $this->render('admin/admin_boats.html.twig', [
                    'boats' => $boats
        ]);
    }

    /**
     * @Route("/admin/boat/new", name="admin_boat_new")
     * @return Response
     */
    public function newBoat(Request $request, ManagerRegistry $reg): Response {
        $boat = new \App\Entity\NaPalubuBoat();
        $form = $this->createForm(\App\Entity\NaPalubuBoat::class, $boat);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $mgr = $reg->getManager();
            $data = $form->getData();
            if (!$data->getPrizeList()) {
                $pl = new \App\Entity\NaPalubuPriceList();
                $pl->setPrizeFrom(' ');
                $mgr->persist($pl);
                $data->setPrizeList($pl);
            }
            $data->setOrderNum($this->getBoatOrderNextOrderNumIncrement());
            $mgr->persist($data);
            $mgr->flush();
            return $this->redirectToRoute('admin_boats');
        }
        return $this->render('admin/admin_boat_new.html.twig', [
                    'form' => $form->createView()
        ]);
    }

    private function getBoatOrderNextOrderNumIncrement(): int {
        return $this->br->getNextBoatOrderNum();
    }

    /**
     * @Route("/admin/files/browse", name="admin_files_browse")
     * @return Response
     */
    public function IndexFiles(Filesystem $fs, ManagerRegistry $reg, \App\Repository\NaPalubuUploadedFileRepository $rep): Response {
        $finder = new \Symfony\Component\Finder\Finder();
        $finder->files()->in($this->getFileUploadDirectory($fs, '/public/images'));
        $output = '';
        $mgr = $reg->getManager();
        foreach ($finder as $file) {
            $existsFile = $rep->findBy(['filePath' => $file]);
            if (!$existsFile) {
                $npfu = new NaPalubuUploadedFile();
                $npfu->setFilePath(str_replace("\\", "/", $file));
                $npfu->setHash(uniqid());
                $mgr->persist($npfu);
            }
        }
        $mgr->flush();
        return $this->json('ok');
    }

    /**
     * @Route("/admin/boat/detail/{id}/{tabId}", name="admin_boat_detail")
     */
    public function boatDetail(int $id, Request $request, \App\Repository\NaPalubuBoatRepository $rep, ManagerRegistry $reg, \App\Repository\NaPalubuBoatEquipmentRepository $equipRep, \App\Service\NaPalubuBoatService $bs, \App\Repository\NaPalubuUploadedFileRepository $ufr, FileSystem $fs, int $tabId = 1): Response {
        $boat = $rep->find($id);
        $form = $this->createForm(\App\Entity\NaPalubuBoat::class, $boat);
        $mgr = $reg->getManager();
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $mgr->persist($data);
            $mgr->flush();
            $this->addFlash('info', 'Loď byla aktualizována.');
        }
        $equip = new \App\Entity\NaPalubuBoatEquipment();
        $boatEquipForm = $this->createForm(\App\Entity\NaPalubuBoatEquipment::class, $equip, ['type' => \App\Entity\NaPalubuBoatEquipment::TYPE_BOAT_EQUIPMENT, 'attr' => ['id' => 'boatEquipForm']]);
        $boatEquipForm->handleRequest($request);
        if ($boatEquipForm->has('save' . \App\Entity\NaPalubuBoatEquipment::TYPE_BOAT_EQUIPMENT) && $boatEquipForm->isSubmitted() && $boatEquipForm->isValid()) {
            $data = $boatEquipForm->getData();
            $mgr->persist($data);
            $boat->addEquipment($data);
            $mgr->persist($boat);
            $mgr->flush();
            $this->addFlash('info', 'Vybavení přidáno');
        }
        $kitchenEquipForm = $this->createForm(\App\Entity\NaPalubuBoatEquipment::class, $equip, ['type' => \App\Entity\NaPalubuBoatEquipment::TYPE_KITCHEN_EQUIPMENT, 'attr' => ['id' => 'kitchenEquipForm']]);
        $kitchenEquipForm->handleRequest($request);
        if ($kitchenEquipForm->has('save' . \App\Entity\NaPalubuBoatEquipment::TYPE_KITCHEN_EQUIPMENT) && $kitchenEquipForm->isSubmitted() && $kitchenEquipForm->isValid()) {
            $data = $kitchenEquipForm->getData();
            $mgr->persist($data);
            $boat->addEquipment($data);
            $mgr->persist($boat);
            $mgr->flush();
            $this->addFlash('info', 'Vybavení přidáno');
        }
        $boatDescriptionForm = $this->createForm(\App\Entity\NaPalubuBoatEquipment::class, $equip, ['type' => \App\Entity\NaPalubuBoatEquipment::TYPE_DESCRIPTION]);
        $boatDescriptionForm->handleRequest($request);
        if ($boatDescriptionForm->has('save' . \App\Entity\NaPalubuBoatEquipment::TYPE_DESCRIPTION) && $boatDescriptionForm->isSubmitted() && $boatDescriptionForm->isValid()) {
            $data = $boatDescriptionForm->getData();
            $mgr->persist($data);
            $boat->addEquipment($data);
            $mgr->persist($boat);
            $mgr->flush();
            $this->addFlash('info', 'Vybavení přidáno');
        }
        $techForm = $this->createForm(\App\Entity\NaPalubuBoatEquipment::class, $equip, ['type' => \App\Entity\NaPalubuBoatEquipment::TYPE_TECHNICAL_SPECIFICATION]);
        $techForm->handleRequest($request);
        if ($techForm->has('save' . \App\Entity\NaPalubuBoatEquipment::TYPE_TECHNICAL_SPECIFICATION) && $techForm->isSubmitted() && $techForm->isValid()) {
            $data = $techForm->getData();
            $mgr->persist($data);
            $boat->addEquipment($data);
            $mgr->persist($boat);
            $mgr->flush();
            $this->addFlash('info', 'Vybavení přidáno');
        }

        $fileForm = $this->createForm(\App\Form\ImageUploadFormType::class);
        $fileForm->handleRequest($request);
        if ($fileForm->has('submitImages') && $fileForm->isSubmitted() && $fileForm->isValid()) {
            $this->UploadBoatPhoto($boat->getId(), $fs, $ufr, $fileForm);
        }

        $prizeListForm = $this->createForm(\App\Entity\NaPalubuPriceList::class, $boat->getPrizeList());
        $prizeListForm->handleRequest($request);
        if ($prizeListForm->has('savePrizeList') && $prizeListForm->isSubmitted() && $prizeListForm->isValid()) {
            $prizeList = $prizeListForm->getData();
            $boat->setPrizeList($prizeList);
            $mgr->persist($prizeList);
            $mgr->persist($boat);
            $mgr->flush();
            $this->addFlash('info', 'Ceník úspěšně uložen.');
        }
        $termForm = $this->createForm(\App\Form\NaPalubuOrderTermType::class);
        $termForm->handleRequest($request);
        //$terms = 

        if ($termForm->has('submitTerm') && $termForm->isSubmitted() && $termForm->isValid()) {
            $term = $termForm->getData();
            $term->setBoat($boat);
            $term->setOccupied(false);
            $term->setIsLastMinute(false);
            $mgr->persist($term);
            $mgr->flush();
            $this->addFlash('info', 'Termín úspěšně uložen.');
        }

        $addServsForm = $this->createForm(\App\Form\AdditionalServicesFormType::class, $boat);
        $addServsForm->handleRequest($request);

        if ($addServsForm->has('submitAddServices') && $addServsForm->isSubmitted() && $addServsForm->isValid()) {
            foreach ($addServsForm->getData() as $srv) {
                var_dump($srv);
            }
            $mgr->persist($addServsForm->getData());
            $mgr->flush();
        }

        $this->session->set('previous_route', '/admin/boat/detail/' . $id . '/' . $tabId);
        return $this->render('admin/admin_boat_detail.html.twig', [
                    'boat' => $boat,
                    'form' => $form->createView(),
                    'boatEquipForm' => $boatEquipForm->createView(),
                    'activatedTab' => $tabId,
                    'boatEquips' => $boat->getBoatEquipments(),
                    'kitchenEquipForm' => $kitchenEquipForm->createView(),
                    'kitchenEquips' => $boat->getKitchenEquipments(),
                    'boatDescriptions' => $boat->getBoatDescriptionEquipments(),
                    'boatDescriptionForm' => $boatDescriptionForm->createView(),
                    'technicalEquips' => $boat->getBoatTechnicalEquipments(),
                    'techEquipForm' => $techForm->createView(),
                    'boatImages' => $bs->getBoatImages($boat),
                    'imagesForm' => $fileForm->createView(),
                    'prizeListForm' => $prizeListForm->createView(),
                    'termForm' => $termForm->createView(),
                    'terms' => $boat->getNaPalubuOrderTerms(),
                    'addServices' => $boat->getAditionallServices(),
                    'addServicesForm' => $addServsForm->createView()
        ]);
    }

    /**
     * @Route("/admin/boat/photo/delete/{hash}/{boatId}", name="admin_delete_boat_photo")
     */
    public function deleteFile(string $hash, int $boatId, FileSystem $fs, \App\Repository\NaPalubuUploadedFileRepository $rep) {
        $npfu = $rep->findBy(['hash' => $hash]);
        if ($npfu) {
            $npfu = $npfu[0];
            $name = $npfu->getFilePath();
            $fs->remove($name);
            $rep->remove($npfu, true);
            return $this->redirect('/admin/boat/detail/' . $boatId . '/2');
        }
        return $this->redirect($this->session->get('previous_route'));
    }

    /**
     * @Route("/admin/delete/order/{orderId}", name="admin_delete_order")
     */

    public function deleteOrder(int $orderId, \App\Repository\NaPalubuOrderRepository $or, Filesystem $fs, OrderService $os) {
        $order = $or->find($orderId);
        if ($order) {
            $order->setState('canceled');
            $order->getTerm()->setOccupied(false);
            $or->add($order, true);
            
            $of = $this->ofs->getOrderFactory($order);
            $os->cancelOrderNonPayedReason($order);
            $orderDir = $of->getOrderDirectory();
            $fs->remove($orderDir);
            $or->remove($order, true);
            $this->addFlash('info', 'Objednávka byla zrušena, termín je znovu dostupný.');
        } else {
            $this->addFlash('error', 'Nenalezena objednávka.');
        }
        return $this->redirect('/admin/orders');
    }
    
    /**
     * @Route("/admin/cancel/order/{orderId}", name="admin_cancel_order")
     */

    public function cancelOrder(int $orderId, \App\Repository\NaPalubuOrderRepository $or, Filesystem $fs, OrderService $os) {
        $order = $or->find($orderId);
        if ($order) {
            $order->setState('canceled');
            $order->getTerm()->setOccupied(false);
            $or->add($order, true);
            
            $os->cancelPayedOrder($order);
            $this->addFlash('info', 'Objednávka byla zrušena, termín je znovu dostupný.');
        } else {
            $this->addFlash('error', 'Nenalezena objednávka.');
        }
        return $this->redirect('/admin/orders');
    }

    /**
     * @Route("/admin/boat/equipment/delete/{id}/{boatId}", name="admin_delete_boat_equipment")
     */
    public function deleteBoatEquipment(int $id, int $boatId, \App\Repository\NaPalubuBoatEquipmentRepository $rep, \App\Repository\NaPalubuBoatRepository $boatRep, ManagerRegistry $reg) {
        $equip = $rep->find($id);
        $boat = $boatRep->find($boatId);
        $mgr = $reg->getManager();
        if ($equip && $boat) {
            $boat->removeEquipment($equip);
            $mgr->persist($boat);
            $mgr->flush();
        }
        return $this->redirect($this->session->get('previous_route'));
    }

    /**
     * @Route("/admin/boat/term/delete/{id}/{boatId}", name="admin_delete_boat_term")
     */
    public function deleteBoatTerm(int $id, int $boatId, \App\Repository\NaPalubuOrderTermRepository $rep, \App\Repository\NaPalubuBoatRepository $boatRep, ManagerRegistry $reg) {
        $term = $rep->find($id);
        $boat = $boatRep->find($boatId);
        $mgr = $reg->getManager();
        if ($term && $boat) {
            $boat->removeNaPalubuOrderTerm($term);
            $mgr->persist($boat);
            $mgr->flush();
        }
        return $this->redirect($this->session->get('previous_route'));
    }

    /**
     * @Route("/admin/orders", name="admin_orders")
     */
    public function orders(\App\Repository\NaPalubuOrderRepository $or): Response {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        $orders = $user->getNaPalubuOrders();
        if ($user->IsSuperAdmin() || $user->IsOrdersAdmin()) {
            $orders = $or->findBy([], ['dateCreated' => 'DESC']);
        } else {
            $orders = $or->GetOnOperator($user->getId());
        }
        return $this->render('admin/admin_orders.html.twig', [
                    'orders' => $orders
        ]);
    }

    /**
     * @Route("/admin/order/{id}/{tabId}", name="admin_order_detail")
     */
    public function order($id, $tabId, \App\Repository\NaPalubuOrderRepository $or, Request $request, ManagerRegistry $reg, OrderFactoryService $ofs, OrderService $orderServ): Response {
        $user = $this->getUser();
        $order = $or->find($id);

        if (!$order) {
            $this->addFlash('error', 'Objednávka ' . $id . ' neexistuje.');
            return $this->redirectToRoute('admin_orders');
        }

        $orderUser = $order->getRelation();

        if ($user->IsAdmin() !== true) {
            $this->addFlash('error', 'Nemáte oprávnění k zobrazení této objednávky.');
            return $this->redirectToRoute('admin_orders');
        }
        $mgr = $reg->getManager();
        $payment = new NaPalubuOrderPayment();
        $payment->setNaPalubuOrder($order);
        $payment->setDate(new \DateTime());
        $payment->setVariableSymbol($order->getOrderNumber(false));
        if ($order->PaidByNow() == 0) {
            $payment->setPrize($order->getPrize() / 2);
        } else {
            $payment->setPrize($order->RemainsPay());
        }
        $paymentForm = $this->createForm(\App\Form\NaPalubuOrderPaymentType::class, $payment);
        $paymentForm->handleRequest($request);
        if ($paymentForm->has('savePayment') && $paymentForm->isSubmitted() && $paymentForm->isValid()) {
            $mgr->persist($payment);
            $order->addPayment($payment);
            $mgr->persist($order);
            $mgr->flush();
            $orderServ->confirmDeposit($order);
            if ($order->getTerm()->startInCurrentWeek()){
                $orderServ->sendUpcomingCruisesThisWeekInfo();
            }
            $this->addFlash('info', 'Platba úspěšně přidána.');
        }

        $orderFactory = $ofs->getOrderFactory($order);

        return $this->render('admin/admin_order.html.twig', [
                    'order' => $order,
                    'activatedTab' => $tabId,
                    'paymentForm' => $paymentForm->createView(),
                    'orderFact' => $orderFactory
        ]);
    }

    /**
     * @Route("/admin/news", name="admin_news")
     * @return type
     */
    public function news(\App\Repository\NaPalubuNewsRepository $nr) {
        $items = $nr->findAll();
        return $this->render('admin/admin_news.html.twig', [
                    'items' => $items
        ]);
    }

    /**
     * @Route("/admin/news/new", name="admin_news_new")
     */
    public function newsNew(Request $request, \App\Repository\NaPalubuNewsRepository $rep, ManagerRegistry $reg, Filesystem $fs) {
        $cont = new \App\Entity\NaPalubuNews();
        $form = $this->createForm(\App\Entity\NaPalubuNews::class, $cont);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $newFilePath = $this->getNewFilePathFromFileForm($fs, $form, 'ImagePath', '/public/images/actualities');
            $mgr = $reg->getManager();
            $data = $form->getData();
            $data->setDateCreation(new \DateTime('now', new \DateTimeZone('Europe/Prague')));
            $data->setImagePath($newFilePath);
            $mgr->persist($data);
            $mgr->flush();
            return $this->redirectToRoute('admin_news');
        }
        return $this->render('admin/admin_news_new.html.twig', [
                    'form' => $form->createView(),
                    'edit' => false
        ]);
    }

    public function getNewFilePathFromFileForm(Filesystem $fs, $form, $formFieldName, $fileDirectory = '/public/images/actualities'): string {
        $newFilePath = '';
        /** @var UploadedFile $uploadedFile */
        $uploadedFile = $form->get($formFieldName)->getData();
        if ($uploadedFile) {
            $destination = $this->getParameter('kernel.project_dir') . $fileDirectory;
            $newFileName = uniqid() . $uploadedFile->getClientOriginalName();
            $newFilePath = $uploadedFile->move($destination, $newFileName);
            $newFilePath = $fs->makePathRelative($destination, $this->getParameter('kernel.project_dir') . '/public') . $newFileName;
        }
        return $newFilePath;
    }

    public function getFileUploadDirectory(FileSystem $fs, $destinationDir): string {
        $destination = $this->getParameter('kernel.project_dir') . '/' . $destinationDir;
        return $fs->makePathRelative($destination, $this->getParameter('kernel.project_dir') . '/public');
    }

    /**
     * @Route("/admin/boat/photo/upload/{boatId}", name="admin_boat_photo_upload")
     */
    public function UploadBoatPhoto($boatId, Filesystem $fs, \App\Repository\NaPalubuUploadedFileRepository $rep, $form): Response {
        $result = $this->UploadFiles($fs, 'public/images/boats/' . $boatId, $rep, $form);
        $this->addFlash('info', $result);
        return $this->redirectToRoute('admin_boat_detail', ['id' => $boatId, 'tabId' => 2]);
    }

    public function UploadFiles(FileSystem $fs, $destination, \App\Repository\NaPalubuUploadedFileRepository $rep, $form) {
        $files = $form->get('images')->getData(); // 'images' je název inputu ve formuláři
        $titulka = $form->get('titulka')->getData();
        $result = '';
        if (!is_array($files)) {
            $files = [$files];
        }
        $destination = $this->getFileUploadDirectory($fs, $destination);

        foreach ($files as $file) {
            /** @var UploadedFile $file */
            try {
                $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $originalFilename;
                $newFilename = $safeFilename . '-' . uniqid() . '.' . $file->guessExtension();
                // Nahrát soubor do specifikovaného adresáře
                $file->move($destination, $newFilename);
                $npuf = new NaPalubuUploadedFile();
                $npuf->setFilePath($destination . $newFilename);
                $npuf->setHash(uniqid());
                $rep->add($npuf, true);
                $result = 'Fotky byly nahrány';
            } catch (FileException $e) {
                // ... zpracovat výjimku, pokud se nahrání nepovede
                return "Error uploading file";
            }
        }
        if ($titulka) {
            $file = $titulka;
            try {
                $newFilename = 'titulka.' . $file->guessExtension();
                $newFilePath = $destination . $newFilename;
                // Nahrát soubor do specifikovaného adresáře
                if ($fs->exists($newFilePath)) {
                    $fs->remove($newFilePath);
                    $npuf = $rep->findBy(['filePath' => $newFilePath]);
                    if ($npuf) {
                        $npuf = $npuf[0];
                    }
                } else {
                    $npuf = new NaPalubuUploadedFile();
                }
                $file->move($destination, $newFilename);
                $npuf->setFilePath($destination . $newFilename);
                $npuf->setHash(uniqid());
                $rep->add($npuf, true);
            } catch (FileException $e) {
                // ... zpracovat výjimku, pokud se nahrání nepovede
                return "Error uploading file";
            }
        }

        return $result;
    }

    /**
     * @Route("/admin/news/delete/{id}", name="admin_news_delete")
     * @param type $id
     * @return Response
     */
    public function newsDelete($id, \App\Repository\NaPalubuNewsRepository $rep): Response {
        $item = $rep->find($id);
        if ($item) {
            $rep->remove($item, true);
            $this->addFlash('info', 'Smazán příspěvek č.' . $id . '.');
        }
        return $this->redirectToRoute('admin_news');
    }

    /**
     * @Route("/admin/news/edit/{id}", name="admin_news_edit")
     */
    public function newsEdit(string $id, \App\Repository\NaPalubuNewsRepository $rep, Request $request, ManagerRegistry $reg, Filesystem $fs): Response {
        $cont = $rep->find($id);
        $form = $this->createForm(\App\Entity\NaPalubuNews::class, $cont, ['edit_mode' => true]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $newFilePath = $this->getNewFilePathFromFileForm($fs, $form, 'ImagePath', '/public/images/actualities');
            $data = $form->getData();
            if (!empty($newFilePath)) {
                $data->setImagePath($newFilePath);
            }
            $mgr = $reg->getManager();

            $mgr->persist($data);
            $mgr->flush();
            return $this->redirectToRoute('admin_news');
        }
        return $this->render('admin/admin_news_new.html.twig', [
                    'form' => $form->createView(),
                    'edit' => true
        ]);
    }

    /**
     * @Route("/admin/captain/courses", name="admin_captain_courses")
     */
    public function captainCourses(\App\Repository\NaPalubuCaptainCourseHTMLRepository $rep): Response {
        return $this->render('admin/admin_captain_courses.html.twig', [
                    'courses' => $rep->findAll()
        ]);
    }

    /**
     * @Route("/admin/captain/courses/edit/{id}", name="admin_courses_edit")
     */
    public function courseEdit(string $id, \App\Repository\NaPalubuCaptainCourseHTMLRepository $rep, Request $request, ManagerRegistry $reg, Filesystem $fs): Response {
        $cont = $rep->find($id);
        $form = $this->createForm(\App\Entity\NaPalubuCaptainCourseHTML::class, $cont, ['edit_mode' => true]);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $newFilePath = $this->getNewFilePathFromFileForm($fs, $form, 'Photo', '/public/images/content/courses');
            $data = $form->getData();
            if (!empty($newFilePath)) {
                $data->setPhoto($newFilePath);
            }
            $rep->add($data, true);
            return $this->redirectToRoute('admin_captain_courses');
        }
        return $this->render('admin/admin_courses_new.html.twig', [
                    'form' => $form->createView(),
                    'edit' => true
        ]);
    }

    /**
     * @Route("/admin/captain/courses/delete/{id}", name="admin_courses_delete")
     * @param type $id
     * @return Response
     */
    public function coursesDelete($id, \App\Repository\NaPalubuCaptainCourseHTMLRepository $rep): Response {
        $item = $rep->find($id);
        if ($item) {
            $rep->remove($item, true);
            $this->addFlash('info', 'Smazán příspěvek č.' . $id . '.');
        }
        return $this->redirectToRoute('admin_captain_courses');
    }

    /**
     * @Route("/admin/captain/courses/new", name="admin_courses_new")
     */
    public function coursesNew(Request $request, \App\Repository\NaPalubuCaptainCourseHTMLRepository $rep, Filesystem $fs) {
        $cont = new \App\Entity\NaPalubuCaptainCourseHTML();
        $form = $this->createForm(\App\Entity\NaPalubuCaptainCourseHTML::class, $cont);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $newFilePath = $this->getNewFilePathFromFileForm($fs, $form, 'Photo', '/public/images/content/courses');
            $data = $form->getData();
            $data->setPhoto($newFilePath);
            $rep->add($data, true);
            return $this->redirectToRoute('admin_captain_courses');
        }
        return $this->render('admin/admin_courses_new.html.twig', [
                    'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/admin/lastminute/add", name="admin_lastminute_add")
     * @return Response
     */
    public function addLastMinute(Request $request, \App\Repository\NaPalubuOrderTermRepository $rep): Response {
        $data['status'] = false;
        $percent = $request->request->get('percentValue');
        $termId = $request->request->get('termId');
        $term = $rep->find($termId);
        if ($term) {
            $term->setPercentDiscount($percent);
            $term->setIsLastMinute(true);
            $rep->add($term, true);
            $data['status'] = true;
        }
        return $this->json($data);
    }

    /**
     * @Route("/admin/addservice/add", name="admin_add_services_new")
     * @param Request $request
     * @return Response
     */
    public function addNewAdditionalService(Request $request, FileSystem $fs, \App\Repository\NaPalubuAdditionalServiceRepository $rep): Response {
        //$srv = \App\Entity\NaPalubuAdditionalService();
        $form = $this->createForm(\App\Form\AdditionalServiceFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newFilePath = $this->getNewFilePathFromFileForm($fs, $form, 'photo', '/public/images/Sluzby');
            $data = $form->getData();
            $data->setPhoto($newFilePath);
            $rep->add($data, true);

            $this->addFlash('info', 'Doplňková služba byla přidána');
        }
        return $this->render('admin/admin_add_service_add.html.twig', [
                    'form' => $form->createView()
        ]);
    }

    /**
     * @Route("/admin/addservices", name="admin_add_services")
     * @param Request $request
     * @return Response
     */
    public function additionalServices(Request $request, \App\Repository\NaPalubuAdditionalServiceRepository $asr): Response {
        return $this->render('admin/admin_add_service.html.twig',
                        ['services' => $asr->findAll()]);
    }

    /**
     * @Route("/admin/discount/add", name="admin_add_discount")
     * @param Request $request
     * @return Response
     */
    public function addUserDiscount(Request $request, \App\Repository\UserDiscountRepository $udr, \App\Repository\NaPalubuUserRepository $ur): Response {
        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $count = (int) $request->request->get('count');

            $ud = $udr->getByOrderCount($count);
            $user = $ur->findOneBy(['email' => $email]);
            if ($user) {
                $user->setUserDiscount($ud);
                $ur->add($user, true);
                $this->addFlash('info', 'Přidána věrnostní sleva ' . $ud->getName() . ' - ' . $ud->getValue() . ' %.');
            } else {
                $this->addFlash('error', 'Uživatel ' . $email . ' neexistuje.');
            }
        }
        return $this->render('admin/admin_discount_add.html.twig');
    }
}
