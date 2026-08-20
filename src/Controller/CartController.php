<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Repository\NaPalubuOrderTermRepository;
use App\Entity\NaPalubuOrderTerm;
use App\Service\SessionStorage;
use App\Repository\NaPalubuAdditionalServiceRepository;

class CartController extends AbstractController {

    private \App\Service\SessionStorage $store;
    private \App\Repository\NaPalubuOrderTermRepository $orderTermRep;
    private \App\Repository\NaPalubuAdditionalServiceRepository $serviceRep;

    public function __construct(SessionStorage $store, NaPalubuOrderTermRepository $or, NaPalubuAdditionalServiceRepository $sr) {
        $this->store = $store;
        $this->orderTermRep = $or;
        $this->serviceRep = $sr;
    }

    /**
     * @Route("/cart/add/{termId}", name="add_cart_term")
     */
    public function addTermToSession($termId): Response {
        $term = $this->orderTermRep->find($termId);
        if ($term) {
            $this->store->setCart($term);
            return $this->json(true);
        }
        return $this->json(false);
    }

    /**
     * @Route("/cart/remove", name="remove_cart_term")
     */
    public function removeTermToSession(): Response {
        $this->store->RemoveCartOrder();
        return $this->json(true);
    }

    /**
     * @Route("/cart/additionalService/add/{serviceId}", name="add_cart_service")
     */
    public function addAdditionalServiceToSession($serviceId): Response {
        $service = $this->serviceRep->find($serviceId);
        if ($service) {
            $this->store->AddAdditionalService($service);
            return $this->json(true);
        }
        return $this->json(false);
    }

    /**
     * @Route("/cart/additionalService/remove/{serviceId}", name="remove_cart_service")
     */
    public function removeAdditionalServiceToSession($serviceId): Response {
        $service = $this->serviceRep->find($serviceId);
        if ($service) {
            $this->store->RemoveAdditionalService($service);
            return $this->json(true);
        }
        return $this->json(false);
    }

    /**
     * @Route("/cart/term/selected", name="cart_term_selected")
     * Kontroluje, zda je v košíku vybrán a existuje platný termín objednávky.
     *
     * Tato funkce získá aktuální objednávku z košíku. Pokud objednávka obsahuje ID termínu,
     * ověří se, zda termín s daným ID existuje v databázi.
     *
     * @param SessionStorage $store Instance pro práci se session úložištěm košíku.
     * @param NaPalubuOrderTermRepository $tr Repozitář pro přístup k entitám termínů objednávek.
     * @return Response JSON odpověď s hodnotou `true`, pokud je termín vybrán a existuje, jinak `false`.
     */
    public function IsTermSelected(\App\Service\SessionStorage $store, \App\Repository\NaPalubuOrderTermRepository $tr): Response{
        $order = $store->getCartOrder();//podivame se do kosiku, jestli je objednavka
        $term = NULL;
        if (isset($order['termId'])) {//pokud ma objednavka nastaveny termin
            $term = $tr->find($order['termId']);//tak jeste overime, jestli termin existuje v db
            if ($term){//pokud termin existuje
                return $this->json(true);//vracime true
            }
        }
        return $this->json(false);
    }
}
