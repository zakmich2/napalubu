<?php

namespace App\Service;

use Symfony\Component\Asset\VersionStrategy\VersionStrategyInterface;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of AssetVersionStrategy
 *
 * @author Dell
 */
class AssetVersionStrategy implements VersionStrategyInterface {
    
    public function applyVersion(string $path): string {
        return $path . '?' . $this->getVersion($path);
    }
    public function getVersion(string $path): string {
        $ver = '';
        if (file_exists($path)){
            $ver = strval(filemtime($path));
        }
        return $ver;
    }
}