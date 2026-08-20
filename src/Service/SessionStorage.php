<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use \App\Entity\NaPalubuOrderTerm;
use App\Repository\NaPalubuOrderTermRepository;

/**
 * Description of SessionStorage
 *
 * @author Dell
 */
class SessionStorage {

    /**
     * The request stack.
     *
     * @var RequestStack
     */
    private $requestStack;
    private NaPalubuOrderTermRepository $otr;
    private \App\Repository\NaPalubuAdditionalServiceRepository $asr;

    /**
     * @var string
     */
    const CART_KEY_NAME = 'cart_order';

    /**
     * CartSessionStorage constructor.
     *
     * @param RequestStack $requestStack
     */
    public function __construct(RequestStack $requestStack, NaPalubuOrderTermRepository $otr, \App\Repository\NaPalubuAdditionalServiceRepository $asr) {
        $this->requestStack = $requestStack;
        $this->otr = $otr;
        $this->asr = $asr;
    }

    /**
     * Returns the cart order.
     *
     * @return array|null
     */
    public function getCartOrder(): ?array {
        return $this->getSession()->get(self::CART_KEY_NAME);
    }

    private function getSession(): SessionInterface {
        return $this->requestStack->getSession();
    }

    /**
     * Sets the term in session.
     *
     * @param NaPalubuOrderTerm $term
     */
    public function setCart(NaPalubuOrderTerm $term): void {
        $orderTerm = $this->getCartOrder();
        if (!$orderTerm) {
            $orderTerm = array('termId' => $term->getId());
        } else {
            $orderTerm['termId'] = $term->getId();
        }
        $this->getSession()->set(self::CART_KEY_NAME, $orderTerm);
    }

    public function RemoveCartOrder() {
        $this->getSession()->set(self::CART_KEY_NAME, array());
    }

    public function AddAdditionalService(\App\Entity\NaPalubuAdditionalService $svc) {
        $orderTerm = $this->getCartOrder();
        $orderTerm['additionals'][$svc->getId()] = $svc->getId();
        $this->getSession()->set(self::CART_KEY_NAME, $orderTerm);
    }

    public function RemoveAdditionalService(\App\Entity\NaPalubuAdditionalService $svc) {
        $orderTerm = $this->getCartOrder();
        if (isset($orderTerm['additionals'][$svc->getId()])) {
            unset($orderTerm['additionals'][$svc->getId()]);
        }
        $this->getSession()->set(self::CART_KEY_NAME, $orderTerm);
    }

    public function GetCartTotalPrize(): float {
        $order = $this->getCartOrder();
        $total = 0;
        if (isset($order['termId'])) {
            $term = $this->otr->find($order['termId']);
            if ($term) {
                $total += $term->getPrize(true);
                if (isset($order['additionals'])) {
                    foreach ($order['additionals'] as $id) {
                        $srvc = $this->asr->find($id);
                        if ($srvc) {
                            $total += $srvc->getTotalPrize($term->getTotalDays());
                        }
                    }
                }
            }
        }
        return $total;
    }

    public function GetAdditionalServices(): array {
        $order = $this->getCartOrder();
        $svcs = array();
        if (isset($order['additionals'])) {
            foreach ($order['additionals'] as $id) {
                $srvc = $this->asr->find($id);
                if ($srvc) {
                    $svcs[]= $srvc;
                }
            }
        }
        return $svcs;
    }

}
