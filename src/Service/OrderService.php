<?php

namespace App\Service;

use \App\Repository\NaPalubuOrderRepository;
use App\Repository\NaPalubuOrderTermRepository;
use App\Entity\NaPalubuOrder;
use App\Service\MailService;
use Twig\Environment;
use Symfony\Component\Mime\Email;
use Defr\QRPlatba\QRPlatba;
use App\Entity\NaPalubuOrderTerm;
use Knp\Snappy\Pdf as KnpPdf;
use Symfony\Component\HttpFoundation\RequestStack;
use App\Service\AssetEncryptionService;

/**
 * Description of OrderService
 *
 * @author Dell
 */
class OrderService {

    private NaPalubuOrderRepository $orep;
    private MailService $mail;
    private Environment $twig;
    private QRPlatba $qr;
    private NaPalubuOrderTermRepository $otrep;
    private \Symfony\Component\HttpKernel\KernelInterface $kernel;
    private KnpPdf $pdf;
    private \Symfony\Component\Routing\Generator\UrlGeneratorInterface $urlGen;
    private RequestStack $requestStack;
    private AssetEncryptionService $aes;
    private OrderHasher $oh;

    public const ORDER_STATE_CANCEL = 'canceled';
    public const ORDER_STATE_UNPAYED = 'Nezaplaceno';
    public const ORDER_STATE_ACTIVE = 'Aktivní';
    public const ORDER_MAIL_STATE_CONFIRMED = 1;
    public const ORDER_MAIL_STATE_UNPAYED = 2;
    public const ORDER_MAIL_STATE_CANCELED = 3;
    public const ORDER_MAIL_STATE_INFORMED = 4;
    public const ORDER_MAIL_STATE_CANCELED_PAYED = 5;
    public const ORDER_MAIL_STATE_FULLY_PAYED = 6;
    public const ORDER_MAIL_STATE_SECOND_PAYMENT_INFO = 7;

    public function __construct(NaPalubuOrderRepository $rep, MailService $ms, Environment $twig, QRPlatba $qr, NaPalubuOrderTermRepository $otrep, \Symfony\Component\HttpKernel\KernelInterface $kernel, KnpPdf $pdf, \Symfony\Component\Routing\Generator\UrlGeneratorInterface $urlGen, RequestStack $rqs, AssetEncryptionService $aes, OrderHasher $oh) {
        $this->orep = $rep;
        $this->mail = $ms;
        $this->twig = $twig;
        $this->qr = $qr;
        $this->otrep = $otrep;
        $this->kernel = $kernel;
        $this->pdf = $pdf;
        $this->urlGen = $urlGen;
        $this->requestStack = $rqs;
        $this->aes = $aes;
        $this->oh = $oh;
    }

    public function completeOrder(NaPalubuOrder $order) {
        $order->setNumber($this->getNewOrderNum());
        $this->orep->add($order, true);

        $orderFact = $this->getOrderFactory($order);

        $order->setDiscount($orderFact->getDiscount());
        $order->setDiscountName($orderFact->getDiscountName());
        $this->orep->add($order, true);

        $invoicePdf = $orderFact->getDepositInvoice();

        $email = new Email();
        $emailTemplateName = $this->getNewOrderEmailTemplateName($order);
        $inlinedHtml = $this->getInlinedEmail('emails/' . $emailTemplateName, ['payBeforeDayCount' => 3, 'percentage' => 50, 'order' => $order, 'invoiceType' => 1, 'orderFact' => $orderFact], $orderFact);
        $email->subject('PŘEDBĚŽNÁ REZERVACE [' . $order->getOrderNumber() . ']')
                ->html($inlinedHtml)
                ->attach($invoicePdf, 'Zálohová faktura ' . $order->getOrderNumber() . '.pdf', 'application/pdf')
                ->addTo($order->getRelation()->getEmail())
                ->addBcc('info@napalubu.eu');
        $this->mail->sendEmail($email);
        $term = $order->getTerm();
        $this->setOrderTermOccupied($term);

        $mess = $order->getMessage();
        if ($mess && !empty($mess)) {
            $email = new Email();
            $email->subject('S objednávkou ' . $order->getOrderNumber() . ' přišla zpráva')
                    ->addTo('info@napalubu.eu')
                    ->text('Objednávka: ' . $order->getOrderNumber() . ' ' . $order->getBoat()->getName() . PHP_EOL .
                            'Jméno: ' . $order->getRelation()->getName() . PHP_EOL .
                            'Příjmení: ' . $order->getRelation()->getSurname() . PHP_EOL .
                            'Telefon: ' . $order->getRelation()->getPhone() . PHP_EOL . PHP_EOL .
                            'Zpráva: ' . $order->getMessage() . PHP_EOL .
                            '');
            $this->mail->sendEmail($email);
        }
        $this->SendUpcomingCruiseImmediatelly($order);
        $this->SendElevatorInfoImmediatelly($order);
    }

