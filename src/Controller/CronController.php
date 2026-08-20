<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;

class CronController extends AbstractController {

    private $entityManager;
    private \App\Service\OrderService $orderService;

    public function __construct(EntityManagerInterface $em, \App\Service\OrderService $os) {
        $this->entityManager = $em;
        $this->orderService = $os;
    }

    /**
     * @Route("/cron/daily", name="app_cron_daily")
     */
    public function index(\App\Repository\NaPalubuOrderRepository $or): Response {
        $this->sendUpcomingCruisesInfoEmail($or);
        $this->checkNonPayedOrders($or);
        $this->checkUpcomingOrders($or);
        $this->checkUpcomingOrdersToElevatorInfo($or);
        return $this->render('cron/index.html.twig', [
                    'controller_name' => 'CronController',
        ]);
    }
    
    /**
     * @Route("/summary/info", name="app_cron_summary_info")
     */
    public function OrdersSummaryInfo(\App\Repository\NaPalubuOrderRepository $or):Response{
        $this->sendUpcomingCruisesInfoEmail($or);
        return $this->render('cron/index.html.twig', [
                    'controller_name' => 'CronController',
        ]);
    }

    public function checkNonPayedOrders(\App\Repository\NaPalubuOrderRepository $or): bool {
        $orders = $or->findOrdersToCancel();
        if ($orders) {
            foreach ($orders as $order) {
                $this->orderService->cancelOrderNonPayedReason($order);
            }
            return true;
        }
        return false;
    }

    public function checkUpcomingOrders(\App\Repository\NaPalubuOrderRepository $or): bool {
        $orders = $or->findOrdersStartsBy27Days();
        if ($orders) {
            foreach ($orders as $order) {
                if ($order->isAllowedSentSecondPaymentInfoEmail()) {
                    $this->orderService->informBeforeStartCruise($order);
                }
            }
            return true;
        }
        return false;
    }

    public function checkUpcomingOrdersToElevatorInfo(\App\Repository\NaPalubuOrderRepository $or): bool {
        $orders = $or->findOrdersForElevatorInfoEmail();
        if ($orders) {
            foreach ($orders as $order) {
                $this->orderService->informAboutElevatorBeforeCruise($order);
            }
            return true;
        }
        return false;
    }

    public function sendUpcomingCruisesInfoEmail(\App\Repository\NaPalubuOrderRepository $or): bool {
        if ((new \DateTime())->format('N') == 7) {
            $orders = $or->findOrdersStartsNextWeek();
            echo 'je nedele</br>';
            if ($orders) {
                echo 'jsou objednavky</br>';
                $dates = $or->findOrdersStartsNextWeek(true);
                $this->orderService->sendUpcomingCruisesInfo($orders, $dates[0], $dates[1]);
                return true;
            }
        }
        return false;
    }
}
