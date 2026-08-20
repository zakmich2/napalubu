<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace App\Controller;

use App\Service\AssetEncryptionService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

class SeccureAssetController extends AbstractController
{
    private AssetEncryptionService $assetService;

    public function __construct(AssetEncryptionService $assetService)
    {
        $this->assetService = $assetService;
    }

    /**
     * @Route("/secure-asset-inline/{token}", name="secure_asset")
     */
    public function serveAssetInline(string $token): Response
    {
        $filePath = $this->assetService->decryptPath($token);

        if (!$filePath || !file_exists($filePath)) {
            throw $this->createNotFoundException('File not found');
        }

        return $this->file($filePath, null, ResponseHeaderBag::DISPOSITION_INLINE);
    }
    
    /**
     * @Route("/secure-asset-download/{token}", name="secure_asset")
     */
    public function serveAssetDownload(string $token): Response
    {
        $filePath = $this->assetService->decryptPath($token);

        if (!$filePath || !file_exists($filePath)) {
            throw $this->createNotFoundException('File not found');
        }

        return $this->file($filePath, null, ResponseHeaderBag::DISPOSITION_ATTACHMENT);
    }
}