    public function getNewOrderEmailTemplateName(NaPalubuOrder $order): string {
        if ($order->isOrdered28DaysBefore()) {
            // Méně než 28 dní (včetně) nebo už plavba začala
            return 'new_full_order.html.twig';
        } else {
            // Více než 28 dní před plavbou
            return 'new_order.html.twig';
        }
    }

    public function confirmDeposit(NaPalubuOrder $order) {
        $orderFact = $this->getOrderFactory($order);
        $email = new Email();
        $template = 'emails/deposit_confirmation.html.twig';
        $paymentPercentage = 50;
        if ($order->PaidByNow() > 0) {
            $template = 'emails/deposit_confirmation.html.twig';
        }
        if ($order->RemainsPay() == 0) {
            $paymentPercentage = 100;
        }
        if ($order->isCanceled() || $order->isUnpaid()) {
            $order->getTerm()->setOccupied(true);
            $order->setState(OrderService::ORDER_STATE_ACTIVE);
            $this->orep->add($order, true);
        }
        if ($order->isFullyPaid()) {
            $template = 'emails/full_payment_confirmation.html.twig';
            $order->setSentEmailNumber(OrderService::ORDER_MAIL_STATE_FULLY_PAYED);
        }
        $inlinedHtml = $this->getInlinedEmail($template, ['order' => $order, 'orderFact' => $orderFact, 'paymentPercentage' => $paymentPercentage, 'gender' => $this->GetGenderByOrder($order)], $orderFact);
        $contractPdf = $orderFact->getContract();
        $vopPdf = $orderFact->getVOPPdf();
        $email->subject('POTVRZENÁ REZERVACE [' . $order->getOrderNumber() . ']')
                ->html($inlinedHtml)
                ->attach($contractPdf, 'Smlouva objednávka č.' . $order->getOrderNumber() . '.pdf', 'application/pdf')
                ->attach($vopPdf, 'Všeobecné obchodní podmínky.pdf', 'application/pdf')
                ->addTo($order->getRelation()->getEmail())
                ->addBcc('info@napalubu.eu');
        $this->mail->sendEmail($email);
    }

    public function cancelOrderNonPayedReason(NaPalubuOrder $order) {
        $order->setState(self::ORDER_STATE_UNPAYED);
        $order->setSentEmailNumber(self::ORDER_MAIL_STATE_CANCELED);
        $this->orep->add($order, true);
        $term = $order->getTerm();
        $term->setOccupied(false);
        $this->otrep->add($term, true);

        $email = new Email();
        $of = $this->getOrderFactory($order);
        $templateName = 'order_cancel.html.twig';
        $inlinedHtml = $this->getInlinedEmail('emails/' . $templateName, ['order' => $order, 'gender' => $this->GetGenderByOrder($order), 'orderFact' => $of], $of);
        $email->subject('STORNO REZERVACE [' . $order->getOrderNumber() . ']')
                ->html($inlinedHtml)
                ->addTo($order->getRelation()->getEmail())
                ->addBcc('info@napalubu.eu');
        $this->mail->sendEmail($email);
    }

    public function cancelPayedOrder(NaPalubuOrder $order) {
        $order->setState(self::ORDER_STATE_CANCEL);
        $order->setSentEmailNumber(self::ORDER_MAIL_STATE_CANCELED_PAYED);
        $this->orep->add($order, true);
        $term = $order->getTerm();
        $term->setOccupied(false);
        $this->otrep->add($term, true);

        $email = new Email();
        $of = $this->getOrderFactory($order);
        $templateName = 'order_cancel_with_payment.html.twig';
        $inlinedHtml = $this->getInlinedEmail('emails/' . $templateName, ['order' => $order, 'gender' => $this->GetGenderByOrder($order), 'orderFact' => $of], $of);
        $email->subject('STORNO REZERVACE [' . $order->getOrderNumber() . ']')
                ->html($inlinedHtml)
                ->addTo($order->getRelation()->getEmail())
                ->addBcc('info@napalubu.eu');
        $this->mail->sendEmail($email);
    }

