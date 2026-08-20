<?php

namespace App\Service;

use App\Entity\NaPalubuOrder;
use App\Service\OrderFactory;
use Defr\QRPlatba\QRPlatba;
use \Twig\Environment;
use Symfony\Component\HttpKernel\KernelInterface;
use Knp\Snappy\Pdf;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use App\Service\AssetEncryptionService;

/**
 * Description of OrderFactoryService
 *
 * @author Dell
 */
class OrderFactoryService {
    
    private QRPlatba $qr;
    private Environment $twig;
    private KernelInterface $kernel;
    private Pdf $pdf;
    private UrlGeneratorInterface $UrlGenerator;
    private AssetEncryptionService $asrv;

    public function __construct(QRPlatba $qr, Environment $twig, KernelInterface $kernel, Pdf $pdf, UrlGeneratorInterface $urlGen, AssetEncryptionService $asrv) {
        $this->qr = $qr;
        $this->twig = $twig;
        $this->kernel = $kernel;
        $this->pdf = $pdf;
        $this->UrlGenerator = $urlGen;
        $this->asrv = $asrv;
    }

    public function getOrderFactory(NaPalubuOrder $order): OrderFactory {
        return new \App\Service\OrderFactory($order, $this->qr, $this->twig, $this->kernel, $this->pdf, $this->UrlGenerator, $this->asrv);
    }

}