    public function getNewOrderNum() {
        $last = $this->orep->getLastOrderOfCurrentYear();
        if ($last) {
            $num = $last->getNumber() + 1;
        } else {
            $num = 1;
        }
        return $num;
    }

    private function getOrderFactory(NaPalubuOrder $order): OrderFactory {
        return new OrderFactory($order, $this->qr, $this->twig, $this->kernel, $this->pdf, $this->urlGen, $this->aes);
    }

    private function getInlinedEmail(string $emailTemplatePath, array $emailParams, OrderFactory $of): string {
        $emailHtml = $this->twig->render($emailTemplatePath, $emailParams);
        $inliner = new \TijsVerkoyen\CssToInlineStyles\CssToInlineStyles();
        $cssFiles = ['/public/style/bootstrap/css/bootstrap.min.css',
            '/public/style/font-awesome/css/all.min.css',
            '/public/style/slick/slick/slick.css',
            '/public/style/slick/slick/slick-theme.css',
            '/public/css/potvrzeni-rezervace.css',
            '/public/css/mask.css'];
        return $inliner->convert($emailHtml, $of->getCSS($this->requestStack->getCurrentRequest()->getSchemeAndHttpHost(), $cssFiles));
    }

    /**
     * Označí daný termín a všechny překrývající termíny jako obsazené.
     *
     * @param NaPalubuOrderTerm $term Termín, který má být označen jako obsazený.
     *
     * Funkce nastaví stav obsazenosti na `true` pro zadaný termín a všechny překrývající
     * termíny pomocí metody `setOrderTermsOccupation`.
     */
    protected function setOrderTermOccupied(NaPalubuOrderTerm $term): void {
        $this->setOrderTermsOccupation($term, true);
    }

    /**
     * Označí daný termín a všechny překrývající termíny jako volné.
     *
     * @param NaPalubuOrderTerm $term Termín, který má být označen jako volný.
     *
     * Funkce nastaví stav obsazenosti na `false` pro zadaný termín a všechny překrývající 
     * termíny pomocí metody `setOrderTermsOccupation`.
     */
    protected function setOrderTermNotOccupied(NaPalubuOrderTerm $term): void {
        $this->setOrderTermsOccupation($term, false);
    }

    /**
     * Nastaví stav obsazenosti pro daný termín a všechny překrývající termíny.
     *
     * @param NaPalubuOrderTerm $term Termín, jehož obsazenost má být nastavena.
     * @param bool $occupied Určuje, zda má být termín označen jako obsazený (true) nebo volný (false).
     *
     * Funkce nastaví stav obsazenosti pro daný termín a uloží změny do databáze.
     * Dále vyhledá všechny překrývající termíny a nastaví jim stejný stav obsazenosti,
     * aby byla zajištěna konzistence obsazenosti mezi termíny se stejným datem.
     */
    private function setOrderTermsOccupation(NaPalubuOrderTerm $term, bool $occupied): void {
        // Nastavíme zadanému termínu příznak obsazenosti
        $term->setOccupied($occupied);

        // Uložíme změny pro tento termín do databáze pomocí repository
        $this->otrep->add($term, true);

        // Získáme termíny se stejným datem jako zadaný termín
        $terms = $this->otrep->getSameDateTerms($term);

        // Pokud existují další termíny se stejným datem, zpracujeme je
        if ($terms) {
            // Pro každý z nalezených termínů
            foreach ($terms as $termItem) {
                // Nastavíme příznak obsazenosti na stejnou hodnotu jako u původního termínu
                $termItem->setOccupied($occupied);

                // Uložíme změny pro tento termín do databáze
                $this->otrep->add($termItem, true);
            }
        }
    }

    public function GetGender($name, $surname): string {
        $gender = 'male';
        if (str_ends_with($surname, 'ová') || str_ends_with($surname, 'á')) {
            $gender = 'female';
        } else if (str_ends_with($name, 'a')) {
            $gender = 'female';
        }
        return $gender;
    }

    public function GetGenderByOrder(NaPalubuOrder $order): string {
        $name = $order->getRelation()->getName();
        $surname = $order->getRelation()->getSurname();
        return $this->GetGender($name, $surname);
    }

    public function informBeforeStartCruise(NaPalubuOrder $order): bool {
        $emailTemplateName = 'emails/order_second_payment.html.twig';
        $orderFact = $this->getOrderFactory($order);
        $email = new Email();
        $inlinedHtml = $this->getInlinedEmail($emailTemplateName, ['order' => $order, 'orderFact' => $orderFact, 'gender' => $this->GetGenderByOrder($order)], $orderFact);

        $email->subject('DOPLATEK REZERVACE [' . $order->getOrderNumber() . ']')
                ->html($inlinedHtml)
                ->addTo($order->getRelation()->getEmail())
                ->addBcc('info@napalubu.eu');
        $this->mail->sendEmail($email);
        $order->setSentEmailNumber(self::ORDER_MAIL_STATE_SECOND_PAYMENT_INFO);
        $this->orep->add($order, true);
        return true;
    }

    public function informAboutElevatorBeforeCruise(NaPalubuOrder $order): bool {
        $emailTemplateName = 'emails/elevator_info.html.twig';
        $orderFact = $this->getOrderFactory($order);
        $email = new Email();
        $inlinedHtml = $this->getInlinedEmail($emailTemplateName, ['order' => $order, 'orderFact' => $orderFact, 'gender' => $this->GetGenderByOrder($order), 'orderHasher' => $this->oh], $orderFact);

        $email->subject('INFO PŘED PLAVBOU [' . $order->getOrderNumber() . ']')
                ->html($inlinedHtml)
                ->addTo($order->getRelation()->getEmail())
                ->addBcc('info@napalubu.eu')
                ->addBcc('zakmich2@gmail.com');
        $this->mail->sendEmail($email);
        return true;
    }

    public function sendUpcomingCruisesInfo(array $orders, $weekStart, $weekEnd): bool {
        $emailTemplateName = 'emails/operator_summary_terms.html.twig';
        if ($orders) {
            $orderFact = $this->getOrderFactory($orders[0]);
            $inlinedHtml = $this->getInlinedEmail($emailTemplateName, ['orders' => $orders, 'orderFact' => $orderFact], $orderFact);

            $email = new Email();
            $email->subject('Objednávky začínající v týdnu od ' . $weekStart->format('d.m.Y') . ' do ' . $weekEnd->format('d.m.Y'))
                    ->html($inlinedHtml)
                    ->addTo('roman@napalubu.eu')
                    ->addBcc('info@napalubu.eu')
                    ->addBcc('zakmich2@gmail.com');
            $this->mail->sendEmail($email);
            return true;
        }
        return false;
    }
    
    public function sendUpcomingCruisesThisWeekInfo(): bool{
        $konecTydne = new \DateTime('sunday this week 23:59:59');
        $startTydne = new \DateTime('monday this week 00:00:00');
        $orders = $this->orep->GetOrdersStartsBetweenDates($startTydne, $konecTydne);
        
        return $this->sendUpcomingCruisesInfo($orders, $startTydne, $konecTydne);
    }

    public function SendUpcomingCruiseImmediatelly(NaPalubuOrder $order): bool {
        // Nastavíme hranice: TEĎ až NEJBLIŽŠÍ NEDĚLE
        $ted = new \DateTime('now');
        $konecTydne = new \DateTime('sunday this week 23:59:59');
        $weekStart = new \DateTime('monday this week 00:00:00');

// Datum plavby z nové objednávky
        $datumPlavby = $order->getTerm()->getDateFrom();

// Podmínka: Pokud loď vyplouvá v rozmezí od teď do neděle
        if ($datumPlavby >= $ted && $datumPlavby <= $konecTydne) {
            $this->sendUpcomingCruisesInfo([$order], $weekStart, $konecTydne);
            return true;
        }

        return false;
    }

    public function SendElevatorInfoImmediatelly(NaPalubuOrder $order): bool {
        $now = new \DateTime('now');
        $dateFrom = $order->getTerm()->getDateFrom();

        // Pokud už plavba začala nebo proběhla, neposíláme nic
        if ($dateFrom < $now) {
            return false;
        }

        // Spočítáme rozdíl mezi dneškem a začátkem plavby
        $interval = $now->diff($dateFrom);
        $daysRemaining = (int) $interval->format('%r%a'); // %r vrátí mínus, pokud by šlo o minulost, %a je celkový počet dní
        // Pokud je počet dní do startu menší než 11
        if ($daysRemaining < NaPalubuOrderRepository::ELEVATOR_DAYS_BEFORE) {
            // Zde zavoláš svůj kód pro odeslání oznámení
            $this->informAboutElevatorBeforeCruise($order);

            return true;
        }

        return false;
    }
}
